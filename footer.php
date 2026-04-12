<?php
require_once 'assets/php/connection.php';
?>

<link rel="stylesheet" href="assets/css/footer.css">
<link rel="stylesheet" href="assets/css/chatbot.css">

<footer>
  <article>
    <section>
      <h2>Contactanos</h2>
      <p>Escribe tu mensaje aqui...</p>
      <form action="assets/php/contactanos.php" method="post" class="contactForm">
        <label for="first-name">Nombre</label>
        <input type="text" id="first-name" name="first-name" placeholder="Nombre" required>
        <label for="last-name">Apellidos</label>
        <input type="text" id="last-name" name="last-name" placeholder="Apellidos" required>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Email" required>
        <label for="message">Escribe tu mensaje aqui...</label>
        <textarea name="message" id="message" placeholder="Escribe tu mensaje aqui..." required></textarea>
        <button type="submit">Enviar</button>
      </form>
      <p class="response"></p>
    </section>
    <script src="assets/js/contactanos.js"></script>
  </article>
  <article>
    <section>
      <p><a
          href="https://www.google.com/maps/place/C.+Enriqueta+Ortega,+17,+03005+Alicante/@38.345123,-0.485234,17z/data=!3m1!4b1!4m5!3m4!1s0x0:0x0!8m2!3d38.345123!4d-0.485234"
          target="_blank">C. Enriqueta Ortega, 17, 03005 Alicante</a></p>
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

<div class="chat-widget">

  <button class="chat-toggle" aria-label="Abrir asistente FitBot">
    <svg class="icon-chat" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
      stroke-linejoin="round">
      <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
    </svg>
    <svg class="icon-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
      stroke-linecap="round">
      <path d="M18 6L6 18M6 6l12 12" />
    </svg>
    <span class="chat-badge"></span>
  </button>

  <div class="chat-box" role="dialog" aria-label="Chat con FitBot">

    <header>
      <div class="chat-avatar">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
          stroke-linejoin="round">
          <path d="M12 2a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 12c-6 0-9 2.5-9 4v1h18v-1c0-1.5-3-4-9-4z" />
        </svg>
      </div>
      <div class="chat-info">
        <div class="chat-name">FitBot</div>
        <div class="chat-status">En línea</div>
      </div>
      <button class="chat-clear" title="Borrar historial" aria-label="Borrar historial">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
          stroke-linejoin="round">
          <polyline points="3 6 5 6 21 6" />
          <path d="M19 6l-1 14H6L5 6" />
          <path d="M10 11v6M14 11v6" />
          <path d="M9 6V4h6v2" />
        </svg>
      </button>
    </header>

    <div class="chat-messages">
      <div class="chat-empty">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
          stroke-linejoin="round">
          <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
        </svg>
        <p>¡Hola! Soy FitBot.<br>Pregúntame sobre ejercicios, rutinas o tu plan.</p>
      </div>
    </div>

    <form autocomplete="off">
      <input type="text" class="chat-input" placeholder="Escribe tu mensaje…" maxlength="500"
        aria-label="Mensaje para FitBot">
      <button type="submit" class="chat-send" aria-label="Enviar">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
          stroke-linejoin="round">
          <line x1="22" y1="2" x2="11" y2="13" />
          <polygon points="22 2 15 22 11 13 2 9 22 2" />
        </svg>
      </button>
    </form>

  </div>
</div>

<script src="assets/js/chatbot.js"></script>