document.addEventListener('DOMContentLoaded', () => {
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm-password');
    const form = document.getElementById('changePasswordForm');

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

    if (form) {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            try {
                const response = await fetch('assets/php/changepassword.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.text();
                document.querySelector('.response').innerText = data;

                if (data.includes('exitosamente')) {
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