<?php
if (!defined('JAVAFIT_FOOTER_LIGHT')) {
  require_once 'assets/php/connection.php';
}

$chatbotCssPath = __DIR__ . '/assets/css/chatbot.css';
$chatbotJsPath = __DIR__ . '/assets/js/chatbot.js';
$chatbotCssVersion = is_file($chatbotCssPath) ? (string) filemtime($chatbotCssPath) : '1';
$chatbotJsVersion = is_file($chatbotJsPath) ? (string) filemtime($chatbotJsPath) : '1';
$footerCssUrl = appUrl('assets/css/footer.css');
$chatbotCssUrl = appUrl('assets/css/chatbot.css');
$cookieBannerCssUrl = appUrl('assets/css/cookie-banner.css');
$contactScriptUrl = appUrl('assets/js/contactanos.js');
$chatbotScriptUrl = appUrl('assets/js/chatbot.js');
$cookieBannerScriptUrl = appUrl('assets/js/cookie-banner.js');
$chatbotEndpointUrl = appUrl('assets/php/chatbot.php');
?>

<link rel="stylesheet" href="<?= htmlspecialchars($footerCssUrl) ?>">
<link rel="stylesheet" href="<?= htmlspecialchars($chatbotCssUrl) ?>">
<link rel="stylesheet" href="<?= htmlspecialchars($cookieBannerCssUrl) ?>">

<footer>
  <article>
    <section>
      <h2><?= t('footer.contact.title') ?></h2>
      <p><?= t('footer.contact.intro') ?></p>
      <form action="<?= htmlspecialchars(appUrl('assets/php/contactanos.php')) ?>" method="post" class="contactForm">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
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
    <script src="<?= htmlspecialchars($contactScriptUrl) ?>"></script>
  </article>
  <article>
    <section>
      <p><?= t('footer.findus') ?></p>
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
        <li><a href="<?= htmlspecialchars(appUrl()) ?>"><?= t('footer.nav.home') ?></a></li>
        <li><a href="<?= htmlspecialchars(appUrl('sobrenosotros')) ?>"><?= t('footer.nav.about') ?></a></li>
        <li><a href="<?= htmlspecialchars(appUrl('planes')) ?>"><?= t('footer.nav.plans') ?></a></li>
        <li><a href="<?= htmlspecialchars(appUrl('ejercicios')) ?>"><?= t('footer.nav.exercises') ?></a></li>
        <li><a href="<?= htmlspecialchars(appUrl('rutina')) ?>"><?= t('footer.nav.routine') ?></a></li>
        <li><a href="<?= htmlspecialchars(appUrl('politicaprivacidad')) ?>"><?= t('footer.nav.privacy') ?></a></li>
        <li><a href="<?= htmlspecialchars(appUrl('politicacookies')) ?>"><?= t('footer.nav.cookies') ?></a></li>
        <li><a href="<?= htmlspecialchars(appUrl('terminoscondiciones')) ?>"><?= t('footer.nav.terms') ?></a></li>
        <li><a href="<?= htmlspecialchars(appUrl('condicionescontratacion')) ?>"><?= t('footer.nav.contracting') ?></a>
        </li>
        <li><a href="<?= htmlspecialchars(appUrl('avisolegal')) ?>"><?= t('footer.nav.legal') ?></a></li>
      </ul>
    </section>
  </article>
  <article class="footer-bottom">
    <section class="social-icons">
      <a href="https://www.instagram.com/" target="_blank">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-instagram"
          viewBox="0 0 16 16">
          <path
            d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334" />
        </svg>
      </a>

      <a href="https://x.com/" target="_blank">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-twitter-x"
          viewBox="0 0 16 16">
          <path
            d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865z" />
        </svg>
      </a>

      <a href="https://www.youtube.com/" target="_blank">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-youtube"
          viewBox="0 0 16 16">
          <path
            d="M8.051 1.999h.089c.822.003 4.987.033 6.11.335a2.01 2.01 0 0 1 1.415 1.42c.101.38.172.883.22 1.402l.01.104.022.26.008.104c.065.914.073 1.77.074 1.957v.075c-.001.194-.01 1.108-.082 2.06l-.008.105-.009.104c-.05.572-.124 1.14-.235 1.558a2.01 2.01 0 0 1-1.415 1.42c-1.16.312-5.569.334-6.18.335h-.142c-.309 0-1.587-.006-2.927-.052l-.17-.006-.087-.004-.171-.007-.171-.007c-1.11-.049-2.167-.128-2.654-.26a2.01 2.01 0 0 1-1.415-1.419c-.111-.417-.185-.986-.235-1.558L.09 9.82l-.008-.104A31 31 0 0 1 0 7.68v-.123c.002-.215.01-.958.064-1.778l.007-.103.003-.052.008-.104.022-.26.01-.104c.048-.519.119-1.023.22-1.402a2.01 2.01 0 0 1 1.415-1.42c.487-.13 1.544-.21 2.654-.26l.17-.007.172-.006.086-.003.171-.007A100 100 0 0 1 7.858 2zM6.4 5.209v4.818l4.157-2.408z" />
        </svg>
      </a>
    </section>
    <p><?= t('footer.rights', ['year' => date('Y')]) ?></p>
  </article>
</footer>

<aside class="chat-widget" data-chat-endpoint="<?= htmlspecialchars($chatbotEndpointUrl) ?>">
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
    <section class="chat-head">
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
    </section>

    <section class="chat-messages">
      <figure class="chat-empty">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
          stroke-linejoin="round">
          <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
        </svg>
        <p><?= t_raw('chat.greeting') ?></p>
      </figure>
    </section>
    <template id="chat-message-template">
      <section class="chat-msg">
        <p class="chat-bubble"></p>
        <span class="chat-time"></span>
      </section>
    </template>
    <template id="chat-typing-template">
      <section class="chat-msg bot typing">
        <p class="chat-bubble">
          <span class="chat-typing-dots" aria-hidden="true">
            <span></span><span></span><span></span>
          </span>
        </p>
      </section>
    </template>

    <form autocomplete="off">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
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


<script src="<?= htmlspecialchars($chatbotScriptUrl) ?>?v=<?= htmlspecialchars($chatbotJsVersion) ?>"></script>

<section id="cookie-banner" aria-label="Cookie consent">
  <p>
    <?= t('cookie.text') ?>
    <a href="<?= htmlspecialchars(appUrl('politicaprivacidad')) ?>"><?= t('cookie.policy') ?></a>.
  </p>
  <menu class="cookie-actions">
    <button class="cookie-decline"><?= t('cookie.decline') ?></button>
    <button class="cookie-accept"><?= t('cookie.accept') ?></button>
  </menu>
</section>

<script src="<?= htmlspecialchars($cookieBannerScriptUrl) ?>"></script>
