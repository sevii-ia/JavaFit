<?php
require_once 'assets/php/connection.php';
http_response_code(404);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error 404 - Página no encontrada | JavaFit</title>

    <meta name="description" content="La página que buscas no existe o ha sido movida. Vuelve a JavaFit para seguir entrenando y explorando nuestros recursos fitness.">
    <meta name="robots" content="noindex, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">

    <meta property="og:type" content="website">
    <meta property="og:title" content="Error 404 - Página no encontrada | JavaFit">
    <meta property="og:description" content="La página que buscas no existe o ha sido movida. Vuelve a JavaFit para seguir entrenando y explorando nuestros recursos fitness.">
    <meta property="og:image" content="assets/img/favicon.ico">
    <meta property="og:locale" content="es_ES">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/404.css">
</head>
<body>
    <main class="error-page">
        <section class="error-card">
            <h1>404</h1>
            <h2>Página no encontrada</h2>
            <p>La página que intentas visitar no existe o ha sido movida.</p>

            <div class="error-actions">
                <a href="index.php">Volver al inicio</a>
                <a href="rutina.php">Ir a Rutinas</a>
            </div>
        </section>
    </main>
</body>
</html>