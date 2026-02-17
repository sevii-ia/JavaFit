document.addEventListener('DOMContentLoaded', () => {
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm-password');
    const form = document.querySelector('form');

    // Validar contraseña
    passwordInput.addEventListener('input', () => {
        if (passwordInput.value.length < 8) {
            passwordInput.setCustomValidity('La contraseña debe tener al menos 8 caracteres.');
        } else {
            passwordInput.setCustomValidity('');
        }
    });

    // Validar confirmación de contraseña
    confirmPasswordInput.addEventListener('input', () => {
        if (confirmPasswordInput.value !== passwordInput.value) {
            confirmPasswordInput.setCustomValidity('Las contraseñas no coinciden.');
        } else {
            confirmPasswordInput.setCustomValidity('');
        }
    });
});

// Manejar el envío del formulario
const form = document.getElementById('changePasswordForm');

if (form) {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('assets/php/changepassword.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            document.querySelector('.response').innerText = data;
        });
    });
}