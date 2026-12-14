@extends('layouts.game')

@section('title', $gameName)

@section('content')
<div class="container page">
    <article class="card game-round">
        <span class="eyebrow">{{ $gameName }}</span>
        <h1>{{ $round->prompt }}</h1>
        <p>Choose your answer before {{ $round->expires_at->format('g:i A') }}. A correct answer earns {{ $round->reward_coins }} coins.</p>

        @if (session('status'))
            <div class="alert" role="status">{{ session('status') }}</div>
        @endif

        @if ($round->completed_at !== null)
            @if ($round->won)
                <p class="alert">You won this round and earned {{ $round->reward_coins }} coins.</p>
            @else
                <p class="alert error">
                    @if ($round->completed_at->greaterThanOrEqualTo($round->expires_at))
                        This round expired before it was answered.
                    @else
                        Not quite. The correct answer was {{ $round->correct_answer }}.
                    @endif
                </p>
            @endif
        @elseif ($round->expires_at->isPast())
            <p class="alert error">This round expired. Start a new game to try again.</p>
        @else
            <form method="POST" action="{{ route('mini-games.rounds.answer', $round) }}">
                @csrf
                <div class="game-choices">
                    @foreach ($round->choices as $choice)
                        <label class="game-choice">
                            <input type="radio" name="answer" value="{{ $choice }}" required>
                            <span>{{ $choice }}</span>
                        </label>
                    @endforeach
                </div>
                @error('answer')
                    <p class="alert error">{{ $message }}</p>
                @enderror
                <button class="button" type="submit">Submit answer</button>
            </form>
        @endif

        <div class="actions">
            <a class="button secondary" href="{{ route('mini-games.index') }}">Back to mini-games</a>
            <a class="button secondary" href="{{ route('garden') }}">My pets</a>
        </div>
    </article>
</div>
@endsection
