@props([
    'name' => 'Meadow Egg',
    'color' => '#f7dfcf',
])

<div
    class="egg-interaction"
    data-egg-viewer
    data-egg-name="{{ $name }}"
    data-egg-color="{{ $color }}"
    role="img"
    aria-label="Interactive 3D {{ $name }}. Drag to rotate; tap to make it wiggle."
>
    <div class="egg-scene-stars" aria-hidden="true">
        <span>✦</span>
        <span>✧</span>
        <span>✦</span>
    </div>
    <div class="egg-scene-floor" aria-hidden="true"></div>
    <canvas class="egg-canvas" data-egg-canvas aria-hidden="true"></canvas>
    <p class="egg-unavailable" data-egg-unavailable hidden>3D egg viewing is not supported by this browser.</p>
    <p class="egg-scene-hint" data-egg-message aria-live="polite">Drag to rotate your egg, or tap to make it wiggle.</p>
</div>
