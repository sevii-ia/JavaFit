<?php
require_once 'assets/php/connection.php';

// Revisar si hay un parámetro de error en la URL
$error = '';
$returnTo = isset($_GET['return']) && $_GET['return'] === 'rutina' ? 'rutina' : '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'user_exists':
            $error = 'Error: Ya existe un usuario con este correo electrónico.';
            break;
        case 'password_mismatch':
            $error = 'Error: Las contraseñas no coinciden.';
            break;
        default:
            $error = 'Error desconocido.';
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="Registrar - JavaFit">
    <meta name="description"
        content="JavaFit te ayuda a crear rutinas de entrenamiento personalizadas, seguir tu progreso y mantener un estilo de vida saludable. Ideal para quienes buscan mejorar su condición física y bienestar diario.">
    <meta name="keywords"
        content="fitness, planificador de entrenamiento, salud, ejercicio, nutrición, dieta, gimnasio, entrenamiento personalizado, pérdida de peso, musculación, bienestar, actividad física, rutinas de ejercicio, motivación fitness, estilo de vida saludable">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">
    <title>Registrar</title>
    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/registrar.css">
    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <h1>Registrar</h1>
        <article>
            <section>
                <form id="register-form" enctype="multipart/form-data">
                    <?php if ($returnTo): ?>
                        <input type="hidden" name="return" value="<?= htmlspecialchars($returnTo) ?>">
                    <?php endif; ?>

                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" required>

                    <label for="apellido">Apellidos</label>
                    <input type="text" id="apellido" name="apellido" required>

                    <label for="correo">Email</label>
                    <input type="email" id="correo" name="correo" required>

                    <label for="telefono">Teléfono</label>
                    <input type="number" id="telefono" name="telefono" required>

                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required>

                    <label for="confirm-password">Confirmar Contraseña</label>
                    <input type="password" id="confirm-password" name="confirm-password" required>

                    <label for="genero">Género</label>
                    <select id="genero" name="genero" required>
                        <option value="Masculino">Masculino</option>
                        <option value="Femenino">Femenino</option>
                        <option value="Otro">Otro</option>
                    </select>

                    <label for="fecha-nacimiento">Fecha de Nacimiento</label>
                    <input type="date" id="fecha-nacimiento" name="fecha-nacimiento" required>

                    <label for="altura">Altura (cm)</label>
                    <input type="number" id="altura" name="altura" step="0.1" required>

                    <label for="peso">Peso (kg)</label>
                    <input type="number" id="peso" name="peso" step="0.1" required>

                    <label for="quiere_newsletter">
                        <input type="checkbox" id="quiere_newsletter" name="quiere_newsletter"> ¿Desea recibir el
                        boletín?
                    </label>

                    <label for="foto_path">Foto de Perfil (opcional)</label>
                    <input type="file" id="foto_path" name="foto_path" accept="image/*">

                    <p id="register-error" style="color:red;display:none;margin:8px 0 0;"></p>

                    <button type="submit" id="register-submit">Registrar</button>
                </form>

                <div id="verify-panel" hidden>
                    <p id="verify-info" style="margin:0 0 16px;"></p>
                    <label for="codigo-registro">Código de verificación</label>
                    <input type="text" id="codigo-registro" maxlength="6" inputmode="numeric" pattern="[0-9]{6}"
                        placeholder="123456" autocomplete="one-time-code">
                    <p id="verify-error" style="color:red;display:none;margin:8px 0 0;"></p>
                    <button type="button" id="verify-submit">Verificar</button>
                    <button type="button" id="verify-back" style="margin-top:8px;background:transparent;border:1px solid #334155;
                                   color:#94a3b8;cursor:pointer;">← Volver al formulario</button>
                </div>

                <?php if ($error): ?>
                    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>
                <p>¿Ya tienes una cuenta? <a
                        href="login.php<?= $returnTo ? '?return=' . htmlspecialchars($returnTo) : '' ?>">Inicia sesión
                        aquí</a></p>
            </section>
        </article>
    </main>

    <?php include 'footer.php'; ?>

    <script src="assets/js/registercheck.js"></script>
    <script src="assets/js/passwordcheck.js"></script>
    <script src="assets/js/showpassword.js"></script>
    <script>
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
    </script>
</body>

</html>