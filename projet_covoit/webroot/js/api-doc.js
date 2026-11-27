'use strict';

// Les écritures transmettent le jeton CSRF fourni par le serveur, sans lire le cookie HttpOnly.
document.querySelectorAll('.api-endpoint').forEach((section) => {
    const button = section.querySelector('.api-test');
    const status = section.querySelector('.api-status');
    const output = section.querySelector('.api-output');
    const idInput = section.querySelector('.api-id');
    const method = section.dataset.method || 'GET';
    const bodyInput = section.querySelector('.api-body');

    button.addEventListener('click', async () => {
        let url = section.dataset.endpoint;
        output.hidden = true;
        output.textContent = '';
        if (idInput) {
            const id = idInput.value.trim();
            if (!/^[1-9][0-9]*$/.test(id) || !idInput.checkValidity()) {
                status.textContent = 'Saisissez un identifiant entier positif.';
                return;
            }
            url = url.replace('__ID__', encodeURIComponent(id));
        }

        const headers = { Accept: 'application/json' };
        let body;
        if (method !== 'GET') {
            const csrf = section.closest('.api-doc').dataset.csrf;
            if (!csrf) {
                status.textContent = 'Jeton CSRF absent. Rechargez la page.';
                return;
            }
            headers['X-CSRF-Token'] = csrf;
            if (bodyInput) {
                try {
                    const parsed = JSON.parse(bodyInput.value);
                    if (!parsed || typeof parsed !== 'object' || Array.isArray(parsed)) {
                        throw new Error('Un objet JSON est attendu.');
                    }
                    body = JSON.stringify(parsed);
                    headers['Content-Type'] = 'application/json';
                } catch (error) {
                    status.textContent = `Corps JSON invalide : ${error.message}`;
                    return;
                }
            }
            if (!window.confirm(`${method} ${url} — Modifier réellement la base ?`)) {
                return;
            }
        }
        button.disabled = true;
        status.textContent = 'Requête en cours…';
        try {
            const response = await fetch(url, {
                method,
                headers,
                body,
                credentials: 'same-origin',
                cache: 'no-store',
            });
            status.textContent = `HTTP ${response.status}${response.ok ? ' — succès' : ' — erreur'}`;
            if (!(response.headers.get('content-type') || '').includes('application/json')) {
                throw new Error('La réponse du serveur n’est pas au format JSON.');
            }
            const data = await response.json();
            output.textContent = JSON.stringify(data, null, 2);
            output.hidden = false;
        } catch (error) {
            status.textContent += ` ${error.message}`;
        } finally {
            button.disabled = false;
        }
    });
});
