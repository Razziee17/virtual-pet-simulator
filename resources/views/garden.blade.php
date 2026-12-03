@extends('layouts.game')

@section('title', 'My garden')

@section('content')
<div class="container page">
    <div class="page-heading">
        <div>
            <span class="eyebrow">Your cozy corner</span>
            <h1>Hello, {{ auth()->user()->name }} 🌱</h1>
            <p>Every visit and every little act of care helps a new friend grow.</p>
        </div>
        <a class="button secondary" href="{{ route('home') }}">Visit the welcome page</a>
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

    <h2 class="section-title">Your little friends</h2>
    @forelse ($eggs as $egg)
        <article class="card garden-card" style="margin-bottom:16px;">
            <div class="garden-card-top">
                <div class="garden-title">
                    <span class="egg-icon" style="background: {{ $egg->eggType->shell_color }}33;" aria-hidden="true">{{ $egg->eggType->emoji }}</span>
                    <div>
                        <h2>{{ $egg->eggType->name }}</h2>
                        <p>Adopted {{ $egg->adopted_at->diffForHumans() }}</p>
                    </div>
                </div>
                <span class="tag">{{ $egg->status === 'hatched' ? 'Hatched' : 'Needs care' }}</span>
            </div>

            @if ($egg->status === 'incubating')
                <div class="egg-care-scene">
                    <x-egg-interaction
                        :name="$egg->eggType->name"
                        :emoji="$egg->eggType->emoji"
                        :variant="$egg->eggType->slug"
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
            @else
                <div class="pet-reveal">
                    <span class="pet-face" aria-hidden="true">🐾</span>
                    <div>
                        <h3>Meet {{ $egg->pet->name }}!</h3>
                        <p>Your {{ strtolower($egg->pet->species) }} is ready for its next adventure. Keep their needs balanced as time passes.</p>
                    </div>
                </div>
                <section class="pet-status" aria-label="Pet condition">
                    <div class="placement-heading">
                        <div>
                            <h3>Pet care</h3>
                            <p>Hunger rises over time; the other meters gradually fall.</p>
                        </div>
                    </div>
                    <div class="pet-stat-grid">
                        @foreach ([
                            'Health' => $egg->pet->health,
                            'Hunger' => $egg->pet->hunger,
                            'Happiness' => $egg->pet->happiness,
                            'Cleanliness' => $egg->pet->cleanliness,
                            'Energy' => $egg->pet->energy,
                        ] as $label => $value)
                            <div class="stat">
                                <div class="stat-label"><span>{{ $label }}</span><strong>{{ $value }}%</strong></div>
                                <div class="stat-track" role="progressbar" aria-label="{{ $label }}" aria-valuenow="{{ $value }}" aria-valuemin="0" aria-valuemax="100">
                                    <span class="{{ $label === 'Hunger' ? 'hunger-level' : '' }}" style="width: {{ $value }}%;"></span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="care-actions">
                        @foreach ([
                            'feed' => ['icon' => '🍓', 'label' => 'Feed'],
                            'clean' => ['icon' => '🫧', 'label' => 'Clean'],
                            'play' => ['icon' => '🧶', 'label' => 'Play'],
                            'rest' => ['icon' => '💤', 'label' => 'Rest'],
                        ] as $action => $careAction)
                            <form method="POST" action="{{ route('pets.care', $egg->pet) }}">
                                @csrf
                                <input type="hidden" name="action" value="{{ $action }}">
                                <button class="button small {{ $action === 'feed' ? '' : 'secondary' }}" type="submit">
                                    {{ $careAction['icon'] }} {{ $careAction['label'] }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                    <p class="muted" style="margin:12px 0 0; font-size:12px;">Feeding lowers hunger, playing uses energy, and resting restores it. Neglected hunger or cleanliness can affect health.</p>
                </section>
                <section class="placement-panel" aria-label="Pet placement">
                    <div class="placement-heading">
                        <div>
                            <h3>{{ $egg->pet->placement === null ? 'Choose a home for your pet' : 'Your pet is ready for an adventure' }}</h3>
                            <p>You can switch your pet's setup anytime.</p>
                        </div>
                        @if ($egg->pet->placement !== null)
                            <span class="tag">Current setup: {{ $egg->pet->placement === 'cage' ? 'Cozy cage' : 'Leash' }}</span>
                        @endif
                    </div>
                    <div class="placement-options">
                        @foreach ([
                            'cage' => ['icon' => '🏡', 'name' => 'Cozy cage', 'description' => 'A safe little place to rest.'],
                            'leash' => ['icon' => '🦮', 'name' => 'Leash', 'description' => 'Take your pet along on walks.'],
                        ] as $placement => $option)
                            <form method="POST" action="{{ route('pets.placement', $egg->pet) }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="placement" value="{{ $placement }}">
                                <button
                                    class="placement-choice {{ $egg->pet->placement === $placement ? 'is-selected' : '' }}"
                                    type="submit"
                                    aria-pressed="{{ $egg->pet->placement === $placement ? 'true' : 'false' }}"
                                >
                                    <span class="placement-icon" aria-hidden="true">{{ $option['icon'] }}</span>
                                    <span class="placement-copy">
                                        <strong>{{ $option['name'] }}</strong>
                                        <small>{{ $option['description'] }}</small>
                                    </span>
                                    <span class="placement-action">{{ $egg->pet->placement === $placement ? 'Selected' : 'Choose' }}</span>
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
            <h3>Your garden is ready for its first egg</h3>
            <p>Choose a shell below to begin your little adventure.</p>
        </div>
    @endforelse

    <h2 class="section-title">Choose an egg to adopt</h2>
    <div class="egg-grid">
        @foreach ($eggTypes as $eggType)
            <article class="card egg-card">
                <div class="egg-card-head">
                    <span class="egg-icon" style="background: {{ $eggType->shell_color }};" aria-hidden="true">{{ $eggType->emoji }}</span>
                    <div>
                        <h3>{{ $eggType->name }}</h3>
                        <span class="muted" style="font-size:12px;">A new mystery awaits</span>
                    </div>
                </div>
                <p>{{ $eggType->description }}</p>
                <p><strong>Possible friends:</strong> {{ implode(', ', $eggType->possible_pets) }}</p>
                <form method="POST" action="{{ route('eggs.adopt', $eggType) }}">
                    @csrf
                    <button class="button small" type="submit">Adopt this egg</button>
                </form>
            </article>
        @endforeach
    </div>
</div>
@endsection
