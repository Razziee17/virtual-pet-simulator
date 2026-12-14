<?php

namespace Tests\Feature;

use App\Models\Egg;
use App\Models\EggType;
use App\Models\Pet;
use App\Models\User;
use App\Services\HatchlingLottery;
use Database\Seeders\EggTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GameOnboardingTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_player_can_register_and_start_a_game_session(): void
    {
        $this->seed(EggTypeSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('data-egg-viewer', false)
            ->assertSee('data-egg-canvas', false)
            ->assertDontSee('Puppy')
            ->assertDontSee('Kitten')
            ->assertDontSee('Parakeet');
        $this->get('/register')->assertOk()->assertSee('Create an account');
        $this->get('/login')->assertOk()->assertSee('Sign in to my pet home');

        $response = $this->post('/register', [
            'name' => 'Avery Player',
            'email' => 'avery@example.com',
            'password' => 'cozy-garden-password',
            'password_confirmation' => 'cozy-garden-password',
        ]);

        $response->assertRedirect(route('garden'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'avery@example.com', 'coins' => 100]);

        $user = User::query()->where('email', 'avery@example.com')->firstOrFail();
        $this->assertSame(1, $user->eggs()->count());
        $this->assertDatabaseHas('eggs', [
            'user_id' => $user->id,
            'egg_type_id' => EggType::query()->where('slug', 'meadow')->value('id'),
            'status' => 'incubating',
        ]);
    }

    public function test_care_progress_and_hatching_are_saved_for_the_owner(): void
    {
        $user = User::factory()->create();
        $eggType = $this->createEggType();
        $this->mock(HatchlingLottery::class)
            ->shouldReceive('draw')
            ->once()
            ->andReturn(['species' => 'Bunny', 'coat_color' => '#e6d8cf']);
        $this->actingAs($user);

        $adoption = $this->post(route('eggs.adopt', $eggType));
        $egg = Egg::query()->firstOrFail();
        $adoption->assertRedirect(route('garden').'#egg-'.$egg->id);
        $this->get(route('garden'))
            ->assertOk()
            ->assertSee('id="egg-'.$egg->id.'"', false)
            ->assertSee('data-egg-viewer', false)
            ->assertSee('data-egg-color="#f7dfcf"', false)
            ->assertSee('data-egg-canvas', false)
            ->assertSee('Drag to rotate your egg');

        foreach (['warm', 'clean', 'comfort', 'warm', 'clean'] as $action) {
            $this->post(route('eggs.care', $egg), ['action' => $action])
                ->assertRedirect(route('garden').'#egg-'.$egg->id);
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
            'coat_color' => '#e6d8cf',
            'hunger' => 0,
            'placement' => null,
        ]);
        $this->assertSame(5, $egg->careLogs()->count());
        $this->assertSame('hatch', session('pet_action'));
        $this->get(route('garden'))
            ->assertOk()
            ->assertSee('data-garden-page', false)
            ->assertSee('Your egg is hatching!')
            ->assertSee('Interactive 3D Bunny. Drag to rotate; tap to jump.')
            ->assertSee('data-pet-species="Bunny"', false)
            ->assertSee('data-pet-id="'.$egg->pet->id.'"', false)
            ->assertSee('data-pet-coat-color="#e6d8cf"', false)
            ->assertSee('data-pet-action="hatch"', false)
            ->assertSee('data-pet-deceased="false"', false)
            ->assertSee('data-pet-canvas', false)
            ->assertDontSee('pet-model__body', false)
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

    public function test_the_first_egg_is_free_and_an_active_companion_blocks_another_adoption(): void
    {
        $user = User::factory()->create(['coins' => 100]);
        $eggType = $this->createEggType();
        $this->actingAs($user);

        $adoption = $this->post(route('eggs.adopt', $eggType));
        $egg = $user->eggs()->firstOrFail();
        $adoption
            ->assertRedirect(route('garden').'#egg-'.$egg->id)
            ->assertSessionHas('status', 'Your first Pawprint Egg is free!');

        $this->from(route('garden'))
            ->post(route('eggs.adopt', $eggType))
            ->assertRedirect(route('garden'))
            ->assertSessionHasErrors([
                'egg' => 'Care for your current egg or pet before adopting another companion.',
            ]);

        $this->assertDatabaseHas('users', ['id' => $user->id, 'coins' => 100]);
        $this->assertSame(1, $user->eggs()->count());
    }

    public function test_a_rotten_egg_can_be_replaced_for_500_coins(): void
    {
        $this->travelTo(now());
        $user = User::factory()->create(['coins' => 1000]);
        $eggType = $this->createEggType();
        $egg = Egg::query()->create([
            'user_id' => $user->id,
            'egg_type_id' => $eggType->id,
            'adopted_at' => now()->subHours(25),
            'last_cared_at' => now()->subHours(25),
        ]);
        $this->actingAs($user);

        $this->get(route('garden'))->assertOk();

        $this->assertDatabaseHas('eggs', ['id' => $egg->id, 'status' => 'rotten']);

        $adoption = $this->post(route('eggs.adopt', $eggType));
        $replacement = $user->eggs()->latest('id')->firstOrFail();
        $adoption
            ->assertRedirect(route('garden').'#egg-'.$replacement->id)
            ->assertSessionHas('status', 'Pawprint Egg adopted for 500 coins.');

        $this->assertDatabaseHas('users', ['id' => $user->id, 'coins' => 500]);
        $this->assertSame(2, $user->eggs()->count());
    }

    public function test_a_replacement_egg_is_rejected_when_the_player_has_fewer_than_500_coins(): void
    {
        $user = User::factory()->create(['coins' => 499]);
        $eggType = $this->createEggType();
        $egg = Egg::query()->create([
            'user_id' => $user->id,
            'egg_type_id' => $eggType->id,
            'status' => 'rotten',
            'adopted_at' => now()->subHours(25),
            'last_cared_at' => now()->subHours(25),
            'rotten_at' => now()->subHour(),
        ]);

        $this->actingAs($user)
            ->from(route('garden'))
            ->post(route('eggs.adopt', $eggType))
            ->assertRedirect(route('garden'))
            ->assertSessionHasErrors(['egg' => 'You need 500 coins to adopt a replacement egg.']);

        $this->assertDatabaseHas('users', ['id' => $user->id, 'coins' => 499]);
        $this->assertSame(1, $user->eggs()->count());
    }

    public function test_hatching_can_reveal_a_rare_bird_from_any_egg_shell(): void
    {
        $user = User::factory()->create();
        $eggType = $this->createEggType(['Bunny']);
        $egg = Egg::query()->create([
            'user_id' => $user->id,
            'egg_type_id' => $eggType->id,
            'adopted_at' => now(),
        ]);
        $this->mock(HatchlingLottery::class)
            ->shouldReceive('draw')
            ->once()
            ->andReturn(['species' => 'Budgie', 'coat_color' => '#a8d86e']);
        $this->actingAs($user);

        foreach (['warm', 'clean', 'comfort', 'warm', 'clean'] as $action) {
            $this->post(route('eggs.care', $egg), ['action' => $action])
                ->assertRedirect(route('garden').'#egg-'.$egg->id);
        }

        $this->assertDatabaseHas('pets', [
            'egg_id' => $egg->id,
            'species' => 'Budgie',
            'coat_color' => '#a8d86e',
        ]);
    }

    /**
     * @param  list<string>  $possiblePets
     */
    private function createEggType(array $possiblePets = ['Bunny']): EggType
    {
        return EggType::query()->create([
            'name' => 'Pawprint Egg',
            'slug' => 'meadow',
            'description' => 'A warm speckled egg.',
            'emoji' => '🥚',
            'shell_color' => '#f7dfcf',
            'accent_color' => '#b9634d',
            'possible_pets' => $possiblePets,
            'hatch_actions_required' => 5,
        ]);
    }
}
