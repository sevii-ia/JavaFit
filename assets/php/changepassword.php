<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/enviarcorreos.php';

$conn = appDbConnection();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo htmlspecialchars('Metodo de solicitud no permitido.');
    exit();
}

verifyCsrf();

$email = trim($_POST['correo'] ?? '');
$code = trim($_POST['codigo'] ?? '');
$newPassword = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm-password'] ?? '';

if ($email === '') {
    http_response_code(400);
    echo 'El correo es obligatorio.';
    exit();
}

if ($code === '') {
    http_response_code(400);
    echo 'El codigo es obligatorio.';
    exit();
}

if ($newPassword === '' || $confirmPassword === '') {
    http_response_code(400);
    echo 'Todos los campos son obligatorios.';
    exit();
}

if (mb_strlen($newPassword) < 8) {
    http_response_code(400);
    echo 'La contrasena debe tener al menos 8 caracteres.';
    exit();
}

if ($newPassword !== $confirmPassword) {
    http_response_code(400);
    echo 'Las contrasenas no coinciden.';
    exit();
}

$stmt = $conn->prepare(
    "SELECT codigo, codigo_expiracion, password_hash
     FROM usuarios
     WHERE correo = ? AND codigo = ?
     LIMIT 1"
);
$stmt->bind_param('ss', $email, $code);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    http_response_code(404);
    echo 'El correo o el codigo no son validos.';
    exit();
}

$row = $result->fetch_assoc();
$stmt->close();

if (empty($row['codigo_expiracion']) || time() > strtotime((string) $row['codigo_expiracion'])) {
    http_response_code(400);
    echo 'El codigo ha expirado.';
    exit();
}

if (!empty($row['password_hash']) && password_verify($newPassword, $row['password_hash'])) {
    http_response_code(400);
    echo 'La nueva contrasena no puede ser igual a la anterior.';
    exit();
}

$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
$updateStmt = $conn->prepare(
    'UPDATE usuarios SET password_hash = ?, codigo = NULL, codigo_expiracion = NULL WHERE correo = ?'
);
$updateStmt->bind_param('ss', $hashedPassword, $email);

if ($updateStmt->execute()) {
    $successBody = emailLayout('
        <h1 style="margin:0 0 8px;font-size:1.5rem;font-weight:800;color:#1e293b;">
          Contrasena actualizada
        </h1>
        <p style="margin:0 0 24px;color:#64748b;font-size:0.9rem;">
          Tu contrasena ha sido cambiada correctamente.
        </p>
        <table cellpadding="0" cellspacing="0" role="presentation"
               style="background:#f0fdf4;border-left:4px solid #22c55e;border-radius:0 8px 8px 0;
                      padding:16px 20px;margin:0 0 24px;width:100%;box-sizing:border-box;">
          <tr>
            <td>
              <p style="margin:0;font-size:0.9rem;color:#166534;">
                Tu cuenta ya esta protegida con la nueva contrasena.
              </p>
            </td>
          </tr>
        </table>
        <p style="margin:0;font-size:0.85rem;color:#94a3b8;">
          Si no realizaste este cambio, responde a este correo cuanto antes.
        </p>
    ');
    sendMail(
        $email,
        $_ENV['MAIL_USER'],
        $_ENV['MAIL_FROM_NAME'],
        'Contrasena actualizada - JavaFit',
        $successBody
    );

    echo 'La contrasena ha sido cambiada exitosamente.';
} else {
    $errorBody = emailLayout('
        <h1 style="margin:0 0 8px;font-size:1.5rem;font-weight:800;color:#1e293b;">
          Error al cambiar la contrasena
        </h1>
        <p style="margin:0 0 24px;color:#64748b;font-size:0.9rem;">
          Hubo un problema al actualizar tu contrasena.
        </p>
        <table cellpadding="0" cellspacing="0" role="presentation"
               style="background:#fef2f2;border-left:4px solid #ef4444;border-radius:0 8px 8px 0;
                      padding:16px 20px;margin:0 0 24px;width:100%;box-sizing:border-box;">
          <tr>
            <td>
              <p style="margin:0;font-size:0.9rem;color:#991b1b;">
                No se pudo completar el cambio de contrasena. Intentalo de nuevo mas tarde.
              </p>
            </td>
          </tr>
        </table>
        <p style="margin:0;font-size:0.85rem;color:#94a3b8;">
          Si el problema persiste, contacta con nuestro equipo de soporte.
        </p>
    ');
    sendMail(
        $email,
        $_ENV['MAIL_USER'],
        $_ENV['MAIL_FROM_NAME'],
        'Error al cambiar la contrasena - JavaFit',
        $errorBody
    );

    http_response_code(500);
    appLog('auth', 'Error al cambiar la contrasena', ['error' => $updateStmt->error]);
    echo 'Hubo un error al cambiar la contrasena. Intentalo de nuevo mas tarde.';
}

$updateStmt->close();
$conn->close();
?>
