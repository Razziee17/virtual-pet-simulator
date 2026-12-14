@props(['species', 'action' => null, 'petId' => null, 'coatColor' => null, 'eggColor' => '#f7dfcf'])

<div class="pet-model-stage">
    <div
        class="pet-model-viewer"
        data-pet-viewer
        data-pet-id="{{ $petId }}"
        data-pet-species="{{ $species }}"
        data-pet-coat-color="{{ $coatColor }}"
        data-egg-color="{{ $eggColor }}"
        data-pet-action="{{ $action }}"
        role="img"
        aria-label="Interactive 3D {{ $species }}. Drag to rotate; tap to jump."
    >
        <canvas data-pet-canvas aria-hidden="true"></canvas>
        <span class="pet-model-hint" aria-hidden="true">Drag to rotate · tap to play</span>
        <p class="pet-model-unavailable" data-pet-unavailable hidden>3D pet viewing is not supported by this browser.</p>
    </div>
</div>
