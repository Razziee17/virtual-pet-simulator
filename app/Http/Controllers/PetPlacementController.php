<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePetPlacementRequest;
use App\Models\Pet;
use Illuminate\Http\RedirectResponse;

class PetPlacementController extends Controller
{
    public function update(UpdatePetPlacementRequest $request, Pet $pet): RedirectResponse
    {
        $ownedPet = $request->user()->pets()->whereKey($pet->getKey())->firstOrFail();
        $validated = $request->validated();

        $ownedPet->update(['placement' => $validated['placement']]);

        return to_route('garden')->with('status', "Your pet's home has been updated.");
    }
}
