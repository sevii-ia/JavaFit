<?php
// Incluimos la conexión
require_once 'assets/php/connection.php';

$userProfilePicture = null;
if (!empty($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT foto_path, nombre FROM usuarios WHERE id_usuario = ?");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $headerUser = $result->fetch_assoc();
        $userProfilePicture = $headerUser['foto_path'] ?: strtoupper(substr($headerUser['nombre'], 0, 1));
    }
    $stmt->close();
}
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
            <a href="perfil.php">
                <?= htmlspecialchars($_SESSION['user_name']) ?>
                <?php if ($userProfilePicture && file_exists($userProfilePicture)): ?>
                    <img src="<?= htmlspecialchars($userProfilePicture) ?>" alt="User Profile" style="width: 40px; height: 40px; border-radius: 50%; margin-left: 10px;">
                <?php else: ?>
                    <span style="width: 40px; height: 40px; border-radius: 50%; background-color: #ccc; display: inline-flex; align-items: center; justify-content: center; margin-left: 10px; font-size: 20px; color: white;">
                        <?= htmlspecialchars($userProfilePicture) ?>
                    </span>
                <?php endif; ?>
            </a>
        <?php else: ?>
            <a href="login.php">Iniciar Sesión</a>
        <?php endif; ?>
    </nav>
</header>