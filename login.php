<?php
require_once 'assets/php/connection.php';

// Revisar si hay un parámetro de error en la URL
$error = '';
$success = '';
$returnTo = isset($_GET['return']) && $_GET['return'] === 'rutina' ? 'rutina' : '';

if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'invalid_credentials':
        case 'incorrect_password':
        case 'user_not_found':
            $error = 'invalid_credentials';
            break;
        case 'user_deleted':
            $error = 'Error: Su cuenta ha sido eliminada.';
            break;
        default:
            $error = 'Error desconocido.';
    }
}

if (isset($_GET['success']) && $_GET['success'] === 'password_changed') {
    $success = 'Contraseña cambiada correctamente. Ya puedes iniciar sesión.';
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - JavaFit</title>

    <meta name="description" content="Inicia sesión en JavaFit para acceder a tu perfil, rutinas personalizadas y seguimiento de progreso fitness.">
    <meta name="robots" content="noindex, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa">

    <meta property="og:type" content="website">
    <meta property="og:title" content="Iniciar Sesión - JavaFit">
    <meta property="og:description" content="Inicia sesión en JavaFit para acceder a tu perfil, rutinas personalizadas y seguimiento de progreso fitness.">
    <meta property="og:image" content="assets/img/favicon.ico">
    <meta property="og:locale" content="es_ES">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/login.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <h1>Iniciar Sesión</h1>
        <article>
            <section>
                <form action="assets/php/login.php" method="POST">
                    <?php if ($returnTo): ?>
                        <input type="hidden" name="return" value="<?= htmlspecialchars($returnTo) ?>">
                    <?php endif; ?>
                    <label for="correo">Email</label>
                    <input type="email" id="correo" name="correo" required>
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required>
                    <button type="submit">Iniciar Sesión</button>
                </form>
                <?php if ($success): ?>
                    <p style="color: green;"><?php echo htmlspecialchars($success); ?></p>
                <?php elseif ($error === 'invalid_credentials'): ?>
                    <p style="color: red;">Error: Email o contraseña incorrectos.</p>
                    <p>¿Olvidaste tu contraseña? <a href="forgotpassword.php">Recupérala aquí</a></p>
                <?php elseif ($error): ?>
                    <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
                <?php endif; ?>
                <p>¿No tienes una cuenta? <a
                        href="registrar.php<?= $returnTo ? '?return=' . htmlspecialchars($returnTo) : '' ?>">Regístrate
                        aquí</a></p>
            </section>
        </article>
    </main>

    <?php include 'footer.php'; ?>

    <script src="assets/js/showpassword.js"></script>
</body>

</html>