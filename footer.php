<?php
if (!defined('JAVAFIT_FOOTER_LIGHT')) {
    require_once 'assets/php/connection.php';
}
?>

<link rel="stylesheet" href="assets/css/footer.css">
<link rel="stylesheet" href="assets/css/chatbot.css">
<link rel="stylesheet" href="assets/css/cookie-banner.css">

<footer>
  <article>
    <section>
      <h2><?= t('footer.contact.title') ?></h2>
      <p><?= t('footer.contact.intro') ?></p>
      <form action="assets/php/contactanos.php" method="post" class="contactForm">
        <label for="first-name"><?= t('footer.contact.name') ?></label>
        <input type="text" id="first-name" name="first-name" placeholder="<?= t('footer.contact.name') ?>" required>
        <label for="last-name"><?= t('footer.contact.lastname') ?></label>
        <input type="text" id="last-name" name="last-name" placeholder="<?= t('footer.contact.lastname') ?>" required>
        <label for="email"><?= t('footer.contact.email') ?></label>
        <input type="email" id="email" name="email" placeholder="<?= t('footer.contact.email') ?>" required>
        <label for="message"><?= t('footer.contact.message') ?></label>
        <textarea name="message" id="message" placeholder="<?= t('footer.contact.message') ?>" required></textarea>
        <button type="submit"><?= t('footer.contact.send') ?></button>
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
        <li><a href="./"><?= t('footer.nav.home') ?></a></li>
        <li><a href="sobrenosotros"><?= t('footer.nav.about') ?></a></li>
        <li><a href="planes"><?= t('footer.nav.plans') ?></a></li>
        <li><a href="ejercicios"><?= t('footer.nav.exercises') ?></a></li>
        <li><a href="rutina"><?= t('footer.nav.routine') ?></a></li>
        <li><a href="politicaprivacidad"><?= t('footer.nav.privacy') ?></a></li>
        <li><a href="politicacookies"><?= t('footer.nav.cookies') ?></a></li>
        <li><a href="terminoscondiciones"><?= t('footer.nav.terms') ?></a></li>
        <li><a href="condicionescontratacion"><?= t('footer.nav.contracting') ?></a></li>
        <li><a href="avisolegal"><?= t('footer.nav.legal') ?></a></li>
      </ul>
    </section>
  </article>
  <article>
    <section>
      <p><?= t('footer.rights', ['year' => date('Y')]) ?></p>
    </section>
  </article>
</footer>

<aside class="chat-widget">

  <button class="chat-toggle" aria-label="<?= t('chat.open') ?>">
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

  <section class="chat-box" role="dialog" aria-label="<?= t('chat.dialog') ?>">

    <div class="chat-head">
      <figure class="chat-avatar">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
          stroke-linejoin="round">
          <path d="M12 2a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 12c-6 0-9 2.5-9 4v1h18v-1c0-1.5-3-4-9-4z" />
        </svg>
      </figure>
      <section class="chat-info">
        <p class="chat-name">FitBot</p>
        <p class="chat-status"><?= t('chat.online') ?></p>
      </section>
      <button class="chat-clear" title="<?= t('chat.clear') ?>" aria-label="<?= t('chat.clear') ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
          stroke-linejoin="round">
          <polyline points="3 6 5 6 21 6" />
          <path d="M19 6l-1 14H6L5 6" />
          <path d="M10 11v6M14 11v6" />
          <path d="M9 6V4h6v2" />
        </svg>
      </button>
    </div>

    <section class="chat-messages">
      <figure class="chat-empty">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
          stroke-linejoin="round">
          <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
        </svg>
        <p><?= t_raw('chat.greeting') ?></p>
      </figure>
    </section>

    <form autocomplete="off">
      <input type="text" class="chat-input" placeholder="<?= t('chat.placeholder') ?>" maxlength="500"
        aria-label="<?= t('chat.placeholder') ?>">
      <button type="submit" class="chat-send" aria-label="<?= t('chat.send') ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
          stroke-linejoin="round">
          <line x1="22" y1="2" x2="11" y2="13" />
          <polygon points="22 2 15 22 11 13 2 9 22 2" />
        </svg>
      </button>
    </form>

  </section>
</aside>

<script src="assets/js/chatbot.js"></script>

<section id="cookie-banner" aria-label="Cookie consent">
  <p>
    <?= t('cookie.text') ?>
    <a href="politicaprivacidad"><?= t('cookie.policy') ?></a>.
  </p>
  <menu class="cookie-actions">
    <button class="cookie-decline"><?= t('cookie.decline') ?></button>
    <button class="cookie-accept"><?= t('cookie.accept') ?></button>
  </menu>
</section>
<script src="assets/js/cookie-banner.js"></script>
