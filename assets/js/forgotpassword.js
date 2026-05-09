/* Author: Vsevolod Zyabkin */

document.addEventListener('DOMContentLoaded', () => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    const emailInput = document.getElementById('correo');
    const passInput = document.getElementById('password');
    const confirmInput = document.getElementById('confirm-password');
    const sendBtn = document.getElementById('sendCodeBtn');
    const form = document.getElementById('changePasswordForm');
    const responseEl = document.querySelector('.response');

    sendBtn.addEventListener('click', () => {
        const email = emailInput.value.trim();
        if (!email) {
            emailInput.setCustomValidity('Por favor, ingrese un correo valido.');
            emailInput.reportValidity();
            return;
        }

        sendBtn.disabled = true;
        sendBtn.textContent = 'Enviando...';
        responseEl.textContent = '';
        responseEl.className = 'response';

        fetch('assets/php/generarcodigo.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ correo: email, csrf_token: csrfToken })
        })
            .then((r) => r.text())
            .then((msg) => {
                responseEl.textContent = msg;
                responseEl.className = 'response ' + (msg.toLowerCase().includes('error') ? 'error' : 'success');

                setTimeout(() => {
                    sendBtn.disabled = false;
                    sendBtn.textContent = 'Reenviar codigo';
                }, 30000);
            })
            .catch(() => {
                responseEl.textContent = 'Error al enviar el codigo. Intentalo de nuevo.';
                responseEl.className = 'response error';
                sendBtn.disabled = false;
                sendBtn.textContent = 'Enviar codigo';
            });
    });

    passInput.addEventListener('input', () => {
        passInput.setCustomValidity(
            passInput.value.length < 8 ? 'La contrasena debe tener al menos 8 caracteres.' : ''
        );
    });

    confirmInput.addEventListener('input', () => {
        confirmInput.setCustomValidity(
            confirmInput.value !== passInput.value ? 'Las contrasenas no coinciden.' : ''
        );
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        responseEl.textContent = '';
        responseEl.className = 'response';

        try {
            const formData = new FormData(form);
            formData.set('csrf_token', csrfToken);

            const res = await fetch('assets/php/changepassword.php', {
                method: 'POST',
                body: formData
            });
            const text = await res.text();
            const ok = text.toLowerCase().includes('exitosamente');

            responseEl.textContent = text;
            responseEl.className = 'response ' + (ok ? 'success' : 'error');

            if (ok) {
                setTimeout(() => {
                    window.location.href = 'login.php?success=password_changed';
                }, 1500);
            }
        } catch {
            responseEl.textContent = 'Error al conectar con el servidor.';
            responseEl.className = 'response error';
        }
    });
});
