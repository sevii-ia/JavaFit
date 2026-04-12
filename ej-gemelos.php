<?php
require_once 'assets/php/connection.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="Ejercicios para Gemelos - JavaFit">
    <meta name="description"
        content="JavaFit te ayuda a crear rutinas de entrenamiento personalizadas, seguir tu progreso y mantener un estilo de vida saludable. Ideal para quienes buscan mejorar su condición física y bienestar diario.">
    <meta name="keywords"
        content="fitness, planificador de entrenamiento, salud, ejercicio, nutrición, dieta, gimnasio, entrenamiento personalizado, pérdida de peso, musculación, bienestar, actividad física, rutinas de ejercicio, motivación fitness, estilo de vida saludable">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">
    <title>Ejercicios para Gemelos</title>
    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/exercise-item.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <h1>Ejercicios para Gemelos</h1>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/gemelos/elevacion-de-gemelos-de-pie.webp"
                        alt="Elevación de Gemelos de Pie">
                </figure>
                <h2>Elevación de Gemelos de Pie</h2>
                <p>Fortalece los gemelos utilizando el peso corporal o una máquina de elevación de pie.</p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/gemelos/elevacion-de-gemelos-sentado.webp"
                        alt="Elevación de Gemelos Sentado">
                </figure>
                <h2>Elevación de Gemelos Sentado</h2>
                <p>Un ejercicio aislado para trabajar los músculos de los gemelos desde una posición sentada.</p>
            </section>
        </article>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>