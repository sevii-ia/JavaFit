<?php
require_once 'assets/php/connection.php';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - JavaFit</title>

    <meta name="description" content="Recupera el acceso a tu cuenta de JavaFit restableciendo tu contraseña de forma segura mediante verificación por código.">
    <meta name="robots" content="noindex, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">

    <meta property="og:type" content="website">
    <meta property="og:title" content="Recuperar Contraseña - JavaFit">
    <meta property="og:description" content="Recupera el acceso a tu cuenta de JavaFit restableciendo tu contraseña de forma segura mediante verificación por código.">
    <meta property="og:image" content="assets/img/favicon.ico">
    <meta property="og:locale" content="es_ES">

    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="stylesheet" href="assets/css/forgotpassword.css">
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
    <script src="assets/js/forgotpassword.js"></script>
</body>

</html>