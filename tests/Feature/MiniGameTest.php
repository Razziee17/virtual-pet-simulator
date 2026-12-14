<?php

namespace Tests\Feature;

use App\Models\MiniGameRound;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MiniGameTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_correct_answer_awards_coins_and_a_round_cannot_be_replayed(): void
    {
        $user = User::factory()->create(['coins' => 100]);
        $this->actingAs($user);

        $this->get(route('mini-games.index'))
            ->assertOk()
            ->assertSee('Treat Shuffle')
            ->assertSee('Pet Trivia')
            ->assertSee('Pawprint Detective')
            ->assertSee('Pet Care Challenge');

        $this->post(route('mini-games.rounds.start'), ['game' => 'treat-shuffle'])
            ->assertRedirect();
        $round = MiniGameRound::query()->firstOrFail();

        $this->get(route('mini-games.rounds.show', $round))
            ->assertOk()
            ->assertDontSee('correct_answer');

        $this->post(route('mini-games.rounds.answer', $round), ['answer' => $round->correct_answer])
            ->assertRedirect(route('mini-games.rounds.show', $round))
            ->assertSessionHas('status', 'Correct! You earned 25 coins.');

        $this->assertDatabaseHas('users', ['id' => $user->id, 'coins' => 125]);
        $this->assertDatabaseHas('mini_game_rounds', [
            'id' => $round->id,
            'won' => true,
            'reward_coins' => 25,
        ]);

        $this->post(route('mini-games.rounds.answer', $round), ['answer' => $round->correct_answer])
            ->assertRedirect(route('mini-games.rounds.show', $round))
            ->assertSessionHas('status', 'This game round has already been completed.');

        $this->assertDatabaseHas('users', ['id' => $user->id, 'coins' => 125]);
    }

    public function test_an_incorrect_answer_does_not_award_coins(): void
    {
        $user = User::factory()->create(['coins' => 100]);
        $this->actingAs($user)
            ->post(route('mini-games.rounds.start'), ['game' => 'treat-shuffle'])
            ->assertRedirect();
        $round = MiniGameRound::query()->firstOrFail();
        $incorrectAnswer = collect($round->choices)
            ->first(fn (string $choice): bool => $choice !== $round->correct_answer);

        $this->post(route('mini-games.rounds.answer', $round), ['answer' => $incorrectAnswer])
            ->assertRedirect(route('mini-games.rounds.show', $round))
            ->assertSessionHas('status', 'Not quite this time. Try another round!');

        $this->assertDatabaseHas('users', ['id' => $user->id, 'coins' => 100]);
        $this->assertDatabaseHas('mini_game_rounds', ['id' => $round->id, 'won' => false]);
    }

    public function test_pet_trivia_awards_its_higher_reward_for_a_correct_answer(): void
    {
        $user = User::factory()->create(['coins' => 100]);

        $this->actingAs($user)
            ->post(route('mini-games.rounds.start'), ['game' => 'pet-trivia'])
            ->assertRedirect();
        $round = MiniGameRound::query()->firstOrFail();

        $this->post(route('mini-games.rounds.answer', $round), ['answer' => $round->correct_answer])
            ->assertRedirect(route('mini-games.rounds.show', $round))
            ->assertSessionHas('status', 'Correct! You earned 35 coins.');

        $this->assertDatabaseHas('users', ['id' => $user->id, 'coins' => 135]);
        $this->assertDatabaseHas('mini_game_rounds', [
            'id' => $round->id,
            'game' => 'pet-trivia',
            'won' => true,
        ]);
    }

    public function test_the_new_mini_games_award_their_listed_rewards(): void
    {
        $user = User::factory()->create(['coins' => 0]);

        foreach ([
            'pawprint-detective' => 40,
            'care-challenge' => 45,
        ] as $game => $reward) {
            $this->actingAs($user)
                ->post(route('mini-games.rounds.start'), ['game' => $game])
                ->assertRedirect();
            $round = $user->miniGameRounds()->latest('id')->firstOrFail();

            $this->post(route('mini-games.rounds.answer', $round), ['answer' => $round->correct_answer])
                ->assertRedirect(route('mini-games.rounds.show', $round))
                ->assertSessionHas('status', "Correct! You earned {$reward} coins.");

            $this->assertDatabaseHas('mini_game_rounds', [
                'id' => $round->id,
                'game' => $game,
                'reward_coins' => $reward,
                'won' => true,
            ]);
        }

        $this->assertDatabaseHas('users', ['id' => $user->id, 'coins' => 85]);
    }

    public function test_game_rounds_are_private_to_their_owner(): void
    {
        $owner = User::factory()->create();
        $round = $owner->miniGameRounds()->create([
            'game' => 'treat-shuffle',
            'prompt' => 'Which cup is hiding the treat?',
            'choices' => ['Cup 1', 'Cup 2', 'Cup 3'],
            'correct_answer' => 'Cup 2',
            'reward_coins' => 25,
            'expires_at' => now()->addMinutes(10),
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('mini-games.rounds.show', $round))
            ->assertNotFound();

        $this->assertDatabaseHas('mini_game_rounds', [
            'id' => $round->id,
            'completed_at' => null,
        ]);
    }

    public function test_an_expired_game_round_cannot_award_coins(): void
    {
        $this->travelTo(now());
        $user = User::factory()->create(['coins' => 100]);
        $round = $user->miniGameRounds()->create([
            'game' => 'treat-shuffle',
            'prompt' => 'Which cup is hiding the treat?',
            'choices' => ['Cup 1', 'Cup 2', 'Cup 3'],
            'correct_answer' => 'Cup 2',
            'reward_coins' => 25,
            'expires_at' => now()->subSecond(),
        ]);

        $this->actingAs($user)
            ->post(route('mini-games.rounds.answer', $round), ['answer' => 'Cup 2'])
            ->assertRedirect(route('mini-games.rounds.show', $round))
            ->assertSessionHas('status', 'That game round expired. Start a new round to play again.');

        $this->assertDatabaseHas('users', ['id' => $user->id, 'coins' => 100]);
        $this->assertDatabaseHas('mini_game_rounds', [
            'id' => $round->id,
            'completed_at' => now(),
            'won' => false,
        ]);
    }
}
