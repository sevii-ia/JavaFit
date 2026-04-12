<?php
require_once 'assets/php/connection.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="Sobre nosotros - JavaFit">
    <meta name="description"
        content="JavaFit te ayuda a crear rutinas de entrenamiento personalizadas, seguir tu progreso y mantener un estilo de vida saludable. Ideal para quienes buscan mejorar su condición física y bienestar diario.">
    <meta name="keywords"
        content="fitness, planificador de entrenamiento, salud, ejercicio, nutrición, dieta, gimnasio, entrenamiento personalizado, pérdida de peso, musculación, bienestar, actividad física, rutinas de ejercicio, motivación fitness, estilo de vida saludable">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">
    <title>Sobre nosotros</title>
    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/sobrenosotros.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <article>
            <aside>
                <figure>
                    <img src="assets/img/foto_empresa.avif" alt="Foto de la empresa JavaFit">
                </figure>
            </aside>
            <section>
                <h2>Acerca de JavaFit</h2>
                <p>Conócenos</p>
                <p>En JavaFit somos cuatro jóvenes apasionados por el fitness y el bienestar físico. A través de nuestra
                    experiencia y dedicación, te ayudamos a alcanzar tu mejor versión con rutinas personalizadas
                    adaptadas a tus metas y estilo de vida.Creemos que con constancia, disciplina y el plan adecuado,
                    cualquier objetivo físico es posible.Tu cambio empieza hoy.</p>
            </section>
        </article>
        <article>
            <section>
                <h2>Sobre Hector Giner</h2>
                <p>Entrenador de fitness certificado y fundador</p>
                <p>Conoce a nuestro entrenador principal, un verdadero arquitecto de la transformación física y mental.
                    Con años de experiencia y certificaciones de prestigio, no solo te guiará a través de rutinas, sino
                    que diseñará un camino personalizado basado en ciencia y resultados. Su enfoque integral garantiza
                    que cada sesión te acerque a tus metas, abordando desde la técnica correcta hasta la nutrición y el
                    mindset de campeón que necesitas para triunfar.</p>
                <p>La Promesa de la Transformación Más que un instructor, es tu socio en el viaje hacia tu mejor
                    versión. Entiende que la consistencia es clave, por eso su motivación va más allá del gimnasio. Te
                    proporcionará las herramientas, la confianza y la responsabilidad necesaria para romper barreras.
                    Prepárate para no solo cambiar tu cuerpo, sino para despertar una fuerza interior que no sabías que
                    tenías. Con su guía, tu potencial se convertirá en realidad.</p>
            </section>
            <aside>
                <figure>
                    <img src="assets/img/hector.avif" alt="Foto de Hector Giner">
                </figure>
            </aside>
        </article>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>