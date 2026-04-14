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
sendCodeButton.addEventListener('click', function() {
    const email = emailInput.value.trim();
    const responseP = document.querySelector('.response');

    if (!email) {
        emailInput.setCustomValidity('Por favor, ingrese un correo válido antes de enviar el código.');
        emailInput.reportValidity();
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    fetch('assets/php/generarcodigo.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({ correo: email, csrf_token: csrfToken }),
    })
    .then(response => response.text())
    .then(data => {
        responseP.textContent = data;
    })
    .catch(error => {
        console.error('Error:', error);
        responseP.textContent = 'Ocurrió un error al enviar la solicitud.';
    });
});
