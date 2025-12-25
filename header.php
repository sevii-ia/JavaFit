<?php
// Incluimos la conexión
require_once 'assets/php/connection.php';
?>
<header>
    <nav style="display: flex; justify-content: space-between; align-items: center;">
        <ul style="display: flex; list-style: none; margin: 0; padding: 0;">
            <li style="margin-left: 40px;"><a href="index.php">Inicio</a></li>
            <li style="margin-left: 40px;"><a href="sobrenosotros.php">Sobre nosotros</a></li>
            <li style="margin-left: 40px;"><a href="planes.php">Planes</a></li>
            <li style="margin-left: 40px;"><a href="ejercicios.php">Ejercicios</a></li>
            <li style="margin-left: 40px;"><a href="rutina.php">Rutina</a></li>
            <li style="margin-left: 40px;"><a href="changepassword.php">Cambiar Contraseña (Test)</a></li>
            <li style="margin-left: 40px;"><a href="adminpanel.php">Panel de Administración (Test)</a></li>
            <li style="margin-left: 40px;"><a href="enviarcorreos.php">Enviar Correos (Test)</a></li>
        </ul>

        <?php if (!empty($_SESSION['user_name'])): ?>
            <a style="margin-right: 40px;" href="perfil.php"><?= htmlspecialchars($_SESSION['user_name']) ?></a>
        <?php else: ?>
            <button style="margin-right: 40px;" onclick="location.href='login.php'">Iniciar Sesión</button>
        <?php endif; ?>
    </nav>
</header>