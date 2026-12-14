<?php

namespace Tests\Feature;

use App\Models\Egg;
use App\Models\EggType;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetPlacementTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_player_can_choose_and_switch_their_hatched_pets_home(): void
    {
        $owner = User::factory()->create();
        $pet = $this->createHatchedPet($owner);

        $this->actingAs($owner)
            ->get(route('garden'))
            ->assertOk()
            ->assertSee('Choose a home for your pet')
            ->assertSee('Cozy cage')
            ->assertSee('Leash');

        $this->put(route('pets.placement', $pet), ['placement' => 'cage'])
            ->assertRedirect(route('garden').'#egg-'.$pet->egg_id)
            ->assertSessionHas('status', "Your pet's home has been updated.");

        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'placement' => 'cage',
        ]);

        $this->get(route('garden'))
            ->assertOk()
            ->assertSee('Current setup: Cozy cage');

        $this->put(route('pets.placement', $pet), ['placement' => 'leash'])
            ->assertRedirect(route('garden').'#egg-'.$pet->egg_id)
            ->assertSessionHas('status', "Your pet's home has been updated.");

        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'placement' => 'leash',
        ]);
    }

    public function test_a_player_cannot_change_another_players_pet_placement(): void
    {
        $pet = $this->createHatchedPet(User::factory()->create());

        $this->actingAs(User::factory()->create())
            ->put(route('pets.placement', $pet), ['placement' => 'cage'])
            ->assertNotFound();

        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'placement' => null,
        ]);
    }

    public function test_an_invalid_placement_is_rejected_without_changing_the_pet(): void
    {
        $owner = User::factory()->create();
        $pet = $this->createHatchedPet($owner);

        $this->actingAs($owner)
            ->from(route('garden'))
            ->put(route('pets.placement', $pet), ['placement' => 'stable'])
            ->assertRedirect(route('garden'))
            ->assertSessionHasErrors([
                'placement' => 'The selected placement is invalid.',
            ]);

        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'placement' => null,
        ]);
    }

    public function test_a_guest_cannot_change_a_pet_placement(): void
    {
        $pet = $this->createHatchedPet(User::factory()->create());

        $this->put(route('pets.placement', $pet), ['placement' => 'cage'])
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'placement' => null,
        ]);
    }

    private function createHatchedPet(User $owner): Pet
    {
        $eggType = EggType::query()->create([
            'name' => 'Pawprint Egg',
            'slug' => 'meadow',
            'description' => 'A warm speckled egg.',
            'emoji' => '🐾',
            'shell_color' => '#f7dfcf',
            'accent_color' => '#b9634d',
            'possible_pets' => ['Bunny'],
            'hatch_actions_required' => 5,
        ]);

        $egg = Egg::query()->create([
            'user_id' => $owner->id,
            'egg_type_id' => $eggType->id,
            'status' => 'hatched',
            'hatch_progress' => 100,
            'adopted_at' => now(),
            'hatched_at' => now(),
        ]);

        return $egg->pet()->create([
            'user_id' => $owner->id,
            'name' => 'Bunny',
            'species' => 'Bunny',
        ]);
    }
}
