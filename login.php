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
    <meta name="title" content="Iniciar Sesión - JavaFit">
    <meta name="description"
        content="JavaFit te ayuda a crear rutinas de entrenamiento personalizadas, seguir tu progreso y mantener un estilo de vida saludable. Ideal para quienes buscan mejorar su condición física y bienestar diario.">
    <meta name="keywords"
        content="fitness, planificador de entrenamiento, salud, ejercicio, nutrición, dieta, gimnasio, entrenamiento personalizado, pérdida de peso, musculación, bienestar, actividad física, rutinas de ejercicio, motivación fitness, estilo de vida saludable">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">
    <title>Iniciar Sesión</title>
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