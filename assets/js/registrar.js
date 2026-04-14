/* Author: Vsevolod Zyabkin */

(function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    const form = document.getElementById('register-form');
    const verifyPanel = document.getElementById('verify-panel');
    const submitBtn = document.getElementById('register-submit');
    const registerErr = document.getElementById('register-error');
    const verifyInfo = document.getElementById('verify-info');
    const codeInput = document.getElementById('codigo-registro');
    const verifyBtn = document.getElementById('verify-submit');
    const verifyErr = document.getElementById('verify-error');
    const backBtn = document.getElementById('verify-back');

    // Paso 1: enviar datos del formulario, recibir código de verificación por email
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        registerErr.style.display = 'none';
        submitBtn.disabled = true;
        submitBtn.textContent = 'Enviando…';

        try {
            const fd = new FormData(form);
            fd.set('type', 'registro');
            fd.set('csrf_token', csrfToken);
            const res = await fetch('assets/php/generarcodigo.php', {
                method: 'POST',
                body: fd
            });
            const data = await res.json();

            if (data.success) {
                form.hidden = true;
                verifyPanel.hidden = false;
                verifyInfo.innerHTML =
                    'Hemos enviado un código de 6 dígitos a <strong>' +
                    data.email + '</strong>. Introdúcelo para completar tu registro.';
                codeInput.focus();
            } else {
                registerErr.textContent = data.error || 'Error desconocido';
                registerErr.style.display = 'block';
                submitBtn.disabled = false;
                submitBtn.textContent = 'Registrar';
            }
        } catch {
            registerErr.textContent = 'Error de conexión. Inténtalo de nuevo.';
            registerErr.style.display = 'block';
            submitBtn.disabled = false;
            submitBtn.textContent = 'Registrar';
        }
    });

    // Paso 2: verificar el código
    verifyBtn.addEventListener('click', async () => {
        verifyErr.style.display = 'none';
        verifyBtn.disabled = true;
        verifyBtn.textContent = 'Verificando…';

        try {
            const fd = new FormData();
            fd.append('type', 'registro');
            fd.append('codigo', codeInput.value.trim());
            fd.append('csrf_token', csrfToken);
            const res = await fetch('assets/php/verificar_codigo.php', {
                method: 'POST',
                body: fd
            });
            const data = await res.json();

            if (data.success) {
                window.location.href = data.redirect;
            } else {
                verifyErr.textContent = data.error || 'Código incorrecto';
                verifyErr.style.display = 'block';
                if (data.expired) {
                    // Codigo expirado — mostrar formulario de nuevo
                    verifyPanel.hidden = true;
                    form.hidden = false;
                }
                verifyBtn.disabled = false;
                verifyBtn.textContent = 'Verificar';
            }
        } catch {
            verifyErr.textContent = 'Error de conexión. Inténtalo de nuevo.';
            verifyErr.style.display = 'block';
            verifyBtn.disabled = false;
            verifyBtn.textContent = 'Verificar';
        }
    });

    codeInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') verifyBtn.click();
    });

    backBtn.addEventListener('click', () => {
        verifyPanel.hidden = true;
        form.hidden = false;
        submitBtn.disabled = false;
        submitBtn.textContent = 'Registrar';
    });
})();
