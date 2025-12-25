<?php
// Incluimos la conexión
require 'connection.php';

// Incluimos la función para enviar correos
require_once 'enviarcorreos.php';

// Incluimos el generador de códigos
require_once 'generarcodigo.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['correo'] ?? '');
    $code = trim($_POST['codigo'] ?? '');
    $newPassword = $_POST['new-password'] ?? '';
    $confirmPassword = $_POST['confirm-password'] ?? '';

    // Validar entradas
    if (empty($email)) {
        http_response_code(400);
        echo 'El correo es obligatorio.';
        exit();
    }

    // Si no se proporciona un código, generamos y enviamos uno
    if (empty($code)) {
        $_POST['correo'] = $email; // Para usar en generarcodigo.php
        include 'generarcodigo.php';
        exit();
    }

    // Validar nuevas contraseñas
    if (empty($newPassword) || empty($confirmPassword)) {
        http_response_code(400);
        echo 'Todos los campos son obligatorios.';
        exit();
    }

    if ($newPassword !== $confirmPassword) {
        http_response_code(400);
        echo 'Las contraseñas no coinciden.';
        exit();
    }

    // Verificar si el usuario existe y el código coincide
    $stmt = $conn->prepare('SELECT codigo, codigo_expiracion FROM usuarios WHERE correo = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        http_response_code(404);
        echo 'El correo no está registrado.';
        exit();
    }

    $row = $result->fetch_assoc();
    $currentTime = time();

    if ($row['codigo'] !== $code) {
        http_response_code(400);
        echo 'El código es incorrecto.';
        exit();
    }

    if ($currentTime > strtotime($row['codigo_expiracion'])) {
        http_response_code(400);
        echo 'El código ha expirado.';
        exit();
    }

    // Hashear la nueva contraseña
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    // Actualizar la contraseña en la base de datos
    $updateStmt = $conn->prepare('UPDATE usuarios SET password_hash = ?, codigo = NULL, codigo_expiracion = NULL WHERE correo = ?');
    $updateStmt->bind_param('ss', $hashedPassword, $email);

    if ($updateStmt->execute()) {
        echo 'La contraseña ha sido cambiada exitosamente.';
    } else {
        http_response_code(500);
        error_log('Error al cambiar la contraseña: ' . $updateStmt->error);
        echo 'Hubo un error al cambiar la contraseña. Inténtalo de nuevo más tarde.';
    }

    $stmt->close();
    $updateStmt->close();
    $conn->close();
} else {
    http_response_code(405);
    echo 'Método de solicitud no permitido.';
    exit();
}
?>