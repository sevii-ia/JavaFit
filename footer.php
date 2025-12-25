<footer>
    <article>
        <section>
            <h2>Contacanos</h2>
            <p>Registrate para novedades</p>
            <form action="assets/php/suscribirse.php" method="post">
                <label for="first-name">Nombre</label>
                <input type="text" id="first-name" name="first-name" required>
                <label for="last-name">Apellidos</label>
                <input type="text" id="last-name" name="last-name" required>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
                <label for="message">Escribe tu mensaje aqui...</label>
                <textarea name="message" id="message" required></textarea>
                <button type="submit">Suscribirse</button>
            </form>
        </section>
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
            <nav>
                <ul>
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="sobrenosotros.php">Sobre nosotros</a></li>
                    <li><a href="planes.php">Planes</a></li>
                    <li><a href="ejercicios.php">Ejercicios</a></li>
                    <li><a href="rutina.php">Rutina</a></li>
                </ul>
            </nav>
        </section>
    </article>
    <article>
        <section>
            <p>© <?= date('Y') ?> JavaFit. All rights reserved.</p>
        </section>
    </article>
</footer>