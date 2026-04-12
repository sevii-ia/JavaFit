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
?>

<link rel="stylesheet" href="assets/css/header.css">

<header>
    <nav>
        <ul>
            <?php
            $navLinks = [
                'index.php' => 'Inicio',
                'sobrenosotros.php' => 'Sobre nosotros',
                'planes.php' => 'Planes',
                'ejercicios.php' => 'Ejercicios',
                'cuerpo.php' => 'Cuerpo',
                'rutina.php' => 'Rutina',
            ];
            if (($_SESSION['role'] ?? '') === 'admin') {
                $navLinks['adminpanel.php'] = 'Admin Panel';
            }
            foreach ($navLinks as $file => $label):
                $isActive = ($currentPage === $file);
                ?>
                <li><a href="<?= $file ?>" <?= $isActive ? ' class="active" aria-current="page"' : '' ?>><?= $label ?></a>
                </li>
            <?php endforeach; ?>
        </ul>

        <?php if (!empty($_SESSION['user_name'])): ?>
            <a class="nav-user" href="perfil.php">
                <?= htmlspecialchars($_SESSION['user_name']) ?>
                <?php if ($headerFoto): ?>
                    <img class="nav-photo" src="<?= htmlspecialchars($headerFoto) ?>" alt="Foto de perfil">
                <?php else: ?>
                    <span class="nav-avatar"><?= htmlspecialchars($headerInicial) ?></span>
                <?php endif; ?>
            </a>
        <?php else: ?>
            <a class="nav-login" href="login.php">Iniciar Sesión</a>
        <?php endif; ?>
    </nav>

    <button class="nav-toggle" aria-label="Abrir menú" aria-expanded="false">
        <span></span>
        <span></span>
        <span></span>
    </button>
</header>

<script>
    // Controla la apertura y cierre del menú de navegación móvil
    (function () {
        const toggle = document.querySelector('.nav-toggle');
        const nav = document.querySelector('nav');
        if (!toggle || !nav) return;

        toggle.addEventListener('click', function () {
            const open = nav.classList.toggle('nav-open');
            toggle.classList.toggle('is-open', open);
            toggle.setAttribute('aria-expanded', open);
        });

        nav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                nav.classList.remove('nav-open');
                toggle.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });
    })();
</script>