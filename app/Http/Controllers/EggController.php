<?php

namespace App\Http\Controllers;

use App\Models\Egg;
use App\Models\EggType;
use App\Models\Pet;
use App\Models\User;
use App\Services\HatchlingLottery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EggController extends Controller
{
    public function index(Request $request): View
    {
        $eggs = $request->user()->eggs()->with(['eggType', 'pet'])->latest()->get();

        foreach ($eggs as $egg) {
            $egg->markRottenIfNeglected();
            $egg->pet?->refreshNeeds();
        }

        $user = $request->user()->fresh();
        $hasActiveCompanion = $user->eggs()->where('status', 'incubating')->exists()
            || $user->pets()->whereNull('died_at')->exists();

        return view('garden', [
            'eggs' => $eggs,
            'eggTypes' => EggType::query()->orderBy('name')->get(),
            'foodCount' => $user->food_count,
            'medicineCount' => $user->medicine_count,
            'coinBalance' => $user->coins,
            'hasAdoptedEgg' => $user->eggs()->exists(),
            'hasActiveCompanion' => $hasActiveCompanion,
        ]);
    }

    public function adopt(Request $request, EggType $eggType): RedirectResponse
    {
        $adoption = DB::transaction(function () use ($request, $eggType): array {
            $user = User::query()
                ->whereKey($request->user()->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $user->eggs()
                ->where('status', 'incubating')
                ->lockForUpdate()
                ->get()
                ->each(fn (Egg $egg) => $egg->markRottenIfNeglected());

            $user->pets()
                ->whereNull('died_at')
                ->lockForUpdate()
                ->get()
                ->each(fn (Pet $pet) => $pet->refreshNeeds());

            if (
                $user->eggs()->where('status', 'incubating')->exists()
                || $user->pets()->whereNull('died_at')->exists()
            ) {
                return ['reason' => 'active'];
            }

            $isFirstEgg = ! $user->eggs()->exists();

            if (! $isFirstEgg && $user->coins < $eggType->price) {
                return ['reason' => 'coins'];
            }

            if (! $isFirstEgg) {
                $user->decrement('coins', $eggType->price);
            }

            $egg = $user->eggs()->create([
                'egg_type_id' => $eggType->id,
                'adopted_at' => now(),
                'last_cared_at' => now(),
            ]);

            return [
                'reason' => $isFirstEgg ? 'free' : 'purchased',
                'egg_id' => $egg->getKey(),
            ];
        });

        if ($adoption['reason'] === 'active') {
            return to_route('garden')->withErrors([
                'egg' => 'Care for your current egg or pet before adopting another companion.',
            ]);
        }

        if ($adoption['reason'] === 'coins') {
            return to_route('garden')->withErrors([
                'egg' => "You need {$eggType->price} coins to adopt a replacement egg.",
            ]);
        }

        $status = $adoption['reason'] === 'free'
            ? "Your first {$eggType->name} is free!"
            : "{$eggType->name} adopted for {$eggType->price} coins.";

        return redirect()
            ->to(route('garden').'#egg-'.$adoption['egg_id'])
            ->with('status', $status);
    }

    public function care(Request $request, Egg $egg, HatchlingLottery $hatchlingLottery): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', Rule::in(['warm', 'clean', 'comfort'])],
        ]);

        $result = DB::transaction(function () use ($request, $egg, $validated, $hatchlingLottery): string {
            $egg = $request->user()->eggs()
                ->whereKey($egg->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($egg->markRottenIfNeglected()) {
                return 'rotten';
            }

            if ($egg->status !== 'incubating') {
                return 'inactive';
            }

            $field = match ($validated['action']) {
                'warm' => 'warmth',
                'clean' => 'cleanliness',
                'comfort' => 'affection',
            };

            $egg->{$field} = min(100, $egg->{$field} + 20);
            $egg->hatch_progress = min(
                100,
                $egg->hatch_progress + (int) ceil(100 / $egg->eggType->hatch_actions_required)
            );
            $egg->last_cared_at = now();
            $egg->save();
            $egg->careLogs()->create([
                'user_id' => $request->user()->id,
                'action' => $validated['action'],
            ]);

            if (
                $egg->hatch_progress >= 100
                && $egg->warmth >= 70
                && $egg->cleanliness >= 70
                && $egg->affection >= 70
            ) {
                $hatchling = $hatchlingLottery->draw(random_int(1, 100));
                $species = $hatchling['species'];
                $egg->update([
                    'status' => 'hatched',
                    'hatched_at' => now(),
                ]);
                $pet = $egg->pet()->create([
                    'user_id' => $request->user()->id,
                    'name' => $species,
                    'species' => $species,
                    'coat_color' => $hatchling['coat_color'],
                    'last_cared_at' => now(),
                ]);
                $pet->last_needs_updated_at = now();
                $pet->save();
            }

            return $egg->status;
        });

        $status = match ($result) {
            'hatched' => 'A new friend has hatched! Welcome to your garden.',
            'rotten' => 'This egg was left without care for 24 hours and has rotted.',
            'inactive' => 'This egg is no longer waiting to hatch.',
            default => 'Your egg enjoyed that. Keep caring for it!',
        };

        return redirect()
            ->to(route('garden').'#egg-'.$egg->getKey())
            ->with('status', $status)
            ->with('pet_action', $result === 'hatched' ? 'hatch' : null);
    }
}
