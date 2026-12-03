<?php

namespace Tests\Feature;

use App\Models\Egg;
use App\Models\EggType;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GameOnboardingTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_player_can_register_and_start_a_game_session(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('data-egg-scene', false)
            ->assertSee('egg-interactions.js');
        $this->get('/register')->assertOk()->assertSee('Create an account');
        $this->get('/login')->assertOk()->assertSee('Sign in to my garden');

        $response = $this->post('/register', [
            'name' => 'Avery Player',
            'email' => 'avery@example.com',
            'password' => 'cozy-garden-password',
            'password_confirmation' => 'cozy-garden-password',
        ]);

        $response->assertRedirect(route('garden'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'avery@example.com']);
    }

    public function test_care_progress_and_hatching_are_saved_for_the_owner(): void
    {
        $user = User::factory()->create();
        $eggType = $this->createEggType();
        $this->actingAs($user);

        $this->post(route('eggs.adopt', $eggType))->assertRedirect(route('garden'));
        $egg = Egg::query()->firstOrFail();
        $this->get(route('garden'))
            ->assertOk()
            ->assertSee('data-egg-scene', false)
            ->assertSee('Drag to turn your egg');

        foreach (['warm', 'clean', 'comfort', 'warm', 'clean'] as $action) {
            $this->post(route('eggs.care', $egg), ['action' => $action])
                ->assertRedirect(route('garden'));
        }

        $this->assertDatabaseHas('eggs', [
            'id' => $egg->id,
            'status' => 'hatched',
            'hatch_progress' => 100,
            'warmth' => 90,
            'cleanliness' => 90,
            'affection' => 70,
        ]);
        $this->assertDatabaseHas('pets', [
            'egg_id' => $egg->id,
            'user_id' => $user->id,
            'species' => 'Bunny',
            'hunger' => 0,
            'placement' => null,
        ]);
        $this->assertSame(5, $egg->careLogs()->count());
        $this->get(route('garden'))
            ->assertOk()
            ->assertSee('Meet Bunny!')
            ->assertSee('Choose a home for your pet')
            ->assertSee('Choose an egg to adopt');
    }

    public function test_a_player_cannot_care_for_another_players_egg(): void
    {
        $owner = User::factory()->create();
        $egg = Egg::query()->create([
            'user_id' => $owner->id,
            'egg_type_id' => $this->createEggType()->id,
            'adopted_at' => now(),
        ]);

        $this->actingAs(User::factory()->create())
            ->post(route('eggs.care', $egg), ['action' => 'warm'])
            ->assertNotFound();

        $this->assertSame(0, $egg->careLogs()->count());
        $this->assertSame(0, Pet::query()->count());
    }

    private function createEggType(): EggType
    {
        return EggType::query()->create([
            'name' => 'Meadow Egg',
            'slug' => 'meadow',
            'description' => 'A green egg.',
            'emoji' => '🌱',
            'shell_color' => '#d8edc8',
            'accent_color' => '#56895a',
            'possible_pets' => ['Bunny'],
            'hatch_actions_required' => 5,
        ]);
    }
}
