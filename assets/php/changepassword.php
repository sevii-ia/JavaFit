<?php
// Incluimos la conexión
require_once 'connection.php';

// Incluimos la configuración para enviar correos
require_once 'enviarcorreos.php';

// Procesar el cambio de contraseña
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['correo'] ?? '');
    $code = trim($_POST['codigo'] ?? '');
    $newPassword = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm-password'] ?? '';

    // Validar entradas
    if (empty($email)) {
        http_response_code(400);
        echo 'El correo es obligatorio.';
        return;
    }

    // Validar nuevas contraseñas
    if (empty($newPassword) || empty($confirmPassword)) {
        http_response_code(400);
        echo 'Todos los campos son obligatorios.';
        return;
    }

    if ($newPassword !== $confirmPassword) {
        http_response_code(400);
        echo 'Las contraseñas no coinciden.';
        return;
    }

    // Verificar si el código ingresado es correcto y no ha expirado
    $stmt = $conn->prepare("SELECT codigo, codigo_expiracion, password_hash FROM usuarios WHERE correo = ? AND codigo = ? LIMIT 1");
    $stmt->bind_param('si', $email, $code);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        http_response_code(404);
        echo 'El correo no está registrado.';
        return;
    }

    $row = $result->fetch_assoc();
    $currentTime = time();

    // Validar código y expiración
    if ((int)$row['codigo'] !== (int)$code) {
        http_response_code(400);
        echo 'El código es incorrecto.';
        return;
    }

    if ($currentTime > strtotime($row['codigo_expiracion'])) {
        http_response_code(400);
        echo 'El código ha expirado.';
        return;
    }

    // Verificar si la nueva contraseña es igual a la anterior
    if (password_verify($newPassword, $row['password_hash'])) {
        http_response_code(400);
        echo 'La nueva contraseña no puede ser igual a la anterior.';
        return;
    }

    // Hashear la nueva contraseña
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    // Actualizar la contraseña en la base de datos
    $updateStmt = $conn->prepare('UPDATE usuarios SET password_hash = ?, codigo = NULL, codigo_expiracion = NULL WHERE correo = ?');
    $updateStmt->bind_param('ss', $hashedPassword, $email);

    if ($updateStmt->execute()) {
        $message = 'La contraseña ha sido cambiada exitosamente.';
        sendMail($email, 'contacto.javafit@gmail.com', 'JavaFit Web', 'Cambio de contraseña exitoso', 'Tu contraseña ha sido cambiada correctamente.');
        
        $response = $message;
    } else {
        $message = 'Hubo un error al cambiar la contraseña. Inténtalo de nuevo más tarde.';
        sendMail($email, 'contacto.javafit@gmail.com', 'JavaFit Web', 'Error al cambiar contraseña', 'Hubo un error al intentar cambiar tu contraseña. Por favor, inténtalo de nuevo más tarde.');
        http_response_code(500);
        error_log('Error al cambiar la contraseña: ' . $updateStmt->error);
        $response = $message;
    }

    $stmt->close();
    $updateStmt->close();
    $conn->close();
} else {
    http_response_code(405);
    echo htmlspecialchars('Método de solicitud no permitido.');
    exit();
}

// Validar código sin cambiar la contraseña
if (isset($_POST['validate_code']) && $_POST['validate_code'] === 'true') {
    $email = trim($_POST['correo'] ?? '');
    $code = trim($_POST['codigo'] ?? '');

    if (empty($email) || empty($code)) {
        echo htmlspecialchars('Correo y código son obligatorios.');
        exit();
    }

    $stmt = $conn->prepare('SELECT codigo, codigo_expiracion FROM usuarios WHERE correo = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo htmlspecialchars('Correo no registrado.');
        exit();
    }

    $row = $result->fetch_assoc();
    $currentTime = time();

    if ($row['codigo'] !== $code) {
        echo htmlspecialchars('Código incorrecto.');
        exit();
    }

    if ($currentTime > strtotime($row['codigo_expiracion'])) {
        echo htmlspecialchars('Código expirado.');
        exit();
    }

    echo htmlspecialchars('Código válido.');
    exit();
}
?>