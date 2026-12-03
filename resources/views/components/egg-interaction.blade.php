@props([
    'name' => 'Meadow Egg',
    'emoji' => '🌱',
    'variant' => 'meadow',
])

<div class="egg-interaction" data-egg-scene>
    <div class="egg-scene-stars" aria-hidden="true">
        <span>✦</span>
        <span>✧</span>
        <span>✦</span>
    </div>
    <div class="egg-scene-floor" aria-hidden="true"></div>
    <button
        class="egg-model egg-model--{{ $variant }}"
        type="button"
        aria-label="Tap or drag to interact with {{ $name }}"
        data-egg-name="{{ $name }}"
    >
        <span class="egg-shell">
            <span class="egg-shell-shimmer" aria-hidden="true"></span>
            <span class="egg-shell-mark" aria-hidden="true">{{ $emoji }}</span>
            <span class="egg-shell-speckle egg-shell-speckle--one" aria-hidden="true"></span>
            <span class="egg-shell-speckle egg-shell-speckle--two" aria-hidden="true"></span>
            <span class="egg-shell-speckle egg-shell-speckle--three" aria-hidden="true"></span>
        </span>
    </button>
    <p class="egg-scene-hint" data-egg-message aria-live="polite">Drag to turn your egg, or tap to say hello.</p>
</div>
