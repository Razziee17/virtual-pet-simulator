<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePetCareRequest;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PetCareController extends Controller
{
    public function store(StorePetCareRequest $request, Pet $pet): RedirectResponse
    {
        $validated = $request->validated();

        $result = DB::transaction(function () use ($request, $pet, $validated): array {
            $user = User::query()
                ->whereKey($request->user()->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $ownedPet = $user->pets()
                ->whereKey($pet->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $ownedPet->refreshNeeds();

            if ($ownedPet->died_at !== null) {
                return ['name' => $ownedPet->name, 'died' => true];
            }

            if ($validated['action'] === 'feed') {
                if ($user->food_count < 1) {
                    throw ValidationException::withMessages([
                        'action' => 'You are out of food. Visit the shop to buy more.',
                    ]);
                }

                $user->decrement('food_count');
            }

            if ($validated['action'] === 'treat') {
                if ($ownedPet->illness === null) {
                    throw ValidationException::withMessages([
                        'action' => 'This pet is not sick and does not need medicine.',
                    ]);
                }

                if ($ownedPet->needsCareBeforeTreatment()) {
                    throw ValidationException::withMessages([
                        'action' => 'Care for your pet’s hunger or cleanliness before giving medicine.',
                    ]);
                }

                if ($user->medicine_count < 1) {
                    throw ValidationException::withMessages([
                        'action' => 'You are out of medicine. Visit the shop to buy more.',
                    ]);
                }

                $user->decrement('medicine_count');
                $ownedPet->treat();
            } else {
                $ownedPet->careFor($validated['action']);
            }

            return ['name' => $ownedPet->name, 'died' => false];
        });

        if ($result['died']) {
            return redirect()
                ->to(route('garden').'#egg-'.$pet->egg_id)
                ->with('status', "{$result['name']} went without care for 24 hours and has passed away.");
        }

        $status = match ($validated['action']) {
            'feed' => "{$result['name']} enjoyed a meal.",
            'clean' => "{$result['name']} feels fresh and clean.",
            'play' => "{$result['name']} had fun playing!",
            'rest' => "{$result['name']} had a refreshing rest.",
            'treat' => "{$result['name']} used medicine and feels better.",
        };

        return redirect()
            ->to(route('garden').'#egg-'.$pet->egg_id)
            ->with('status', $status)
            ->with('pet_action', $validated['action']);
    }
}
