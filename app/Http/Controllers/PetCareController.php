<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePetCareRequest;
use App\Models\Pet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class PetCareController extends Controller
{
    public function store(StorePetCareRequest $request, Pet $pet): RedirectResponse
    {
        $validated = $request->validated();

        $petName = DB::transaction(function () use ($request, $pet, $validated): string {
            $ownedPet = $request->user()->pets()
                ->whereKey($pet->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $ownedPet->careFor($validated['action']);

            return $ownedPet->name;
        });

        $status = match ($validated['action']) {
            'feed' => "{$petName} enjoyed a meal.",
            'clean' => "{$petName} feels fresh and clean.",
            'play' => "{$petName} had fun playing!",
            'rest' => "{$petName} had a refreshing rest.",
        };

        return to_route('garden')->with('status', $status);
    }
}
