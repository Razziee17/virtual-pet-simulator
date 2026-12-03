@extends('layouts.game')

@section('title', 'A little world to care for')

@section('content')
<div class="container">
    <section class="hero">
        <div>
            <span class="eyebrow">A tiny world, all yours</span>
            <h1>Every little friend starts with a little care.</h1>
            <p>Choose a mysterious egg, keep it cozy, and discover who’s waiting inside. Your garden is a gentle place to grow together.</p>
            <div class="actions">
                <a class="button" href="{{ route('register') }}">Adopt your first egg <span aria-hidden="true">→</span></a>
                <a class="button secondary" href="{{ route('login') }}">I have an account</a>
            </div>
        </div>
        <div class="egg-art">
            <x-egg-interaction name="Meadow Egg" emoji="🌼" variant="meadow" />
        </div>
    </section>

    <section id="how-it-works" class="feature-row" aria-label="How the game works">
        <article class="feature">
            <span class="feature-icon" aria-hidden="true">🥚</span>
            <h3>Pick an egg</h3>
            <p>Every shell holds a different possibility. Choose the one that feels like your kind of magic.</p>
        </article>
        <article class="feature">
            <span class="feature-icon" aria-hidden="true">🧺</span>
            <h3>Care as it grows</h3>
            <p>Keep your egg warm, clean, and loved. Each small act brings the hatchling closer.</p>
        </article>
        <article class="feature">
            <span class="feature-icon" aria-hidden="true">🐾</span>
            <h3>Meet your new friend</h3>
            <p>Once its needs are met and the progress is complete, your new companion arrives.</p>
        </article>
    </section>
</div>
@endsection
