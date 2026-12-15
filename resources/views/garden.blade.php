@extends('layouts.game')

@section('title', 'My pets')

@section('content')
<div class="container page" data-garden-page>
    <div class="page-heading">
        <div>
            <span class="eyebrow">Your pet home</span>
            <h1>Hello, {{ auth()->user()->name }} 🐾</h1>
            <p>Care for your one companion at a time and keep them safe every day.</p>
        </div>
        <div class="actions">
            <span class="inventory-pill inventory-pill--coin" aria-label="Coin balance">🪙 {{ $coinBalance }} coins</span>
            <span class="inventory-pill inventory-pill--food" aria-label="Food portions">🍓 {{ $foodCount }} meals</span>
            <span class="inventory-pill inventory-pill--medicine" aria-label="Medicine supplies">🩹 {{ $medicineCount }} doses</span>
            <a class="button secondary" href="{{ route('mini-games.index') }}">Play for coins</a>
            <a class="button secondary" href="{{ route('shop.index') }}">Visit shop</a>
        </div>
    </div>

    @if (session('status'))
        <div class="alert" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert error" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h2 class="section-title">Your eggs and pets</h2>
    @forelse ($eggs as $egg)
        @php
            $pet = $egg->pet;
            $careDeadline = ($egg->last_cared_at ?? $egg->adopted_at)->copy()->addHours(24);
        @endphp
        <article id="egg-{{ $egg->id }}" class="card garden-card" style="margin-bottom:16px;">
            <div class="garden-card-top">
                <div class="garden-title">
                    <span class="egg-icon" style="background: {{ $egg->eggType->shell_color }}33;" aria-hidden="true">🥚</span>
                    <div>
                        <h2>{{ $egg->eggType->name }}</h2>
                        <p>Adopted {{ $egg->adopted_at->diffForHumans() }}</p>
                    </div>
                </div>
                <span class="tag">
                    @if ($egg->status === 'rotten')
                        Rotten
                    @elseif ($pet?->died_at !== null)
                        Pet passed away
                    @elseif ($egg->status === 'hatched')
                        Hatched
                    @else
                        Needs care
                    @endif
                </span>
            </div>

            @if ($egg->status === 'incubating')
                <div class="egg-care-scene">
                    <x-egg-interaction
                        :name="$egg->eggType->name"
                        :color="$egg->eggType->shell_color"
                    />
                </div>
                <div class="progress-wrap">
                    <div class="progress-label"><span>Hatching progress</span><span>{{ $egg->hatch_progress }}%</span></div>
                    <div class="progress-track" role="progressbar" aria-label="Hatching progress" aria-valuenow="{{ $egg->hatch_progress }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-fill" style="width: {{ $egg->hatch_progress }}%;"></div>
                    </div>
                </div>
                <div class="stat-grid">
                    @foreach (['Warmth' => $egg->warmth, 'Cleanliness' => $egg->cleanliness, 'Affection' => $egg->affection] as $label => $value)
                        <div class="stat">
                            <div class="stat-label"><span>{{ $label }}</span><strong>{{ $value }}%</strong></div>
                            <div class="stat-track"><span style="width: {{ $value }}%;"></span></div>
                        </div>
                    @endforeach
                </div>
                <div class="care-actions">
                    <form method="POST" action="{{ route('eggs.care', $egg) }}">
                        @csrf
                        <input type="hidden" name="action" value="warm">
                        <button class="button small" type="submit">☀️ Keep warm</button>
                    </form>
                    <form method="POST" action="{{ route('eggs.care', $egg) }}">
                        @csrf
                        <input type="hidden" name="action" value="clean">
                        <button class="button small secondary" type="submit">🫧 Clean shell</button>
                    </form>
                    <form method="POST" action="{{ route('eggs.care', $egg) }}">
                        @csrf
                        <input type="hidden" name="action" value="comfort">
                        <button class="button small secondary" type="submit">💚 Say hello</button>
                    </form>
                </div>
                <p class="muted" style="margin:15px 0 0; font-size:12px;">For a safe hatch, fill the progress bar and keep every care need at 70% or higher.</p>
                <p class="muted" style="margin:8px 0 0; font-size:12px;">Care for this egg before {{ $careDeadline->format('M j, g:i A') }}. Eggs left without care for 24 hours will rot.</p>
            @elseif ($egg->status === 'rotten')
                <div class="life-panel" role="status">
                    <h3>This egg has gone rotten</h3>
                    <p>It was left without care for 24 hours. Play mini-games to earn coins for a replacement egg.</p>
                </div>
            @elseif ($pet !== null && $pet->died_at !== null)
                <div class="pet-reveal">
                    <x-pet-model
                        :species="$pet->species"
                        :pet-id="$pet->id"
                        :coat-color="$pet->coat_color"
                        :deceased="true"
                        :pet-name="$pet->name"
                        :died-at="$pet->died_at->format('M j, Y')"
                    />
                    <div>
                        <h3>{{ $pet->name }} passed away</h3>
                        <p>A little memorial for your companion. You can earn coins and adopt another egg when you are ready.</p>
                    </div>
                </div>
                <div class="life-panel" role="status">
                    <h3>Companion lost</h3>
                    <p>Care for your pet at least once every 24 hours to keep them healthy and safe.</p>
                </div>
            @elseif ($pet !== null)
                <div class="pet-reveal">
                    <x-pet-model
                        :species="$pet->species"
                        :action="session('pet_action')"
                        :pet-id="$pet->id"
                        :coat-color="$pet->coat_color"
                        :egg-color="$egg->eggType->shell_color"
                        :pet-name="$pet->name"
                    />
                    <div>
                        @if (session('pet_action') === 'hatch')
                            <h3 data-hatch-title>Your egg is hatching!</h3>
                            <p data-hatch-message>A surprise friend is breaking out of the shell.</p>
                        @else
                            <h3>Meet {{ $pet->name }}!</h3>
                            <p>Your {{ strtolower($pet->species) }} is ready for its next adventure. Keep their needs balanced as time passes.</p>
                        @endif
                    </div>
                </div>
                <form class="pet-name-form" method="POST" action="{{ route('pets.name', $pet) }}">
                    @csrf
                    @method('PUT')
                    <label for="pet-name-{{ $pet->id }}">Your pet's name</label>
                    <div class="pet-name-controls">
                        <input
                            id="pet-name-{{ $pet->id }}"
                            type="text"
                            name="name"
                            value="{{ old('name', $pet->name) }}"
                            maxlength="32"
                            required
                        >
                        <button class="button small" type="submit">Save name</button>
                    </div>
                    @error('name')
                        <p class="form-error" role="alert">{{ $message }}</p>
                    @enderror
                </form>
                <section class="pet-status" aria-label="Pet condition">
                    <div class="placement-heading">
                        <div>
                            <h3>Pet care</h3>
                            <p>Hunger rises over time; the other meters gradually fall.</p>
                        </div>
                    </div>
                    <div class="pet-stat-grid">
                        @foreach ([
                            'Health' => $pet->health,
                            'Hunger' => $pet->hunger,
                            'Happiness' => $pet->happiness,
                            'Cleanliness' => $pet->cleanliness,
                            'Energy' => $pet->energy,
                        ] as $label => $value)
                            <div class="stat">
                                <div class="stat-label"><span>{{ $label }}</span><strong>{{ $value }}%</strong></div>
                                <div class="stat-track" role="progressbar" aria-label="{{ $label }}" aria-valuenow="{{ $value }}" aria-valuemin="0" aria-valuemax="100">
                                    <span class="{{ $label === 'Hunger' ? 'hunger-level' : '' }}" style="width: {{ $value }}%;"></span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @php($illness = $pet->illnessDetails())
                    @if ($illness !== null)
                        <div class="illness-panel" role="status">
                            <h4>{{ $illness['name'] }}</h4>
                            <p>Symptoms: {{ implode(', ', $illness['symptoms']) }}.</p>
                            @if ($pet->needsCareBeforeTreatment())
                                <p>Care for your pet’s hunger or cleanliness before treatment.</p>
                            @elseif ($medicineCount > 0)
                                <form method="POST" action="{{ route('pets.care', $pet) }}">
                                    @csrf
                                    <input type="hidden" name="action" value="treat">
                                    <button class="button small" type="submit">🩹 Give medicine</button>
                                </form>
                            @else
                                <p>You are out of medicine. <a href="{{ route('shop.index') }}">Buy a medicine dose</a>.</p>
                            @endif
                        </div>
                    @endif
                    <div class="care-actions">
                        @foreach ([
                            'feed' => ['icon' => '🍓', 'label' => 'Feed'],
                            'clean' => ['icon' => '🫧', 'label' => 'Clean'],
                            'play' => ['icon' => '🧶', 'label' => 'Play'],
                            'rest' => ['icon' => '💤', 'label' => 'Rest'],
                        ] as $action => $careAction)
                            @if ($action === 'feed' && $foodCount < 1)
                                <a class="button small" href="{{ route('shop.index') }}">Buy food</a>
                            @else
                                <form method="POST" action="{{ route('pets.care', $pet) }}">
                                    @csrf
                                    <input type="hidden" name="action" value="{{ $action }}">
                                    <button class="button small {{ $action === 'feed' ? '' : 'secondary' }}" type="submit">
                                        {{ $careAction['icon'] }} {{ $careAction['label'] }}
                                    </button>
                                </form>
                            @endif
                        @endforeach
                    </div>
                    <p class="muted" style="margin:12px 0 0; font-size:12px;">Each meal uses one food portion. Playing uses energy, and resting restores it. Care for your pet at least once every 24 hours.</p>
                    @php($petDeadline = ($pet->last_cared_at ?? $pet->created_at)->copy()->addHours(24))
                    <p class="muted" style="margin:8px 0 0; font-size:12px;">Next care deadline: {{ $petDeadline->format('M j, g:i A') }}.</p>
                </section>
                <section class="placement-panel" aria-label="Pet placement">
                    <div class="placement-heading">
                        <div>
                            <h3>{{ $pet->placement === null ? 'Choose a home for your pet' : 'Your pet is ready for an adventure' }}</h3>
                            <p>You can switch your pet's setup anytime.</p>
                        </div>
                        @if ($pet->placement !== null)
                            <span class="tag">Current setup: {{ $pet->placement === 'cage' ? 'Cozy cage' : 'Leash' }}</span>
                        @endif
                    </div>
                    <div class="placement-options">
                        @foreach ([
                            'cage' => ['icon' => '🏡', 'name' => 'Cozy cage', 'description' => 'A safe little place to rest.'],
                            'leash' => ['icon' => '🦮', 'name' => 'Leash', 'description' => 'Take your pet along on walks.'],
                        ] as $placement => $option)
                            <form method="POST" action="{{ route('pets.placement', $pet) }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="placement" value="{{ $placement }}">
                                <button
                                    class="placement-choice {{ $pet->placement === $placement ? 'is-selected' : '' }}"
                                    type="submit"
                                    aria-pressed="{{ $pet->placement === $placement ? 'true' : 'false' }}"
                                >
                                    <span class="placement-icon" aria-hidden="true">{{ $option['icon'] }}</span>
                                    <span class="placement-copy">
                                        <strong>{{ $option['name'] }}</strong>
                                        <small>{{ $option['description'] }}</small>
                                    </span>
                                    <span class="placement-action">{{ $pet->placement === $placement ? 'Selected' : 'Choose' }}</span>
                                </button>
                            </form>
                        @endforeach
                    </div>
                </section>
            @endif
        </article>
    @empty
        <div class="card empty-state">
            <div class="empty-emoji" aria-hidden="true">🪺</div>
            <h3>Your pet home is ready for its first egg</h3>
            <p>Choose a shell below to begin your little adventure.</p>
        </div>
    @endforelse

    <h2 class="section-title">Choose an egg to adopt</h2>
    <div class="egg-grid">
        @foreach ($eggTypes as $eggType)
            <article class="card egg-card">
                <div class="egg-card-head">
                    <span class="egg-icon" style="background: {{ $eggType->shell_color }};" aria-hidden="true">🥚</span>
                    <div>
                        <h3>{{ $eggType->name }}</h3>
                        <span class="muted" style="font-size:12px;">{{ $hasAdoptedEgg ? "{$eggType->price} coins" : 'Free first egg' }}</span>
                    </div>
                </div>
                <p>{{ $eggType->description }}</p>
                <form method="POST" action="{{ route('eggs.adopt', $eggType) }}">
                    @csrf
                    <button
                        class="button small"
                        type="submit"
                        @disabled($hasActiveCompanion || ($hasAdoptedEgg && $coinBalance < $eggType->price))
                    >
                        @if ($hasActiveCompanion)
                            Care for your companion first
                        @elseif ($hasAdoptedEgg && $coinBalance < $eggType->price)
                            Earn more coins to adopt
                        @else
                            {{ $hasAdoptedEgg ? "Adopt for {$eggType->price} coins" : 'Adopt your free egg' }}
                        @endif
                    </button>
                </form>
            </article>
        @endforeach
    </div>
</div>
@endsection
