/* Author: Vsevolod Zyabkin */

const sendCodeButton = document.createElement('button');
sendCodeButton.textContent = 'Enviar Código';
sendCodeButton.type = 'button';

const emailInput = document.querySelector('[name="correo"]');
emailInput.insertAdjacentElement('afterend', sendCodeButton);

emailInput.addEventListener('input', () => {
    const email = emailInput.value.trim();

    if (!email) {
        emailInput.setCustomValidity('Por favor, ingrese un correo válido.');
    } else {
        emailInput.setCustomValidity('');
    }

    emailInput.reportValidity();
});

// Agregar evento al botón para enviar el código
sendCodeButton.addEventListener('click', function () {
    const email = emailInput.value.trim();
    const responseP = document.querySelector('.response');

    if (!email) {
        emailInput.setCustomValidity('Por favor, ingrese un correo válido antes de enviar el código.');
        emailInput.reportValidity();
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    sendCodeButton.disabled = true;
    responseP.className = 'response';
    responseP.textContent = 'Enviando...';

    fetch('assets/php/generarcodigo.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ correo: email, csrf_token: csrfToken }),
    })
        .then(response => response.text())
        .then(data => {
            const text = data.trim();
            if (!text) {
                responseP.className = 'response response-error';
                responseP.textContent = 'Error del servidor (respuesta vacía).';
                sendCodeButton.disabled = false;
                return;
            }
            const isSuccess = text.toLowerCase().includes('enviado') || text.toLowerCase().includes('válido');
            responseP.className = 'response ' + (isSuccess ? 'response-success' : 'response-error');
            responseP.textContent = text;
            if (!isSuccess) sendCodeButton.disabled = false;
        })
        .catch(() => {
            responseP.className = 'response response-error';
            responseP.textContent = 'Ocurrió un error al enviar la solicitud.';
            sendCodeButton.disabled = false;
        });
});
