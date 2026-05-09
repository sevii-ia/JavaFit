/* Author: Vsevolod Zyabkin */

document.addEventListener('DOMContentLoaded', () => {
    const passwordInput = document.querySelector('[name="password"]');
    const confirmPasswordInput = document.querySelector('[name="confirm-password"]');
    const form = document.getElementById('changePasswordForm');
    const responseEl = document.querySelector('.response');

    if (!passwordInput || !confirmPasswordInput) {
        return;
    }

    passwordInput.addEventListener('input', () => {
        if (passwordInput.value.length < 8) {
            passwordInput.setCustomValidity('La contrasena debe tener al menos 8 caracteres.');
        } else {
            passwordInput.setCustomValidity('');
        }
    });

    confirmPasswordInput.addEventListener('input', () => {
        if (confirmPasswordInput.value !== passwordInput.value) {
            confirmPasswordInput.setCustomValidity('Las contrasenas no coinciden.');
        } else {
            confirmPasswordInput.setCustomValidity('');
        }
    });

    if (!form || form.getAttribute('action') !== 'assets/php/changepassword.php') {
        return;
    }

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        try {
            const response = await fetch('assets/php/changepassword.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.text();
            if (responseEl) {
                responseEl.innerText = data;
                const ok = data.includes('exitosamente');
                responseEl.className = 'response ' + (ok ? 'response-success' : 'response-error');
            }

            if (data.includes('exitosamente')) {
                setTimeout(() => {
                    window.location.href = 'perfil.php';
                }, 1500);
            }
        } catch (error) {
            if (responseEl) {
                responseEl.innerText = 'Error al conectar con el servidor.';
                responseEl.className = 'response response-error';
            }
            console.error('Error:', error);
        }
    });
});
