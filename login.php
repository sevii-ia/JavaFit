<?php
// Iniciar la sesión y verificar si el usuario ya está autenticado
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: perfil.php');
    exit();
}

// Revisar si hay un parámetro de error en la URL
$error = '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'user_not_found':
            $error = 'Error: Usuario no encontrado.';
            break;
        case 'incorrect_password':
            $error = 'Error: Contraseña incorrecta.';
            break;
        case 'user_deleted':
            $error = 'Error: Su cuenta ha sido eliminada.';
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
    <meta name="title" content="Iniciar Sesión - JavaFit">
    <meta name="description" content="JavaFit te ayuda a crear rutinas de entrenamiento personalizadas, seguir tu progreso y mantener un estilo de vida saludable. Ideal para quienes buscan mejorar su condición física y bienestar diario.">
    <meta name="keywords" content="fitness, planificador de entrenamiento, salud, ejercicio, nutrición, dieta, gimnasio, entrenamiento personalizado, pérdida de peso, musculación, bienestar, actividad física, rutinas de ejercicio, motivación fitness, estilo de vida saludable">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">
    <title>Iniciar Sesión</title>
    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
    <header></header>
    <main>
        <h1>Iniciar Sesión</h1>
        <article>
            <section>
                <form action="assets/php/login.php" method="POST">
                    <label for="correo">Email</label>
                    <input type="email" id="correo" name="correo" required>
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required>
                    <button type="submit">Iniciar Sesión</button>
                </form>
                <?php if ($error): ?>
                    <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
                <?php endif; ?>
                <p>¿No tienes una cuenta? <a href="registrar.php">Regístrate aquí</a></p>
            </section>
        </article>
    </main>
    <footer></footer>

    <script src="assets/js/header.js"></script>
    <script src="assets/js/footer.js"></script>
</body>
</html>