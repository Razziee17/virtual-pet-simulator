const gardenPage = document.querySelector('[data-garden-page]');
const petModels = gardenPage
    || document.querySelector('[data-pet-viewer]')
    || document.querySelector('[data-egg-viewer]')
    ? import('./pet-models')
    : null;

if (gardenPage) {
    let gardenRequestPending = false;

    gardenPage.addEventListener('submit', async (event) => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement) || form.method !== 'post') {
            return;
        }

        event.preventDefault();

        if (gardenRequestPending || form.dataset.submitting === 'true') {
            return;
        }

        const submitButtons = Array.from(form.querySelectorAll('button[type="submit"], button:not([type])'));
        const currentEggId = form.closest('article[id^="egg-"]')?.id;
        gardenRequestPending = true;
        form.dataset.submitting = 'true';
        form.setAttribute('aria-busy', 'true');
        submitButtons.forEach((button) => {
            button.disabled = true;
            button.classList.add('is-loading');
        });

        try {
            const actionUrl = new URL(form.getAttribute('action') || window.location.href, window.location.href);
            const response = await fetch(`${actionUrl.pathname}${actionUrl.search}`, {
                method: form.method,
                body: new FormData(form),
                headers: {
                    Accept: 'text/html',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
            const responseHtml = await response.text();

            if (!response.ok) {
                throw new Error(`Garden action returned HTTP ${response.status}.`);
            }

            const responseDocument = new DOMParser().parseFromString(responseHtml, 'text/html');
            const updatedPage = responseDocument.querySelector('[data-garden-page]');

            if (!updatedPage) {
                window.location.assign(response.url);
                return;
            }

            const retainsCurrentEgg = currentEggId
                && Array.from(updatedPage.querySelectorAll('article[id^="egg-"]'))
                    .some((egg) => egg.id === currentEggId);
            const targetEggId = retainsCurrentEgg
                ? currentEggId
                : updatedPage.querySelector('article[id^="egg-"]')?.id;
            const currentViewers = new Map(
                Array.from(gardenPage.querySelectorAll('[data-pet-viewer]'), (viewer) => [viewer.dataset.petId, viewer]),
            );
            const preservedViewers = [];

            updatedPage.querySelectorAll('[data-pet-viewer]').forEach((viewer) => {
                const currentViewer = currentViewers.get(viewer.dataset.petId);

                if (
                    currentViewer
                    && currentViewer.dataset.petDeceased === viewer.dataset.petDeceased
                ) {
                    currentViewer.dataset.petAction = viewer.dataset.petAction;
                    const placeholder = updatedPage.ownerDocument.createComment('');
                    viewer.replaceWith(placeholder);
                    preservedViewers.push([placeholder, currentViewer]);
                }
            });

            gardenPage.replaceChildren(...Array.from(updatedPage.childNodes));
            preservedViewers.forEach(([placeholder, viewer]) => placeholder.replaceWith(viewer));

            if (targetEggId) {
                history.replaceState(null, '', `#${targetEggId}`);
                document.getElementById(targetEggId)?.scrollIntoView({ block: 'start' });
            }

            if (petModels) {
                petModels
                    .then((module) => {
                        module.refreshPetViewers(gardenPage);
                        module.refreshEggViewers(gardenPage);
                    })
                    .catch((error) => console.error('Pet models could not be refreshed.', error));
            }
        } catch (error) {
            console.error('Garden action failed.', error);
            let alert = gardenPage.querySelector('[data-garden-action-error]');

            if (!alert) {
                alert = document.createElement('div');
                alert.className = 'alert error';
                alert.setAttribute('role', 'alert');
                alert.dataset.gardenActionError = '';
                gardenPage.prepend(alert);
            }

            alert.textContent = error instanceof Error
                ? `Your action could not be completed: ${error.message}`
                : 'Your action could not be completed. Please try again.';
        } finally {
            gardenRequestPending = false;
            form.dataset.submitting = 'false';
            form.removeAttribute('aria-busy');
            submitButtons.forEach((button) => {
                button.disabled = false;
                button.classList.remove('is-loading');
            });
        }
    });
}
