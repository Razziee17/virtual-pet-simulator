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
                ->assertRedirect(route('garden').'#egg-'.$pet->egg_id)
                ->assertSessionHas('status', $status);

            $this->assertDatabaseHas('pets', ['id' => $pet->id] + $expectedNeeds);
        }

        $this->assertDatabaseHas('users', ['id' => $owner->id, 'food_count' => 2]);
    }

    public function test_feeding_requires_food_from_the_player_inventory(): void
    {
        $owner = User::factory()->create(['food_count' => 0]);
        $pet = $this->createHatchedPet($owner, ['hunger' => 70]);

        $this->actingAs($owner)
            ->from(route('garden'))
            ->post(route('pets.care', $pet), ['action' => 'feed'])
            ->assertRedirect(route('garden'))
            ->assertSessionHasErrors([
                'action' => 'You are out of food. Visit the shop to buy more.',
            ]);

        $this->assertDatabaseHas('users', ['id' => $owner->id, 'food_count' => 0]);
        $this->assertDatabaseHas('pets', ['id' => $pet->id, 'hunger' => 70]);
    }

    public function test_a_player_can_name_a_pet_and_the_name_is_kept_in_its_memorial(): void
    {
        $owner = User::factory()->create();
        $pet = $this->createHatchedPet($owner);

        $this->actingAs($owner)
            ->put(route('pets.name', $pet), ['name' => 'Milo & Paws'])
            ->assertRedirect(route('garden').'#egg-'.$pet->egg_id)
            ->assertSessionHas('status', 'Your pet is now named Milo & Paws.');

        $this->assertDatabaseHas('pets', ['id' => $pet->id, 'name' => 'Milo & Paws']);

        $pet->last_cared_at = now()->subHours(25);
        $pet->save();

        $this->get(route('garden'))
            ->assertOk()
            ->assertSee('data-pet-deceased="true"', false)
            ->assertSee('data-pet-name="Milo &amp; Paws"', false)
            ->assertSee('aria-label="In loving memory of Milo &amp; Paws. 3D grave. Drag to look around."', false);
    }

    public function test_a_pet_cannot_be_renamed_after_it_dies(): void
    {
        $owner = User::factory()->create();
        $pet = $this->createHatchedPet($owner, ['died_at' => now()->subHour()]);

        $this->actingAs($owner)
            ->put(route('pets.name', $pet), ['name' => 'New Name'])
            ->assertRedirect(route('garden'))
            ->assertSessionHasErrors([
                'name' => 'A pet’s name is memorialized when it passes away.',
            ]);

        $this->assertDatabaseHas('pets', ['id' => $pet->id, 'name' => 'Bunny']);
    }

    public function test_pet_names_are_escaped_when_rendered_in_the_garden(): void
    {
        $owner = User::factory()->create();
        $pet = $this->createHatchedPet($owner);

        $this->actingAs($owner)
            ->put(route('pets.name', $pet), ['name' => '<script>x</script>'])
            ->assertRedirect(route('garden').'#egg-'.$pet->egg_id);

        $this->get(route('garden'))
            ->assertOk()
            ->assertSee('data-pet-name="&lt;script&gt;x&lt;/script&gt;"', false)
            ->assertDontSee('<script>x</script>', false);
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
                ->assertRedirect(route('garden').'#egg-'.$pet->egg_id);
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

    public function test_neglect_can_make_a_pet_ill_and_show_its_symptoms(): void
    {
        $owner = User::factory()->create();
        $owner->refresh();
        $pet = $this->createHatchedPet($owner, ['hunger' => 90]);
        $pet->last_needs_updated_at = now()->subHour();
        $pet->save();

        $this->actingAs($owner)
            ->get(route('garden'))
            ->assertOk()
            ->assertSee('Tummy Trouble')
            ->assertSee('Grumbly tummy')
            ->assertSee('Care for your pet’s hunger or cleanliness before treatment.');

        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'illness' => 'tummy_trouble',
        ]);
    }

    public function test_poor_cleanliness_can_cause_skin_irritation(): void
    {
        $owner = User::factory()->create();
        $pet = $this->createHatchedPet($owner, ['cleanliness' => 12]);
        $pet->last_needs_updated_at = now()->subHour();
        $pet->save();

        $this->actingAs($owner)
            ->get(route('garden'))
            ->assertOk()
            ->assertSee('Skin Irritation')
            ->assertSee('Itchy skin');

        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'illness' => 'skin_irritation',
        ]);
    }

    public function test_an_untreated_illness_worsens_health_over_time(): void
    {
        $owner = User::factory()->create();
        $pet = $this->createHatchedPet($owner, [
            'health' => 80,
            'hunger' => 50,
            'cleanliness' => 50,
            'illness' => 'skin_irritation',
        ]);
        $pet->last_needs_updated_at = now()->subHours(2);
        $pet->save();

        $this->actingAs($owner)->get(route('garden'))->assertOk();

        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'health' => 66,
            'illness' => 'skin_irritation',
        ]);
    }

    public function test_a_player_can_treat_a_sick_pet_and_consumes_one_medicine(): void
    {
        $owner = User::factory()->create(['medicine_count' => 2]);
        $pet = $this->createHatchedPet($owner, [
            'health' => 60,
            'hunger' => 50,
            'illness' => 'tummy_trouble',
        ]);

        $this->actingAs($owner)
            ->get(route('garden'))
            ->assertOk()
            ->assertSee('2 medicine supplies')
            ->assertSee('Give medicine');

        $this->actingAs($owner)
            ->post(route('pets.care', $pet), ['action' => 'treat'])
            ->assertRedirect(route('garden').'#egg-'.$pet->egg_id)
            ->assertSessionHas('status', 'Bunny used medicine and feels better.');

        $this->assertDatabaseHas('users', [
            'id' => $owner->id,
            'medicine_count' => 1,
        ]);
        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'health' => 90,
            'illness' => null,
        ]);
    }

    public function test_a_player_must_care_for_critical_needs_before_treating_an_illness(): void
    {
        $owner = User::factory()->create(['medicine_count' => 2]);
        $pet = $this->createHatchedPet($owner, [
            'hunger' => 95,
            'illness' => 'tummy_trouble',
        ]);

        $this->actingAs($owner)
            ->from(route('garden'))
            ->post(route('pets.care', $pet), ['action' => 'treat'])
            ->assertRedirect(route('garden'))
            ->assertSessionHasErrors([
                'action' => 'Care for your pet’s hunger or cleanliness before giving medicine.',
            ]);

        $this->assertDatabaseHas('users', [
            'id' => $owner->id,
            'medicine_count' => 2,
        ]);
        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'illness' => 'tummy_trouble',
        ]);
    }

    public function test_a_player_cannot_treat_a_pet_without_medicine(): void
    {
        $owner = User::factory()->create(['medicine_count' => 0]);
        $pet = $this->createHatchedPet($owner, [
            'hunger' => 50,
            'illness' => 'tummy_trouble',
        ]);

        $this->actingAs($owner)
            ->from(route('garden'))
            ->post(route('pets.care', $pet), ['action' => 'treat'])
            ->assertRedirect(route('garden'))
            ->assertSessionHasErrors([
                'action' => 'You are out of medicine. Visit the shop to buy more.',
            ]);

        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'illness' => 'tummy_trouble',
        ]);
    }

    public function test_a_player_cannot_treat_another_players_pet(): void
    {
        $owner = User::factory()->create(['medicine_count' => 2]);
        $pet = $this->createHatchedPet($owner, [
            'hunger' => 50,
            'illness' => 'tummy_trouble',
        ]);

        $this->actingAs(User::factory()->create(['medicine_count' => 2]))
            ->post(route('pets.care', $pet), ['action' => 'treat'])
            ->assertNotFound();

        $this->assertDatabaseHas('users', [
            'id' => $owner->id,
            'medicine_count' => 2,
        ]);
        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'illness' => 'tummy_trouble',
        ]);
    }

    public function test_a_healthy_pet_cannot_consume_medicine_for_treatment(): void
    {
        $owner = User::factory()->create(['medicine_count' => 2]);
        $pet = $this->createHatchedPet($owner, ['hunger' => 50]);

        $this->actingAs($owner)
            ->from(route('garden'))
            ->post(route('pets.care', $pet), ['action' => 'treat'])
            ->assertRedirect(route('garden'))
            ->assertSessionHasErrors([
                'action' => 'This pet is not sick and does not need medicine.',
            ]);

        $this->assertDatabaseHas('users', [
            'id' => $owner->id,
            'medicine_count' => 2,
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
            ->assertRedirect(route('garden').'#egg-'.$pet->egg_id);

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

    public function test_caring_for_a_pet_resets_its_24_hour_life_timer(): void
    {
        $owner = User::factory()->create();
        $pet = $this->createHatchedPet($owner, ['hunger' => 50]);
        $pet->last_cared_at = now()->subHours(23);
        $pet->save();

        $this->actingAs($owner)
            ->post(route('pets.care', $pet), ['action' => 'feed'])
            ->assertRedirect(route('garden').'#egg-'.$pet->egg_id);

        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'hunger' => 25,
            'died_at' => null,
        ]);
        $this->assertTrue($pet->fresh()->last_cared_at->greaterThan(now()->subMinute()));
    }

    public function test_an_uncared_for_pet_dies_after_24_hours_and_can_be_replaced(): void
    {
        $this->travelTo(now());
        $owner = User::factory()->create(['coins' => 500]);
        $pet = $this->createHatchedPet($owner);
        $pet->last_cared_at = now()->subHours(25);
        $pet->save();
        $eggType = EggType::query()->firstOrFail();

        $this->actingAs($owner)
            ->get(route('garden'))
            ->assertOk()
            ->assertSee('passed away')
            ->assertSee('data-pet-deceased="true"', false)
            ->assertSee('data-pet-name="Bunny"', false)
            ->assertSee('data-pet-died-at="'.now()->subHours(1)->format('M j, Y').'"', false)
            ->assertSee('In loving memory of Bunny. 3D grave. Drag to look around.')
            ->assertSee('Drag to look around the memorial')
            ->assertSee('A little memorial for your companion.')
            ->assertSee('500 coins');

        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'died_at' => now()->subHours(1),
        ]);

        $adoption = $this->post(route('eggs.adopt', $eggType));
        $replacement = $owner->eggs()->latest('id')->firstOrFail();
        $adoption->assertRedirect(route('garden').'#egg-'.$replacement->id);

        $this->assertDatabaseHas('users', ['id' => $owner->id, 'coins' => 0]);
        $this->assertSame(2, $owner->eggs()->count());
    }

    public function test_a_pet_cannot_be_cared_for_after_its_24_hour_deadline(): void
    {
        $owner = User::factory()->create();
        $pet = $this->createHatchedPet($owner, ['hunger' => 50]);
        $pet->last_cared_at = now()->subHours(25);
        $pet->save();

        $this->actingAs($owner)
            ->post(route('pets.care', $pet), ['action' => 'feed'])
            ->assertRedirect(route('garden').'#egg-'.$pet->egg_id)
            ->assertSessionHas('status', 'Bunny went without care for 24 hours and has passed away.');

        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'hunger' => 50,
            'died_at' => now()->subHours(1),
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
     * @param  array<string, int|string|null>  $needs
     */
    private function createHatchedPet(User $owner, array $needs = []): Pet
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
