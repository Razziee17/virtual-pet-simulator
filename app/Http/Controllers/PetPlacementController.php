<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePetPlacementRequest;
use App\Models\Pet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class PetPlacementController extends Controller
{
    public function update(UpdatePetPlacementRequest $request, Pet $pet): RedirectResponse
    {
        $validated = $request->validated();

        $died = DB::transaction(function () use ($request, $pet, $validated): bool {
            $ownedPet = $request->user()->pets()
                ->whereKey($pet->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $ownedPet->refreshNeeds();

            if ($ownedPet->died_at !== null) {
                return true;
            }

            $ownedPet->update(['placement' => $validated['placement']]);

            return false;
        });

        if ($died) {
            return redirect()
                ->to(route('garden').'#egg-'.$pet->egg_id)
                ->with('status', 'This pet has passed away and cannot be moved.');
        }

        return redirect()
            ->to(route('garden').'#egg-'.$pet->egg_id)
            ->with('status', "Your pet's home has been updated.");
    }
}
