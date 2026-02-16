<?php
// Incluimos la conexión a la base de datos
require_once 'assets/php/connection.php';

// Revisar si hay un parámetro de error en la URL
$error = '';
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
    <meta name="description" content="JavaFit te ayuda a crear rutinas de entrenamiento personalizadas, seguir tu progreso y mantener un estilo de vida saludable. Ideal para quienes buscan mejorar su condición física y bienestar diario.">
    <meta name="keywords" content="fitness, planificador de entrenamiento, salud, ejercicio, nutrición, dieta, gimnasio, entrenamiento personalizado, pérdida de peso, musculación, bienestar, actividad física, rutinas de ejercicio, motivación fitness, estilo de vida saludable">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">
    <title>Registrar</title>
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
                <form action="assets/php/registrar.php" method="POST" enctype="multipart/form-data">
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
                        <input type="checkbox" id="quiere_newsletter" name="quiere_newsletter" required> ¿Desea recibir el boletín?
                    </label>

                    <label for="foto_path">Foto de Perfil (opcional)</label>
                    <input type="file" id="foto_path" name="foto_path" accept="image/*">

                    <input type="hidden" name="bloqueado" value="false">

                    <button type="submit">Registrar</button>
                </form>
                <?php if ($error): ?>
                    <p style="color: red;"> <?php echo htmlspecialchars($error); ?> </p>
                <?php endif; ?>
                <p>¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a></p>
            </section>
        </article>
    </main>

    <?php include 'footer.php'; ?>

    <script src="assets/js/registercheck.js"></script>
    <script src="assets/js/passwordcheck.js"></script>
    <script src="assets/js/showpassword.js"></script>
</body>
</html>