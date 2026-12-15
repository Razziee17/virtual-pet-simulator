@extends('layouts.game')

@section('title', 'Mini-games')

@section('content')
<div class="container page">
    <div class="page-heading">
        <div>
            <span class="eyebrow">Play and earn</span>
            <h1>Mini-games</h1>
            <p>Pick a game, earn coins, and stock up on treats for your pet.</p>
        </div>
        <span class="inventory-pill inventory-pill--coin" aria-label="Coin balance">🪙 {{ $coinBalance }} coins</span>
    </div>

    @if (session('status'))
        <div class="alert" role="status">{{ session('status') }}</div>
    @endif

    <div class="game-grid">
        @php($gameIcons = [
            'treat-shuffle' => '🥣',
            'pet-trivia' => '🧠',
            'pawprint-detective' => '🔎',
            'care-challenge' => '💚',
        ])
        @foreach ($games as $slug => $game)
            <article class="card game-card game-card--{{ $slug }}">
                <div class="game-card-top">
                    <span class="game-icon" aria-hidden="true">{{ $gameIcons[$slug] }}</span>
                    <span class="game-reward">🪙 {{ $game['reward'] }} coins</span>
                </div>
                <span class="eyebrow">{{ $game['category'] }}</span>
                <h2>{{ $game['name'] }}</h2>
                <p>{{ $game['description'] }}</p>
                <form method="POST" action="{{ route('mini-games.rounds.start') }}">
                    @csrf
                    <input type="hidden" name="game" value="{{ $slug }}">
                    <button class="button" type="submit">Play {{ $game['name'] }} <span aria-hidden="true">→</span></button>
                </form>
            </article>
        @endforeach
    </div>

    @if ($rounds->isNotEmpty())
        <section class="game-round-list" aria-label="Recent game rounds">
            <h2 class="section-title">Recent rounds</h2>
            @foreach ($rounds as $round)
                <div class="game-round-row">
                    <strong>{{ $games[$round->game]['name'] }}</strong>
                    <span class="round-status {{ $round->completed_at === null ? 'round-status--pending' : ($round->won ? 'round-status--won' : 'round-status--played') }}">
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
