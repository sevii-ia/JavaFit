<?php
// Incluimos la conexión
require_once 'assets/php/connection.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="Planes - JavaFit">
    <meta name="description" content="JavaFit te ayuda a crear rutinas de entrenamiento personalizadas, seguir tu progreso y mantener un estilo de vida saludable. Ideal para quienes buscan mejorar su condición física y bienestar diario.">
    <meta name="keywords" content="fitness, planificador de entrenamiento, salud, ejercicio, nutrición, dieta, gimnasio, entrenamiento personalizado, pérdida de peso, musculación, bienestar, actividad física, rutinas de ejercicio, motivación fitness, estilo de vida saludable">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">
    <title>Planes</title>
    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/planes.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <article>
            <h1>Choose your pricing plan</h1>
        </article>
        <article>
            <section>
                <p>Silver Membership</p>
                <p>$25</p>
                <p>Every month</p>
                <p>Short-term trial for beginners</p>
                <p>Valid for 2 months</p>
                <button>Select</button>
            </section>
            <section>
                <p>Silver Membership</p>
                <p>Fitness assessment</p>
                <p>Locker room with showers</p>
            </section>
        </article>
        <article>
            <section>
                <p>Gold Membership</p>
                <p>$30</p>
                <p>Every month</p>
                <p>Ideal for advanced trainees</p>
                <p>Valid for 12 months</p>
                <button>Select</button>
            </section>
            <section>
                <p>Unlimited Classes</p>
                <p>Fitness assessment</p>
                <p>Locker room with showers</p>
                <p>Free parking</p>
            </section>
        </article>
        <article>
            <section>
                <p>Platinum Membership</p>
                <p>$40</p>
                <p>Every month</p>
                <p>Perfect for committed trainers</p>
                <p>Valid for 24 months</p>
                <button>Select</button>
            </section>
            <section>
                <p>Unlimited Classes</p>
                <p>Fitness assessment</p>
                <p>Locker room with showers</p>
                <p>Free parking</p>
                <p>Guest Privileges</p>
            </section>
        </article>
    </main>
    
    <?php include 'footer.php'; ?>
</body>
</html>