/* Author: Vsevolod Zyabkin */

document.addEventListener('DOMContentLoaded', () => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    const emailInput = document.getElementById('correo');
    const passInput = document.getElementById('password');
    const confirmInput = document.getElementById('confirm-password');
    const sendBtn = document.getElementById('sendCodeBtn');
    const form = document.getElementById('changePasswordForm');
    const responseEl = document.querySelector('.response');

    // Enviar código de verificación al correo ingresado
    sendBtn.addEventListener('click', () => {
        const email = emailInput.value.trim();
        if (!email) {
            emailInput.setCustomValidity('Por favor, ingrese un correo válido.');
            emailInput.reportValidity();
            return;
        }
        sendBtn.disabled = true;
        sendBtn.textContent = 'Enviando…';
        responseEl.textContent = '';
        responseEl.className = 'response';

        fetch('assets/php/generarcodigo.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ correo: email, csrf_token: csrfToken })
        })
            .then(r => r.text())
            .then(msg => {
                responseEl.textContent = msg;
                responseEl.className = 'response ' + (msg.toLowerCase().includes('error') ? 'error' : 'success');
                // Rehabilitar el botón después de 30 segundos
                setTimeout(() => {
                    sendBtn.disabled = false;
                    sendBtn.textContent = 'Reenviar código';
                }, 30000);
            })
            .catch(() => {
                responseEl.textContent = 'Error al enviar el código. Inténtalo de nuevo.';
                responseEl.className = 'response error';
                sendBtn.disabled = false;
                sendBtn.textContent = 'Enviar código';
            });
    });

    // Validación en tiempo real para contraseña y confirmación
    passInput.addEventListener('input', () => {
        passInput.setCustomValidity(
            passInput.value.length < 8 ? 'La contraseña debe tener al menos 8 caracteres.' : ''
        );
    });

    confirmInput.addEventListener('input', () => {
        confirmInput.setCustomValidity(
            confirmInput.value !== passInput.value ? 'Las contraseñas no coinciden.' : ''
        );
    });

    // Envía el formulario para cambiar la contraseña
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        responseEl.textContent = '';
        responseEl.className = 'response';

        try {
            const res = await fetch('assets/php/changepassword.php', {
                method: 'POST',
                body: new FormData(form)
            });
            const text = await res.text();
            const ok = text.toLowerCase().includes('exitosamente');

            responseEl.textContent = text;
            responseEl.className = 'response ' + (ok ? 'success' : 'error');

            if (ok) {
                setTimeout(() => { window.location.href = 'login.php?success=password_changed'; }, 1500);
            }
        } catch {
            responseEl.textContent = 'Error al conectar con el servidor.';
            responseEl.className = 'response error';
        }
    });
});
