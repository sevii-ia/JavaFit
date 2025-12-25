<?php
// Incluimos la conexión
require_once 'assets/php/connection.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="Rutina - JavaFit">
    <meta name="description"
        content="JavaFit te ayuda a crear rutinas de entrenamiento personalizadas, seguir tu progreso y mantener un estilo de vida saludable. Ideal para quienes buscan mejorar su condición física y bienestar diario.">
    <meta name="keywords"
        content="fitness, planificador de entrenamiento, salud, ejercicio, nutrición, dieta, gimnasio, entrenamiento personalizado, pérdida de peso, musculación, bienestar, actividad física, rutinas de ejercicio, motivación fitness, estilo de vida saludable">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">
    <title>Rutina</title>
    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/rutina.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <main>
        <article class="routine-age-section">
            <h1>Selecciona tu edad</h1>

            <article class="routine-item routine-age-18-29">
                <a href="#">
                    <h3>Edad: 18-29</h3>
                    <figure>
                        <img src="assets/img/rutina/edad/18-29.webp" alt="Rutina para edades entre 18 y 29 años">
                    </figure>
                </a>
            </article>

            <article class="routine-item routine-age-30-39">
                <a href="#">
                    <h3>Edad: 30-39</h3>
                    <figure>
                        <img src="assets/img/rutina/edad/30-39.webp" alt="Rutina para edades entre 30 y 39 años">
                    </figure>
                </a>
            </article>

            <article class="routine-item routine-age-40-49">
                <a href="#">
                    <h3>Edad: 40-49</h3>
                    <figure>
                        <img src="assets/img/rutina/edad/40-49.webp" alt="Rutina para edades entre 40 y 49 años">
                    </figure>
                </a>
            </article>

            <article class="routine-item routine-age-50-plus">
                <a href="#">
                    <h3>Edad: 50+</h3>
                    <figure>
                        <img src="assets/img/rutina/edad/50-plus.webp" alt="Rutina para mayores de 50 años">
                    </figure>
                </a>
            </article>
        </article>

        <article class="routine-gender-section">
            <h1>Selecciona tu género</h1>

            <article class="routine-item routine-gender-male">
                <a href="#">
                    <h3>Masculino</h3>
                    <figure>
                        <img src="assets/img/rutina/genero/masculino.webp" alt="Rutina para género masculino">
                    </figure>
                </a>
            </article>

            <article class="routine-item routine-gender-female">
                <a href="#">
                    <h3>Femenino</h3>
                    <figure>
                        <img src="assets/img/rutina/genero/femenino.webp" alt="Rutina para género femenino">
                    </figure>
                </a>
            </article>
        </article>

        <article class="routine-body-type-section">
            <h1>Selecciona tu tipo de cuerpo</h1>

            <article class="routine-item routine-body-slim">
                <a href="#">
                    <h3>Delgado</h3>
                    <figure>
                        <img src="assets/img/rutina/cuerpo/delgado.webp" alt="Rutina para cuerpo delgado">
                    </figure>
                </a>
            </article>

            <article class="routine-item routine-body-average">
                <a href="#">
                    <h3>Promedio</h3>
                    <figure>
                        <img src="assets/img/rutina/cuerpo/promedio.webp" alt="Rutina para cuerpo promedio">
                    </figure>
                </a>
            </article>

            <article class="routine-item routine-body-large">
                <a href="#">
                    <h3>Grande</h3>
                    <figure>
                        <img src="assets/img/rutina/cuerpo/grande.webp" alt="Rutina para cuerpo grande">
                    </figure>
                </a>
            </article>

            <article class="routine-item routine-body-heavy">
                <a href="#">
                    <h3>Pesado</h3>
                    <figure>
                        <img src="assets/img/rutina/cuerpo/pesado.webp" alt="Rutina para cuerpo pesado">
                    </figure>
                </a>
            </article>
        </article>

        <article class="routine-goal-section">
            <h1>Elige tu meta</h1>

            <article class="routine-item routine-goal-weight-loss">
                <a href="#">
                    <h3>Perder peso</h3>
                    <figure>
                        <img src="assets/img/rutina/meta/perder-peso.webp" alt="Rutina para perder peso">
                    </figure>
                </a>
            </article>

            <article class="routine-item routine-goal-muscle-gain">
                <a href="#">
                    <h3>Ganar músculo</h3>
                    <figure>
                        <img src="assets/img/rutina/meta/ganar-musculo.webp" alt="Rutina para ganar músculo">
                    </figure>
                </a>
            </article>

            <article class="routine-item routine-goal-body-definition">
                <a href="#">
                    <h3>Definir tu cuerpo</h3>
                    <figure>
                        <img src="assets/img/rutina/meta/definir-cuerpo.webp" alt="Rutina para definir el cuerpo">
                    </figure>
                </a>
            </article>
        </article>
    </main>

    <?php include 'footer.php'; ?>

    <script src="assets/js/rutina.js"></script>
</body>
</html>