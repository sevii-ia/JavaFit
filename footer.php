<?php
// Incluimos la conexión
require_once 'assets/php/connection.php';
?>

<link rel="stylesheet" href="assets/css/footer.css">


<footer>
    <article>
        <section>
            <h2>Contactanos</h2>
            <p>Escribe tu mensaje aqui...</p>
            <form action="assets/php/contactanos.php" method="post" class="contactForm">
                <label for="first-name">Nombre</label>
                <input type="text" id="first-name" name="first-name" required>
                <label for="last-name">Apellidos</label>
                <input type="text" id="last-name" name="last-name" required>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
                <label for="message">Escribe tu mensaje aqui...</label>
                <textarea name="message" id="message" required></textarea>
                <button type="submit">Enviar</button>
            </form>
            <p class="response"></p>
        </section>
        <script src="assets/js/contactanos.js"></script>
    </article>
    <article>
        <section>
            <p>C. Enriqueta Ortega, 17, 03005 Alicante</p>
            <p><a href="mailto:contacto.javafit@gmail.com">contacto.javafit@gmail.com</a></p>
            <p><a href="tel:+34623122866">Telf: 623-122-866</a></p>
        </section>
    </article>
    <article>
        <section>
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="sobrenosotros.php">Sobre nosotros</a></li>
                <li><a href="planes.php">Planes</a></li>
                <li><a href="ejercicios.php">Ejercicios</a></li>
                <li><a href="rutina.php">Rutina</a></li>
                <li><a href="politicaprivacidad.php">Política de privacidad</a></li>
                <li><a href="avisolegal.php">Aviso Legal</a></li>
            </ul>
        </section>
    </article>
    <article>
        <section>
            <p>© <?= date('Y') ?> JavaFit. All rights reserved.</p>
        </section>
    </article>
</footer>