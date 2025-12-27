document.addEventListener('DOMContentLoaded', () => {
    const emailInput = document.getElementById('correo');
    const codeInput = document.getElementById('codigo');
    const responseP = document.querySelector('.response');
    const form = document.querySelector('form');
    let isCodeValid = false;

    // Validar código en tiempo real
    codeInput.addEventListener('input', () => {
        const correo = emailInput.value.trim();
        const codigo = parseInt(codeInput.value.trim(), 10);

        // Validar que el correo y el código sean válidos
        if (!correo || isNaN(codigo)) {
            codeInput.setCustomValidity('Por favor, ingrese un correo y código válidos.');
        } else {
            // Validar el código con el servidor
            fetch('assets/php/codigocheck.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({ correo, codigo })
            })
            // Validar la respuesta del servidor
            .then(res => res.text())
            .then(res => {
                if (res === 'INVALID') {
                    codeInput.setCustomValidity('Código incorrecto.');
                } else {
                    codeInput.setCustomValidity('');
                }
            })
            .catch(() => {
                codeInput.setCustomValidity('Error al validar el código.');
            });
        }

        codeInput.reportValidity();
    });
});