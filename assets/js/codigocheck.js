/* Author: Vsevolod Zyabkin */

document.addEventListener('DOMContentLoaded', () => {
    const emailInput = document.querySelector('[name="correo"]');
    const codeInput = document.querySelector('[name="codigo"]');

    if (!emailInput || !codeInput) {
        return;
    }

    let debounceTimer = null;

    codeInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);

        const correo = emailInput.value.trim();
        const codigo = codeInput.value.trim();

        if (!correo || codigo.length < 6) {
            codeInput.setCustomValidity(codigo.length > 0 ? 'El codigo debe tener 6 digitos.' : '');
            return;
        }

        debounceTimer = setTimeout(() => {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
            fetch('assets/php/verificar_codigo.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ type: 'password_reset', correo, codigo, csrf_token: csrfToken })
            })
                .then((res) => res.json())
                .then((data) => {
                    codeInput.setCustomValidity(data.success ? '' : (data.error || 'Codigo incorrecto.'));
                    codeInput.reportValidity();
                })
                .catch(() => {
                    codeInput.setCustomValidity('Error al validar el codigo.');
                    codeInput.reportValidity();
                });
        }, 400);
    });
});
