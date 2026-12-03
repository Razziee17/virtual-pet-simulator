<?php

namespace App\Http\Controllers;

use App\Models\Egg;
use App\Models\EggType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EggController extends Controller
{
    public function index(Request $request): View
    {
        $eggs = $request->user()->eggs()->with(['eggType', 'pet'])->latest()->get();

        foreach ($eggs as $egg) {
            $egg->pet?->refreshNeeds();
        }

        return view('garden', [
            'eggs' => $eggs,
            'eggTypes' => EggType::query()->orderBy('name')->get(),
        ]);
    }

    public function adopt(Request $request, EggType $eggType): RedirectResponse
    {
        $request->user()->eggs()->create([
            'egg_type_id' => $eggType->id,
            'adopted_at' => now(),
        ]);

        return redirect()->route('garden')->with('status', "You adopted a {$eggType->name} egg!");
    }

    public function care(Request $request, Egg $egg): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', Rule::in(['warm', 'clean', 'comfort'])],
        ]);

        $hatched = DB::transaction(function () use ($request, $egg, $validated): bool {
            $egg = $request->user()->eggs()
                ->whereKey($egg->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($egg->status !== 'incubating') {
                throw ValidationException::withMessages([
                    'egg' => 'This egg has already hatched.',
                ]);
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
                $species = Arr::random($egg->eggType->possible_pets);
                $egg->update([
                    'status' => 'hatched',
                    'hatched_at' => now(),
                ]);
                $pet = $egg->pet()->create([
                    'user_id' => $request->user()->id,
                    'name' => $species,
                    'species' => $species,
                ]);
                $pet->last_needs_updated_at = now();
                $pet->save();
            }

            return $egg->status === 'hatched';
        });

        return redirect()->route('garden')->with(
            'status',
            $hatched ? 'A new friend has hatched! Welcome to your garden.' : 'Your egg enjoyed that. Keep caring for it!'
        );
    }
}
