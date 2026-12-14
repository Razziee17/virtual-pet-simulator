<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PetNameController extends Controller
{
    public function update(Request $request, Pet $pet): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:32'],
        ]);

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
                return ['state' => 'deceased', 'name' => $ownedPet->name];
            }

            $ownedPet->name = $validated['name'];
            $ownedPet->save();

            return ['state' => 'renamed', 'name' => $ownedPet->name];
        });

        if ($result['state'] === 'deceased') {
            return to_route('garden')
                ->withErrors(['name' => 'A pet’s name is memorialized when it passes away.']);
        }

        return redirect()
            ->to(route('garden').'#egg-'.$pet->egg_id)
            ->with('status', "Your pet is now named {$result['name']}.");
    }
}
