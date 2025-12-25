<?php
// Incluimos la conexión
require_once 'assets/php/connection.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="Ejercicios - JavaFit">
    <meta name="description" content="JavaFit te ayuda a crear rutinas de entrenamiento personalizadas, seguir tu progreso y mantener un estilo de vida saludable. Ideal para quienes buscan mejorar su condición física y bienestar diario.">
    <meta name="keywords" content="fitness, planificador de entrenamiento, salud, ejercicio, nutrición, dieta, gimnasio, entrenamiento personalizado, pérdida de peso, musculación, bienestar, actividad física, rutinas de ejercicio, motivación fitness, estilo de vida saludable">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">
    <title>Ejercicios</title>
    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/ejercicios.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <main>
        <h1>¿Qué quieres entrenar hoy?</h1>
        <article>
            <a href="ej-abdomen.html">
                <h3>Abdomen</h3>
                <figure>
                    <img src="assets/img/exercise-item/abdomen/abdomen.webp" alt="Abdomen">
                </figure>
            </a>
        </article>
        <article>
            <a href="ej-antebrazo.html">
                <h3>Antebrazo</h3>
                <figure>
                    <img src="assets/img/exercise-item/antebrazo/antebrazo.webp" alt="Antebrazo">
                </figure>
            </a>
        </article>
        <article>
            <a href="ej-biceps.html">
                <h3>Bíceps</h3>
                <figure>
                    <img src="assets/img/exercise-item/biceps/biceps.webp" alt="Bíceps">
                </figure>
            </a>
        </article>
        <article>
            <a href="ej-cuadriceps.html">
                <h3>Cuádriceps</h3>
                <figure>
                    <img src="assets/img/exercise-item/cuadriceps/cuadriceps.webp" alt="Cuádriceps">
                </figure>
            </a>
        </article>
        <article>
            <a href="ej-gemelos.html">
                <h3>Gemelos</h3>
                <figure>
                    <img src="assets/img/exercise-item/gemelos/gemelos.webp" alt="Gemelos">
                </figure>
            </a>
        </article>
        <article>
            <a href="ej-hombros.html">
                <h3>Hombros</h3>
                <figure>
                    <img src="assets/img/exercise-item/hombros/hombros.webp" alt="Hombros">
                </figure>
            </a>
        </article>
        <article>
            <a href="ej-oblicuos.html">
                <h3>Oblicuos</h3>
                <figure>
                    <img src="assets/img/exercise-item/oblicuos/oblicuos.webp" alt="Oblicuos">
                </figure>
            </a>
        </article>
        <article>
            <a href="ej-triceps.html">
                <h3>Tríceps</h3>
                <figure>
                    <img src="assets/img/exercise-item/triceps/triceps.webp" alt="Tríceps">
                </figure>
            </a>
        </article>
    </main>
    <?php include 'footer.php'; ?>
</body>
</html>