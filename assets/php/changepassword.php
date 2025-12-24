<?php
// Inicializar sesión
session_start();

// Incluimos la conexión a la base de datos
require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['correo'] ?? '';
    $code = $_POST['codigo'] ?? '';
    $newPassword = $_POST['new-password'] ?? '';
    $confirmPassword = $_POST['confirm-password'] ?? '';

    // Validar entradas
    if (empty($email) || empty($code) || empty($newPassword) || empty($confirmPassword)) {
        die('Todos los campos son obligatorios.');
    }

    if ($newPassword !== $confirmPassword) {
        die('Las contraseñas no coinciden.');
    }

    // Verificar si el usuario existe y el código coincide
    $stmt = $conn->prepare('SELECT codigo, codigo_expiracion FROM usuarios WHERE correo = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        die('El correo no está registrado.');
    }

    $row = $result->fetch_assoc();
    $currentTime = time();

    if ($row['codigo'] != $code) {
        die('El código es incorrecto.');
    }

    if ($currentTime > strtotime($row['codigo_expiracion'])) {
        die('El código ha expirado.');
    }

    // Hashear la nueva contraseña
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    // Actualizar la contraseña en la base de datos
    $updateStmt = $conn->prepare('UPDATE usuarios SET password = ?, codigo = NULL, codigo_expiracion = NULL WHERE correo = ?');
    $updateStmt->bind_param('ss', $hashedPassword, $email);

    if ($updateStmt->execute()) {
        echo 'La contraseña ha sido cambiada exitosamente.';
    } else {
        echo 'Hubo un error al cambiar la contraseña. Inténtalo de nuevo más tarde.';
    }

    $stmt->close();
    $updateStmt->close();
    $conn->close();
} else {
    die('Método de solicitud no permitido.');
}
?>