<?php
// Incluimos la conexión
require_once 'assets/php/connection.php';
?>

<link rel="stylesheet" href="assets/css/header.css">

<header>
    <nav>
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="sobrenosotros.php">Sobre nosotros</a></li>
            <li><a href="planes.php">Planes</a></li>
            <li><a href="ejercicios.php">Ejercicios</a></li>
            <li><a href="rutina.php">Rutina</a></li>
            <li><a href="changepassword.php">Cambiar Contraseña (Test)</a></li>
            <li><a href="adminpanel.php">Panel de Administración (Test)</a></li>
            <li><a href="enviarcorreos.php">Enviar Correos (Test)</a></li>
        </ul>

        <?php if (!empty($_SESSION['user_name'])): ?>
            <a href="perfil.php"><?= htmlspecialchars($_SESSION['user_name']) ?></a>
        <?php else: ?>
            <a href="login.php">Iniciar Sesión</a>
        <?php endif; ?>
    </nav>
</header>