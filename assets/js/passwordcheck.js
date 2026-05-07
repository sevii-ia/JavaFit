/* Author: Vsevolod Zyabkin */

document.addEventListener('DOMContentLoaded', () => {
    const passwordInput = document.querySelector('[name="password"]');
    const confirmPasswordInput = document.querySelector('[name="confirm-password"]');
    const form = document.querySelector('form');

    passwordInput.addEventListener('input', () => {
        if (passwordInput.value.length < 8) {
            passwordInput.setCustomValidity('La contraseña debe tener al menos 8 caracteres.');
        } else {
            passwordInput.setCustomValidity('');
        }
    });

    confirmPasswordInput.addEventListener('input', () => {
        if (confirmPasswordInput.value !== passwordInput.value) {
            confirmPasswordInput.setCustomValidity('Las contraseñas no coinciden.');
        } else {
            confirmPasswordInput.setCustomValidity('');
        }
    });

    // Manejo del envío del formulario
    if (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            try {
                const response = await fetch('assets/php/changepassword.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.text();
                const responseEl = document.querySelector('.response');
                responseEl.innerText = data;

                const ok = data.includes('exitosamente');
                responseEl.className = 'response ' + (ok ? 'response-success' : 'response-error');

                if (ok) {
                    setTimeout(() => {
                        window.location.href = 'perfil.php';
                    }, 1500);
                }
            } catch (error) {
                document.querySelector('.response').innerText = 'Error al conectar con el servidor.';
                console.error('Error:', error);
            }
        });
    }
});