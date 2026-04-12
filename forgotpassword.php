<?php
require_once 'assets/php/connection.php';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - JavaFit</title>
    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/login.css">
    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
    <style>
        .send-code-btn {
            margin-top: 0 !important;
            background-color: #f1f5f9 !important;
            font-size: 0.85rem !important;
            padding: 8px 12px !important;
        }

        .response {
            font-size: 0.88rem;
            margin-top: 12px;
            min-height: 1.2em;
            color: #475569;
            text-align: center;
        }

        .response.success {
            color: #16a34a;
        }

        .response.error {
            color: #dc2626;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-size: 0.9rem;
            color: #64748b;
        }

        .back-link a {
            color: #6366f1;
            font-weight: 600;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <h1>Recuperar Contraseña</h1>
        <article>
            <section>
                <form id="changePasswordForm">
                    <label for="correo">Email</label>
                    <input type="email" id="correo" name="correo" required autocomplete="email">

                    <button type="button" id="sendCodeBtn" class="send-code-btn">Enviar código</button>

                    <label for="codigo">Código de verificación</label>
                    <input type="number" id="codigo" name="codigo" placeholder="6 dígitos" required>

                    <label for="password">Nueva contraseña</label>
                    <input type="password" id="password" name="password" required>

                    <label for="confirm-password">Confirmar contraseña</label>
                    <input type="password" id="confirm-password" name="confirm-password" required>

                    <button type="submit">Cambiar Contraseña</button>
                </form>

                <p class="response"></p>
                <p class="back-link">¿Ya recordaste tu contraseña? <a href="login.php">Iniciar sesión</a></p>
            </section>
        </article>
    </main>

    <?php include 'footer.php'; ?>

    <script src="assets/js/codigocheck.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
            const emailInput = document.getElementById('correo');
            const passInput = document.getElementById('password');
            const confirmInput = document.getElementById('confirm-password');
            const sendBtn = document.getElementById('sendCodeBtn');
            const form = document.getElementById('changePasswordForm');
            const responseEl = document.querySelector('.response');

            //Enviar código de verificación al correo ingresado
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
    </script>
</body>

</html>