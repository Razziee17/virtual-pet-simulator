document.querySelectorAll('[data-egg-scene]').forEach((scene) => {
    const egg = scene.querySelector('.egg-model');
    const message = scene.querySelector('[data-egg-message]');

    if (!egg || !message) {
        return;
    }

    let pointerStartX = 0;
    let pointerStartY = 0;
    let initialTiltX = -8;
    let initialTiltY = -18;
    let wasDragged = false;

    egg.addEventListener('pointerdown', (event) => {
        pointerStartX = event.clientX;
        pointerStartY = event.clientY;
        initialTiltX = Number.parseFloat(egg.style.getPropertyValue('--tilt-x')) || -8;
        initialTiltY = Number.parseFloat(egg.style.getPropertyValue('--tilt-y')) || -18;
        wasDragged = false;
        egg.classList.add('is-dragging');
        egg.setPointerCapture(event.pointerId);
    });

    egg.addEventListener('pointermove', (event) => {
        if (!egg.classList.contains('is-dragging')) {
            return;
        }

        const horizontalMovement = event.clientX - pointerStartX;
        const verticalMovement = event.clientY - pointerStartY;

        if (Math.abs(horizontalMovement) + Math.abs(verticalMovement) > 4) {
            wasDragged = true;
        }

        const tiltX = Math.max(-35, Math.min(35, initialTiltX - verticalMovement * 0.45));
        const tiltY = initialTiltY + horizontalMovement * 0.55;

        egg.style.setProperty('--tilt-x', `${tiltX}deg`);
        egg.style.setProperty('--tilt-y', `${tiltY}deg`);
    });

    const stopDragging = () => {
        egg.classList.remove('is-dragging');
    };

    egg.addEventListener('pointerup', stopDragging);
    egg.addEventListener('pointercancel', stopDragging);
    egg.addEventListener('lostpointercapture', stopDragging);

    egg.addEventListener('click', (event) => {
        if (wasDragged) {
            event.preventDefault();
            wasDragged = false;
            message.textContent = 'Your egg turns gently in the light.';
            return;
        }

        egg.classList.remove('is-wiggling');
        void egg.offsetWidth;
        egg.classList.add('is-wiggling');
        message.textContent = `${egg.dataset.eggName} wiggles softly. It knows you are here!`;

        window.setTimeout(() => {
            egg.classList.remove('is-wiggling');
        }, 700);
    });
});
