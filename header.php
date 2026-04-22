<?php
require_once 'assets/php/connection.php';

$currentPage = basename($_SERVER['PHP_SELF']);
$headerFoto = null;
$headerInicial = '';
if (!empty($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT foto_path, nombre FROM usuarios WHERE id_usuario = ?");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $headerUser = $result->fetch_assoc();
        $headerFoto = $headerUser['foto_path'] ?: null;
        $headerInicial = strtoupper(substr($headerUser['nombre'], 0, 1));
    }
    $stmt->close();
}

// Construir URLs del selector de idioma conservando la ruta actual
$currentUrl = strtok($_SERVER['REQUEST_URI'], '?');
$langEs  = $currentUrl . '?lang=es';
$langEn  = $currentUrl . '?lang=en';
$activeLang = current_lang();
?>

<script>(function(){var t=localStorage.getItem('javafit-theme');if(t==='light'||(!t&&!window.matchMedia('(prefers-color-scheme: dark)').matches))document.documentElement.setAttribute('data-theme','light');}());</script>
<script>window.UI_LABELS={showPw:<?= json_encode(t('ui.show_pw')) ?>,hidePw:<?= json_encode(t('ui.hide_pw')) ?>};</script>
<link rel="stylesheet" href="assets/css/theme.css">
<link rel="stylesheet" href="assets/css/header.css">

<header>
    <nav>
        <ul>
            <?php
            $navLinks = [
                'index.php'         => ['href' => './',              'label' => t('nav.home')],
                'sobrenosotros.php' => ['href' => 'sobrenosotros',   'label' => t('nav.about')],
                'planes.php'        => ['href' => 'planes',          'label' => t('nav.plans')],
                'ejercicios.php'    => ['href' => 'ejercicios',      'label' => t('nav.exercises')],
                'cuerpo.php'        => ['href' => 'cuerpo',          'label' => t('nav.body')],
                'rutina.php'        => ['href' => 'rutina',          'label' => t('nav.routine')],
            ];
            if (($_SESSION['role'] ?? '') === 'admin') {
                $navLinks['adminpanel.php'] = ['href' => 'adminpanel', 'label' => t('nav.admin')];
            }
            foreach ($navLinks as $file => $nav):
                $isActive = ($currentPage === $file);
                ?>
                <li><a href="<?= $nav['href'] ?>" <?= $isActive ? ' class="active" aria-current="page"' : '' ?>><?= $nav['label'] ?></a>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="nav-end">
        <?php if (!empty($_SESSION['user_name'])): ?>
            <a class="nav-user" href="perfil">
                <?= htmlspecialchars($_SESSION['user_name']) ?>
                <?php if ($headerFoto): ?>
                    <img class="nav-photo" src="<?= htmlspecialchars($headerFoto) ?>" alt="Foto de perfil">
                <?php else: ?>
                    <span class="nav-avatar"><?= htmlspecialchars($headerInicial) ?></span>
                <?php endif; ?>
            </a>
        <?php else: ?>
            <a class="nav-login" href="login"><?= t('nav.login') ?></a>
        <?php endif; ?>

        <div class="lang-switcher" aria-label="Language / Idioma">
            <a href="<?= htmlspecialchars($langEs) ?>" class="lang-btn<?= $activeLang === 'es' ? ' lang-active' : '' ?>" hreflang="es" title="Espanol">ES</a>
            <a href="<?= htmlspecialchars($langEn) ?>" class="lang-btn<?= $activeLang === 'en' ? ' lang-active' : '' ?>" hreflang="en" title="English">EN</a>
        </div>

        <button class="theme-toggle" aria-label="<?= t('nav.theme_light') ?>" data-label="<?= t('nav.theme_label') ?>">
            <!-- Moon icon (shown in dark mode) -->
            <svg class="icon-moon" xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
            </svg>
            <!-- Sun icon (shown in light mode) -->
            <svg class="icon-sun" xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="5"/>
                <line x1="12" y1="1" x2="12" y2="3"/>
                <line x1="12" y1="21" x2="12" y2="23"/>
                <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
                <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                <line x1="1" y1="12" x2="3" y2="12"/>
                <line x1="21" y1="12" x2="23" y2="12"/>
                <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
                <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
            </svg>
        </button>
        </div>
    </nav>

    <button class="nav-toggle" aria-label="<?= t('nav.open_menu') ?>" aria-expanded="false">
        <span></span>
        <span></span>
        <span></span>
    </button>
</header>

<script src="assets/js/header.js"></script>
