<?php
/* Author: Vsevolod Zyabkin */
require_once 'connection.php';
require_once 'enviarcorreos.php';

// Procesar el cambio de contraseña
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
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
    $stmt->bind_param('ss', $email, $code);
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

    // Enviar correo de confirmación
    if ($updateStmt->execute()) {
        $message = 'La contraseña ha sido cambiada exitosamente.';
        $successBody = emailLayout('
          <h1 style="margin:0 0 8px;font-size:1.5rem;font-weight:800;color:#1e293b;">
            Contraseña actualizada ✅
          </h1>
          <p style="margin:0 0 24px;color:#64748b;font-size:0.9rem;">
            Tu contraseña ha sido cambiada correctamente.
          </p>

          <table cellpadding="0" cellspacing="0" role="presentation"
                 style="background:#f0fdf4;border-left:4px solid #22c55e;border-radius:0 8px 8px 0;
                        padding:16px 20px;margin:0 0 24px;width:100%;box-sizing:border-box;">
            <tr>
              <td>
                <p style="margin:0;font-size:0.9rem;color:#166534;">
                  ✔ Tu cuenta está protegida con la nueva contraseña.
                </p>
              </td>
            </tr>
          </table>

          <p style="margin:0;font-size:0.85rem;color:#94a3b8;">
            Si no realizaste este cambio, contacta con nosotros de inmediato respondiendo a este correo.
          </p>
        ');
        sendMail($email, $_ENV['MAIL_USER'], $_ENV['MAIL_FROM_NAME'], 'Contraseña actualizada — JavaFit', $successBody);
        
        echo $message;
    } else {
        // En caso de error al actualizar la contraseña, enviar un correo de notificación
        $message = 'Hubo un error al cambiar la contraseña. Inténtalo de nuevo más tarde.';
        $errorBody = emailLayout('
          <h1 style="margin:0 0 8px;font-size:1.5rem;font-weight:800;color:#1e293b;">
            Error al cambiar contraseña ⚠️
          </h1>
          <p style="margin:0 0 24px;color:#64748b;font-size:0.9rem;">
            Hubo un problema al actualizar tu contraseña.
          </p>

          <table cellpadding="0" cellspacing="0" role="presentation"
                 style="background:#fef2f2;border-left:4px solid #ef4444;border-radius:0 8px 8px 0;
                        padding:16px 20px;margin:0 0 24px;width:100%;box-sizing:border-box;">
            <tr>
              <td>
                <p style="margin:0;font-size:0.9rem;color:#991b1b;">
                  No se pudo completar el cambio de contraseña. Por favor, inténtalo de nuevo más tarde.
                </p>
              </td>
            </tr>
          </table>

          <p style="margin:0;font-size:0.85rem;color:#94a3b8;">
            Si el problema persiste, contacta con nuestro equipo de soporte.
          </p>
        ');
        sendMail($email, $_ENV['MAIL_USER'], $_ENV['MAIL_FROM_NAME'], 'Error al cambiar contraseña — JavaFit', $errorBody);
        http_response_code(500);
        appLog('auth', 'Error al cambiar la contraseña', ['error' => $updateStmt->error]);

        echo $message;
    }

    $stmt->close();
    $updateStmt->close();
    $conn->close();
} else {
    http_response_code(405);
    echo htmlspecialchars('Método de solicitud no permitido.');
    exit();
}
?>
