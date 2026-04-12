<?php
require_once 'assets/php/connection.php';

// Redirigir si el usuario no está bloqueado
if (empty($_SESSION['bloqueado']) || $_SESSION['bloqueado'] == 0) {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="Bloqueado - JavaFit">
    <meta name="description"
        content="JavaFit te ayuda a crear rutinas de entrenamiento personalizadas, seguir tu progreso y mantener un estilo de vida saludable. Ideal para quienes buscan mejorar su condición física y bienestar diario.">
    <meta name="keywords"
        content="fitness, planificador de entrenamiento, salud, ejercicio, nutrición, dieta, gimnasio, entrenamiento personalizado, pérdida de peso, musculación, bienestar, actividad física, rutinas de ejercicio, motivación fitness, estilo de vida saludable">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">
    <title>Bloqueado</title>
    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/bloqueado.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="blocked-card">
            <div class="blocked-icon">🔒</div>
            <h1>Cuenta bloqueada</h1>
            <p>Tu cuenta ha sido suspendida. Si crees que es un error, contacta con el administrador.</p>
            <a href="assets/php/logout.php">Cerrar sesión</a>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>