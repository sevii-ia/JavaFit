<?php
require_once 'assets/php/connection.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JavaFit - Asesorías Fitness y Rutinas Personalizadas</title>

    <meta name="description" content="JavaFit te ayuda a crear rutinas de entrenamiento personalizadas, seguir tu progreso y mejorar tu salud con asesorías fitness adaptadas a tus objetivos.">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa, Hector Giner">

    <meta property="og:type" content="website">
    <meta property="og:title" content="JavaFit - Asesorías Fitness y Rutinas Personalizadas">
    <meta property="og:description" content="JavaFit te ayuda a crear rutinas de entrenamiento personalizadas, seguir tu progreso y mejorar tu salud con asesorías fitness adaptadas a tus objetivos.">
    <meta property="og:image" content="assets/img/index/oficinas.avif">
    <meta property="og:locale" content="es_ES">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/index.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <article>
            <section>
                <h1>JavaFit - Asesorías fitness para todo el mundo</h1>
                <p>Ponte fuerte con un solo click JavaFit</p>
                <a href="registrar.php">Regístrate</a>
            </section>
        </article>
        <article>
            <aside>
                <figure>
                    <img src="assets/img/index/oficinas.avif" alt="Foto de las oficinas de JavaFit">
                </figure>
            </aside>
            <section>
                <h2>Sobre JavaFit</h2>
                <p>Entendemos que cada persona es única. Por eso, te ofrecemos programas a medida en entrenamiento y
                    nutrición, diseñados para alcanzar tus metas específicas, ya sea que busques perder peso, ganar
                    músculo o simplemente mejorar tu salud general. Con el apoyo de nuestros expertos, la motivación y
                    la planificación están aseguradas. Tu camino hacia una versión más fuerte y saludable de ti mismo
                    comienza aquí.</p>
                <a href="sobrenosotros.php">Conócenos más</a>
            </section>
        </article>
        <article>
            <p>Donde tu cuerpo evoluciona y tu mente se fortalece.</p>
        </article>
        <article>
            <aside>
                <figure>
                    <img src="assets/img/index/1.avif" alt="Foto de la comunidad JavaFit">
                </figure>
            </aside>
            <section>
                <h2>Comunidad</h2>
                <p>Aquí no eres un cliente, eres parte del equipo. Celebramos cada logro, empujamos en cada reto.
                    Encuentra tu motivación, encuentra tus aliados. ¡Únete a JavaFit y siente el poder de la comunidad!
                </p>
            </section>
        </article>
        <article>
            <section>
                <h2>Motivación</h2>
                <p>El esfuerzo de hoy es la fuerza de mañana. No busques excusas, busca el progreso. Cada repetición
                    cuenta, cada gota de sudor te acerca a tu meta. ¡Empieza ahora a construir la mejor versión de ti!
                </p>
            </section>
            <aside>
                <figure>
                    <img src="assets/img/index/2.avif" alt="Foto de motivación en JavaFit">
                </figure>
            </aside>
        </article>
        <article>
            <aside>
                <figure>
                    <img src="assets/img/index/3.avif" alt="Foto de resultados en JavaFit">
                </figure>
            </aside>
            <section>
                <h2>Resultados</h2>
                <p>No se trata de lo que sacrificaste, sino de lo que ganaste. Mira el espejo: la disciplina ha tallado
                    tu fuerza. Siente la energía: tu esfuerzo se convirtió en poder. Disfruta los resultados, ¡te los
                    has ganado!</p>
            </section>
        </article>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>