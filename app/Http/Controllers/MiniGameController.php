<?php

namespace App\Http\Controllers;

use App\Models\MiniGameRound;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MiniGameController extends Controller
{
    private const GAMES = [
        'treat-shuffle' => [
            'name' => 'Treat Shuffle',
            'description' => 'Watch the cups and pick the one hiding the treat.',
            'category' => 'Quick game',
            'reward' => 25,
        ],
        'pet-trivia' => [
            'name' => 'Pet Trivia',
            'description' => 'Answer a quick question about animal care.',
            'category' => 'Knowledge game',
            'reward' => 35,
        ],
        'pawprint-detective' => [
            'name' => 'Pawprint Detective',
            'description' => 'Use the clues to discover which animal left the tracks.',
            'category' => 'Mystery game',
            'reward' => 40,
        ],
        'care-challenge' => [
            'name' => 'Pet Care Challenge',
            'description' => 'Make the kindest choice in a little pet-care scenario.',
            'category' => 'Care game',
            'reward' => 45,
        ],
    ];

    private const TRIVIA_QUESTIONS = [
        [
            'prompt' => 'Which animal is known for purring when content?',
            'choices' => ['Cat', 'Parakeet', 'Rabbit'],
            'answer' => 'Cat',
        ],
        [
            'prompt' => 'Which pet needs fresh water available every day?',
            'choices' => ['Only birds', 'Only dogs', 'All pets'],
            'answer' => 'All pets',
        ],
        [
            'prompt' => 'What should you do when a pet seems unwell?',
            'choices' => ['Ignore it', 'Ask a vet for help', 'Skip its water'],
            'answer' => 'Ask a vet for help',
        ],
    ];

    public function index(Request $request): View
    {
        return view('mini-games.index', [
            'games' => self::GAMES,
            'rounds' => $request->user()->miniGameRounds()->latest()->limit(5)->get(),
            'coinBalance' => $request->user()->coins,
        ]);
    }

    public function start(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'game' => ['required', Rule::in(array_keys(self::GAMES))],
        ]);

        [$prompt, $choices, $answer] = match ($validated['game']) {
            'treat-shuffle' => $this->createTreatShuffle(),
            'pet-trivia' => $this->createTriviaQuestion(),
            'pawprint-detective' => $this->createPawprintQuestion(),
            'care-challenge' => $this->createCareChallenge(),
        };

        $round = $request->user()->miniGameRounds()->create([
            'game' => $validated['game'],
            'prompt' => $prompt,
            'choices' => $choices,
            'correct_answer' => $answer,
            'reward_coins' => self::GAMES[$validated['game']]['reward'],
            'expires_at' => now()->addMinutes(10),
        ]);

        return to_route('mini-games.rounds.show', $round);
    }

    public function show(Request $request, MiniGameRound $round): View
    {
        $round = $request->user()->miniGameRounds()->whereKey($round->getKey())->firstOrFail();

        return view('mini-games.round', [
            'round' => $round,
            'gameName' => self::GAMES[$round->game]['name'],
        ]);
    }

    public function answer(Request $request, MiniGameRound $round): RedirectResponse
    {
        $round = $request->user()->miniGameRounds()->whereKey($round->getKey())->firstOrFail();

        $validated = $request->validate([
            'answer' => ['required', 'string', Rule::in($round->choices)],
        ]);

        $result = DB::transaction(function () use ($request, $round, $validated): array {
            $lockedRound = $request->user()->miniGameRounds()
                ->whereKey($round->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRound->completed_at !== null) {
                return ['state' => 'completed'];
            }

            if ($lockedRound->expires_at->lessThanOrEqualTo(now())) {
                $lockedRound->completed_at = now();
                $lockedRound->save();

                return ['state' => 'expired'];
            }

            $won = hash_equals($lockedRound->correct_answer, $validated['answer']);
            $lockedRound->completed_at = now();
            $lockedRound->won = $won;
            $lockedRound->save();

            if ($won) {
                $user = $request->user()->newQuery()
                    ->whereKey($request->user()->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();
                $user->increment('coins', $lockedRound->reward_coins);
            }

            return ['state' => $won ? 'won' : 'missed', 'reward' => $lockedRound->reward_coins];
        });

        $status = match ($result['state']) {
            'expired' => 'That game round expired. Start a new round to play again.',
            'completed' => 'This game round has already been completed.',
            'won' => "Correct! You earned {$result['reward']} coins.",
            default => 'Not quite this time. Try another round!',
        };

        return to_route('mini-games.rounds.show', $round)->with('status', $status);
    }

    /**
     * @return array{string, list<string>, string}
     */
    private function createTreatShuffle(): array
    {
        $choices = ['Cup 1', 'Cup 2', 'Cup 3'];

        return [
            'Which cup is hiding the treat?',
            $choices,
            Arr::random($choices),
        ];
    }

    /**
     * @return array{string, list<string>, string}
     */
    private function createTriviaQuestion(): array
    {
        $question = Arr::random(self::TRIVIA_QUESTIONS);

        return [$question['prompt'], $question['choices'], $question['answer']];
    }

    /**
     * @return array{string, list<string>, string}
     */
    private function createPawprintQuestion(): array
    {
        $question = Arr::random([
            [
                'prompt' => 'This animal has feathers, a beak, and can mimic sounds. Who left the tracks?',
                'choices' => ['Parrot', 'Rabbit', 'Cat'],
                'answer' => 'Parrot',
            ],
            [
                'prompt' => 'This pet has long ears, a twitching nose, and loves to hop. Who is it?',
                'choices' => ['Dog', 'Bunny', 'Budgie'],
                'answer' => 'Bunny',
            ],
            [
                'prompt' => 'This companion has whiskers, retractable claws, and a fondness for naps. Who is it?',
                'choices' => ['Cat', 'Duckling', 'Rabbit'],
                'answer' => 'Cat',
            ],
        ]);

        return [$question['prompt'], $question['choices'], $question['answer']];
    }

    /**
     * @return array{string, list<string>, string}
     */
    private function createCareChallenge(): array
    {
        $question = Arr::random([
            [
                'prompt' => 'Your pet looks thirsty after playing. What should you do?',
                'choices' => ['Offer fresh water', 'Hide the water bowl', 'Wait until tomorrow'],
                'answer' => 'Offer fresh water',
            ],
            [
                'prompt' => 'Your pet has a dirty coat. What is the caring choice?',
                'choices' => ['Give them a gentle clean', 'Ignore it', 'Use a loud vacuum'],
                'answer' => 'Give them a gentle clean',
            ],
            [
                'prompt' => 'Your pet is sleepy and low on energy. What helps most?',
                'choices' => ['Let them rest', 'Keep them running', 'Skip their quiet time'],
                'answer' => 'Let them rest',
            ],
        ]);

        return [$question['prompt'], $question['choices'], $question['answer']];
    }
}
