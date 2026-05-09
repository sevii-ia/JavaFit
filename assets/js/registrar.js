/* Author: Vsevolod Zyabkin */

(function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    const form = document.getElementById('register-form');
    const verifyPanel = document.getElementById('verify-panel');
    const submitBtn = document.getElementById('register-submit');
    const registerErr = document.getElementById('register-error');
    const verifyInfo = document.getElementById('verify-info');
    const verifyEmail = document.getElementById('verify-email');
    const codeInput = document.getElementById('codigo-registro');
    const verifyBtn = document.getElementById('verify-submit');
    const verifyErr = document.getElementById('verify-error');
    const backBtn = document.getElementById('verify-back');
    let registrationFlowToken = '';

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        registerErr.style.display = 'none';
        submitBtn.disabled = true;
        submitBtn.textContent = 'Enviando...';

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
                registrationFlowToken = data.flow_token || '';
                form.hidden = true;
                verifyPanel.hidden = false;
                if (verifyInfo) {
                    verifyInfo.hidden = false;
                }
                if (verifyEmail) {
                    verifyEmail.textContent = data.email;
                }
                codeInput.focus();
            } else {
                registerErr.textContent = data.error || 'Error desconocido';
                registerErr.style.display = 'block';
                submitBtn.disabled = false;
                submitBtn.textContent = 'Registrar';
            }
        } catch {
            registerErr.textContent = 'Error de conexion. Intentalo de nuevo.';
            registerErr.style.display = 'block';
            submitBtn.disabled = false;
            submitBtn.textContent = 'Registrar';
        }
    });

    verifyBtn.addEventListener('click', async () => {
        verifyErr.style.display = 'none';
        verifyBtn.disabled = true;
        verifyBtn.textContent = 'Verificando...';

        try {
            const fd = new FormData();
            fd.append('type', 'registro');
            fd.append('codigo', codeInput.value.trim());
            fd.append('flow_token', registrationFlowToken);
            fd.append('csrf_token', csrfToken);
            const res = await fetch('assets/php/verificar_codigo.php', {
                method: 'POST',
                body: fd
            });
            const data = await res.json();

            if (data.success) {
                window.location.href = data.redirect;
            } else {
                verifyErr.textContent = data.error || 'Codigo incorrecto';
                verifyErr.style.display = 'block';
                if (data.expired) {
                    registrationFlowToken = '';
                    verifyPanel.hidden = true;
                    form.hidden = false;
                }
                verifyBtn.disabled = false;
                verifyBtn.textContent = 'Verificar';
            }
        } catch {
            verifyErr.textContent = 'Error de conexion. Intentalo de nuevo.';
            verifyErr.style.display = 'block';
            verifyBtn.disabled = false;
            verifyBtn.textContent = 'Verificar';
        }
    });

    codeInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            verifyBtn.click();
        }
    });

    backBtn.addEventListener('click', () => {
        verifyPanel.hidden = true;
        form.hidden = false;
        registrationFlowToken = '';
        submitBtn.disabled = false;
        submitBtn.textContent = 'Registrar';
    });
})();
