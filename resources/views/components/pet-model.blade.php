@props([
    'species',
    'action' => null,
    'petId' => null,
    'coatColor' => null,
    'eggColor' => '#f7dfcf',
    'deceased' => false,
    'petName' => null,
    'diedAt' => null,
])

<div class="pet-model-stage">
    <div
        class="pet-model-viewer {{ $deceased ? 'pet-model-viewer--memorial' : '' }}"
        data-pet-viewer
        data-pet-id="{{ $petId }}"
        data-pet-species="{{ $species }}"
        data-pet-coat-color="{{ $coatColor }}"
        data-egg-color="{{ $eggColor }}"
        data-pet-action="{{ $action }}"
        data-pet-deceased="{{ $deceased ? 'true' : 'false' }}"
        data-pet-name="{{ $petName ?? $species }}"
        data-pet-died-at="{{ $diedAt }}"
        role="img"
        aria-label="{{ $deceased ? 'In loving memory of ' . ($petName ?? $species) . '. 3D grave. Drag to look around.' : 'Interactive 3D ' . $species . '. Drag to rotate; tap to jump.' }}"
    >
        <canvas data-pet-canvas aria-hidden="true"></canvas>
        <span class="pet-model-hint" aria-hidden="true">{{ $deceased ? 'Drag to look around the memorial' : 'Drag to rotate · tap to play' }}</span>
        <p class="pet-model-unavailable" data-pet-unavailable hidden>3D viewing is not supported by this browser.</p>
    </div>
</div>
