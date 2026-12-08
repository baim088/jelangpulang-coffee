import './bootstrap';

function initLiveSearch() {
    const formStates = new WeakMap();

    const fetchAndSwap = async (form) => {
        const state = formStates.get(form) || {};
        state.controller?.abort();
        const controller = new AbortController();
        state.controller = controller;
        formStates.set(form, state);

        const url = new URL(form.getAttribute('action') || window.location.href, window.location.origin);
        for (const [key, value] of new FormData(form).entries()) {
            url.searchParams.set(key, String(value));
        }
        url.searchParams.delete('page');

        const targets = Array.from(document.querySelectorAll('[data-live-results]'));
        targets.forEach((el) => el.classList.add('opacity-70'));

        try {
            const response = await fetch(url.toString(), {
                headers: { 'Accept': 'text/html' },
                signal: controller.signal,
                credentials: 'same-origin',
            });

            if (response.redirected && response.url.includes('/login')) {
                window.location.href = response.url;
                return;
            }
            if (!response.ok) return;

            const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
            targets.forEach((el) => {
                const key = el.getAttribute('data-live-results');
                const next = doc.querySelector(`[data-live-results="${CSS.escape(key)}"]`);
                if (next && el.innerHTML !== next.innerHTML) {
                    el.innerHTML = next.innerHTML;
                }
            });
            window.history.replaceState({}, '', url.toString());
        } catch (err) {
            if (err.name !== 'AbortError') {
                // Abaikan gangguan jaringan sementara saat mengetik; tombol Terapkan tetap bisa submit manual.
            }
        } finally {
            if (formStates.get(form)?.controller === controller) {
                targets.forEach((el) => el.classList.remove('opacity-70'));
            }
        }
    };

    document.addEventListener('input', (event) => {
        const input = event.target;
        if (!(input instanceof HTMLInputElement) || (input.name !== 'search' && input.name !== 'q')) {
            return;
        }

        const form = input.closest('form[data-live-search]');
        if (!form) return;

        const state = formStates.get(form) || {};
        clearTimeout(state.timer);
        state.timer = setTimeout(() => fetchAndSwap(form), 250);
        formStates.set(form, state);
    });

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.matches('form[data-live-search]')) {
            return;
        }

        const state = formStates.get(form);
        if (state) {
            clearTimeout(state.timer);
            state.controller?.abort();
        }
    });
}

initLiveSearch();
