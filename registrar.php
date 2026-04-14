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
    <title>Registrar - JavaFit</title>

    <meta name="description" content="Crea tu cuenta en JavaFit y accede a rutinas personalizadas, seguimiento de progreso y herramientas para mejorar tu condición física.">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa">

    <meta property="og:type" content="website">
    <meta property="og:title" content="Registrar - JavaFit">
    <meta property="og:description" content="Crea tu cuenta en JavaFit y accede a rutinas personalizadas, seguimiento de progreso y herramientas para mejorar tu condición física.">
    <meta property="og:image" content="assets/img/favicon.ico">
    <meta property="og:locale" content="es_ES">

    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/registrar.css">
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
    <script src="assets/js/registrar.js"></script>
</body>

</html>