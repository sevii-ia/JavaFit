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
    <title>Cuenta Bloqueada - JavaFit</title>

    <meta name="description" content="Tu cuenta de JavaFit ha sido suspendida temporalmente. Contacta con el administrador si consideras que se trata de un error.">
    <meta name="robots" content="noindex, nofollow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">

    <meta property="og:type" content="website">
    <meta property="og:title" content="Cuenta Bloqueada - JavaFit">
    <meta property="og:description" content="Tu cuenta de JavaFit ha sido suspendida temporalmente. Contacta con el administrador si consideras que se trata de un error.">
    <meta property="og:image" content="assets/img/favicon.ico">
    <meta property="og:locale" content="es_ES">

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