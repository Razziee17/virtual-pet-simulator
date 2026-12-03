<?php

namespace Tests\Feature;

use App\Models\Egg;
use App\Models\EggType;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetCareTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_player_can_feed_clean_play_with_and_rest_their_pet(): void
    {
        $owner = User::factory()->create();
        $pet = $this->createHatchedPet($owner, [
            'hunger' => 60,
            'cleanliness' => 50,
            'happiness' => 50,
            'energy' => 50,
        ]);

        $this->actingAs($owner)
            ->get(route('garden'))
            ->assertOk()
            ->assertSee('Pet care')
            ->assertSee('Feed')
            ->assertSee('Clean')
            ->assertSee('Play')
            ->assertSee('Rest');

        foreach ([
            ['feed', ['hunger' => 35], 'Bunny enjoyed a meal.'],
            ['clean', ['cleanliness' => 75], 'Bunny feels fresh and clean.'],
            ['play', ['happiness' => 70, 'energy' => 40], 'Bunny had fun playing!'],
            ['rest', ['energy' => 70], 'Bunny had a refreshing rest.'],
        ] as [$action, $expectedNeeds, $status]) {
            $this->actingAs($owner)
                ->post(route('pets.care', $pet), ['action' => $action])
                ->assertRedirect(route('garden'))
                ->assertSessionHas('status', $status);

            $this->assertDatabaseHas('pets', ['id' => $pet->id] + $expectedNeeds);
        }
    }

    public function test_care_actions_keep_pet_needs_within_their_bounds(): void
    {
        $owner = User::factory()->create();
        $pet = $this->createHatchedPet($owner, [
            'hunger' => 10,
            'cleanliness' => 95,
            'happiness' => 95,
            'energy' => 90,
        ]);

        foreach (['feed', 'clean', 'play', 'rest'] as $action) {
            $this->actingAs($owner)
                ->post(route('pets.care', $pet), ['action' => $action])
                ->assertRedirect(route('garden'));
        }

        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'hunger' => 0,
            'cleanliness' => 100,
            'happiness' => 100,
            'energy' => 100,
        ]);
    }

    public function test_elapsed_time_updates_pet_needs_and_health_when_neglected(): void
    {
        $owner = User::factory()->create();
        $pet = $this->createHatchedPet($owner, [
            'health' => 100,
            'hunger' => 75,
            'happiness' => 80,
            'cleanliness' => 50,
            'energy' => 60,
        ]);
        $pet->last_needs_updated_at = now()->subHours(2);
        $pet->save();

        $this->actingAs($owner)->get(route('garden'))->assertOk();

        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'health' => 90,
            'hunger' => 91,
            'happiness' => 72,
            'cleanliness' => 44,
            'energy' => 50,
        ]);
    }

    public function test_a_care_action_applies_elapsed_changes_before_its_effect(): void
    {
        $owner = User::factory()->create();
        $pet = $this->createHatchedPet($owner, ['hunger' => 50]);
        $pet->last_needs_updated_at = now()->subHour();
        $pet->save();

        $this->actingAs($owner)
            ->post(route('pets.care', $pet), ['action' => 'feed'])
            ->assertRedirect(route('garden'));

        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'hunger' => 33,
        ]);
    }

    public function test_a_player_cannot_care_for_another_players_pet(): void
    {
        $pet = $this->createHatchedPet(User::factory()->create());

        $this->actingAs(User::factory()->create())
            ->post(route('pets.care', $pet), ['action' => 'feed'])
            ->assertNotFound();

        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'hunger' => 0,
        ]);
    }

    public function test_invalid_pet_care_actions_are_rejected_without_changing_needs(): void
    {
        $owner = User::factory()->create();
        $pet = $this->createHatchedPet($owner, ['hunger' => 50]);

        $this->actingAs($owner)
            ->from(route('garden'))
            ->post(route('pets.care', $pet), ['action' => 'medicine'])
            ->assertRedirect(route('garden'))
            ->assertSessionHasErrors([
                'action' => 'The selected action is invalid.',
            ]);

        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'hunger' => 50,
        ]);
    }

    public function test_a_guest_cannot_care_for_a_pet(): void
    {
        $pet = $this->createHatchedPet(User::factory()->create());

        $this->post(route('pets.care', $pet), ['action' => 'feed'])
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'hunger' => 0,
        ]);
    }

    /**
     * @param  array<string, int>  $needs
     */
    private function createHatchedPet(User $owner, array $needs = []): Pet
    {
        $eggType = EggType::query()->create([
            'name' => 'Meadow Egg',
            'slug' => 'meadow',
            'description' => 'A green egg.',
            'emoji' => '🌱',
            'shell_color' => '#d8edc8',
            'accent_color' => '#56895a',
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

        $pet = $egg->pet()->create([
            'user_id' => $owner->id,
            'name' => 'Bunny',
            'species' => 'Bunny',
            'hunger' => 0,
            ...$needs,
        ]);
        $pet->last_needs_updated_at = now();
        $pet->save();

        return $pet;
    }
}
