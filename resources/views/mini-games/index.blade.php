@extends('layouts.game')

@section('title', 'Mini-games')

@section('content')
<div class="container page">
    <div class="page-heading">
        <div>
            <span class="eyebrow">Play and earn</span>
            <h1>Mini-games</h1>
            <p>Win coins to save for a replacement egg.</p>
        </div>
        <span class="inventory-pill" aria-label="Coin balance">🪙 {{ auth()->user()->coins }} coins</span>
    </div>

    @if (session('status'))
        <div class="alert" role="status">{{ session('status') }}</div>
    @endif

    <div class="game-grid">
        @foreach ($games as $slug => $game)
            <article class="card game-card">
                <span class="eyebrow">{{ $slug === 'treat-shuffle' ? 'Quick game' : 'Knowledge game' }}</span>
                <h2>{{ $game['name'] }}</h2>
                <p>{{ $game['description'] }}</p>
                <p><strong>Reward: {{ $game['reward'] }} coins</strong> for a correct answer.</p>
                <form method="POST" action="{{ route('mini-games.rounds.start') }}">
                    @csrf
                    <input type="hidden" name="game" value="{{ $slug }}">
                    <button class="button small" type="submit">Play {{ $game['name'] }}</button>
                </form>
            </article>
        @endforeach
    </div>

    @if ($rounds->isNotEmpty())
        <section class="game-round-list" aria-label="Recent game rounds">
            <h2 class="section-title">Recent rounds</h2>
            @foreach ($rounds as $round)
                <div class="game-round-row">
                    <span>{{ $round->game === 'treat-shuffle' ? 'Treat Shuffle' : 'Pet Trivia' }}</span>
                    <span>
                        @if ($round->completed_at === null)
                            {{ $round->expires_at->isPast() ? 'Expired' : 'In progress' }}
                        @elseif ($round->won)
                            Won · {{ $round->reward_coins }} coins
                        @else
                            Played
                        @endif
                    </span>
                </div>
            @endforeach
        </section>
    @endif
</div>
@endsection
