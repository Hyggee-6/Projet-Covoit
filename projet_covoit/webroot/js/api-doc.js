'use strict';

// Les requêtes utilisent la session de connexion existante, sans jeton dans le JavaScript.
document.querySelectorAll('.api-endpoint').forEach((section) => {
    const button = section.querySelector('.api-test');
    const status = section.querySelector('.api-status');
    const output = section.querySelector('.api-output');
    const idInput = section.querySelector('.api-id');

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

        button.disabled = true;
        status.textContent = 'Requête en cours…';
        try {
            const response = await fetch(url, {
                method: 'GET',
                headers: { Accept: 'application/json' },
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
