// Reemplazamos el evento 'blur' con un evento de clic en el botón
const sendCodeButton = document.createElement('button');
sendCodeButton.textContent = 'Enviar Código';
sendCodeButton.type = 'button';

const emailInput = document.getElementById('correo');
emailInput.insertAdjacentElement('afterend', sendCodeButton);

// Validar correo electrónico
emailInput.addEventListener('input', () => {
    const email = emailInput.value.trim();

    if (!email) {
        emailInput.setCustomValidity('Por favor, ingrese un correo válido.');
    } else {
        emailInput.setCustomValidity('');
    }

    emailInput.reportValidity();
});

// Manejar el clic en el botón para enviar el código
sendCodeButton.addEventListener('click', function() {
    const email = emailInput.value.trim();
    const responseP = document.querySelector('.response');

    if (!email) {
        emailInput.setCustomValidity('Por favor, ingrese un correo válido antes de enviar el código.');
        emailInput.reportValidity();
        return;
    }

    // Enviar solicitud para generar y enviar el código
    fetch('assets/php/generarcodigo.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({ correo: email }),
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