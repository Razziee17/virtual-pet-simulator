@extends('layouts.game')

@section('title', 'Meet your next best friend')

@section('content')
<div class="container">
    <section class="hero">
        <div>
            <span class="eyebrow">A best friend is about to hatch</span>
            <h1>Every best friend begins as a little mystery.</h1>
            <p>Care for a mysterious 3D egg, help it hatch, and discover which real animal companion has been waiting inside.</p>
            <div class="actions">
                <a class="button" href="{{ route('register') }}">Meet your first pet <span aria-hidden="true">→</span></a>
                <a class="button secondary" href="{{ route('login') }}">I have an account</a>
            </div>
        </div>
        <div class="egg-art">
            <x-egg-interaction name="Meadow Egg" variant="meadow" />
        </div>
    </section>

    <section id="how-it-works" class="feature-row" aria-label="How the game works">
        <article class="feature">
            <span class="feature-icon" aria-hidden="true">🥚</span>
            <h3>Choose a pet egg</h3>
            <p>Choose a shell and keep its possible hatchling a surprise until the moment it opens.</p>
        </article>
        <article class="feature">
            <span class="feature-icon" aria-hidden="true">🧺</span>
            <h3>Care while it hatches</h3>
            <p>Keep your egg warm, clean, and loved. Each small act brings the hatchling closer.</p>
        </article>
        <article class="feature">
            <span class="feature-icon" aria-hidden="true">🐾</span>
            <h3>Meet a real animal</h3>
            <p>Your egg hatches into one of its possible pets, with a 3D-style model to welcome home.</p>
        </article>
    </section>

</div>
@endsection
