<?php
/* Author: Vsevolod Zyabkin */
require_once 'connection.php';
require_once 'enviarcorreos.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit();
}

verifyCsrf();

$type = $_POST['type'] ?? '';
$code = trim($_POST['codigo'] ?? '');

// Revisa si el array $pending existe, no ha expirado y su 'code' coincide con $code.
function checkPending(?array $pending, string $code): ?string {
    if (!$pending) return 'expired';
    if (time() > $pending['expires']) return 'expired';
    if ($pending['code'] !== $code) return 'wrong';
    return null; // OK
}

// Valida el código de verificación para el registro.
if ($type === 'registro') {
    $pending = $_SESSION['pending_registration'] ?? null;
    $fault   = checkPending($pending, $code);

    if ($fault === 'expired') {
        unset($_SESSION['pending_registration']);
        http_response_code(400);
        echo json_encode(['error' => 'El código ha expirado. Vuelve a completar el formulario.', 'expired' => true]);
        exit();
    }
    if ($fault === 'wrong') {
        http_response_code(400);
        echo json_encode(['error' => 'Código incorrecto. Inténtalo de nuevo.']);
        exit();
    }

    // Mover la foto de tmp a su ubicación final
    $fotoPath = null;
    if (!empty($pending['foto_tmp'])) {
        $tmpAbs    = __DIR__ . '/../../assets/uploads/tmp/' . $pending['foto_tmp'];
        $safeEmail = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $pending['correo']);
        $ext       = pathinfo($pending['foto_tmp'], PATHINFO_EXTENSION);
        $finalRel  = "assets/uploads/{$safeEmail}.{$ext}";
        $finalAbs  = __DIR__ . '/../../' . $finalRel;
        if (file_exists($tmpAbs) && rename($tmpAbs, $finalAbs)) {
            $fotoPath = $finalRel;
        }
    }

    // Insertamos el nuevo usuario en la base de datos. El campo 'role' se establece como 'user' por defecto.
    $sql  = "INSERT INTO usuarios
             (correo, password_hash, telefono, nombre, apellido, genero, fecha_nacimiento,
              altura, peso, role, quiere_newsletter, foto_path, bloqueado)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'user', ?, ?, 0)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        'sssssssddis',
        $pending['correo'], $pending['password'], $pending['telefono'],
        $pending['nombre'], $pending['apellido'], $pending['genero'],
        $pending['fecha_nac'], $pending['altura'], $pending['peso'],
        $pending['newsletter'], $fotoPath
    );

    if (!$stmt->execute()) {
        appLog('db', 'Error al crear usuario', ['error' => $stmt->error]);
        http_response_code(500);
        echo json_encode(['error' => 'Error al crear la cuenta. Inténtalo de nuevo.']);
        exit();
    }
    $stmt->close();

    // Correo de bienvenida.
    $nombre  = $pending['nombre'];
    $correo  = $pending['correo'];
    $welBody = emailLayout('
      <h1 style="margin:0 0 8px;font-size:1.6rem;font-weight:800;color:#1e293b;">
        ¡Hola, ' . htmlspecialchars($nombre) . '! 👋
      </h1>
      <p style="margin:0 0 24px;color:#64748b;font-size:0.9rem;font-weight:600;
                 text-transform:uppercase;letter-spacing:1px;">Bienvenido a JavaFit</p>
      <p style="margin:0 0 20px;color:#334155;">
        Tu cuenta ha sido verificada y creada correctamente.
        Ya puedes empezar a diseñar tu rutina de entrenamiento personalizada.
      </p>
      <table cellpadding="0" cellspacing="0" role="presentation"
             style="background:#f1f5f9;border-radius:10px;padding:20px 24px;
                    margin:0 0 28px;width:100%;box-sizing:border-box;">
        <tr><td>
          <p style="margin:0 0 6px;font-size:0.8rem;font-weight:700;color:#94a3b8;
                     text-transform:uppercase;letter-spacing:1px;">Tu cuenta</p>
          <p style="margin:0;font-size:1rem;color:#1e293b;font-weight:600;">
            ' . htmlspecialchars($correo) . '
          </p>
        </td></tr>
      </table>
      <table cellpadding="0" cellspacing="0" role="presentation" style="width:100%;">
        <tr>
          <td style="padding:14px 28px;background:#6366f1;border-radius:8px;text-align:center;">
            <a href="https://javafit.com/rutina.php"
               style="color:#ffffff;font-weight:700;font-size:0.95rem;
                      text-decoration:none;display:inline-block;">
              Crear mi rutina &rarr;
            </a>
          </td>
        </tr>
      </table>
    ');
    sendMail($correo, $_ENV['MAIL_USER'], $_ENV['MAIL_FROM_NAME'],
             "¡Bienvenido a JavaFit, {$nombre}!", $welBody);

    $returnParam = ($pending['return'] === 'rutina') ? '?return=rutina' : '';
    unset($_SESSION['pending_registration']);
    echo json_encode(['success' => true, 'redirect' => "login.php{$returnParam}"]);
    exit();
}

// Valida el código de verificación para el cambio de email.
if ($type === 'email_change') {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['error' => 'No autorizado']);
        exit();
    }

    $pending = $_SESSION['pending_email_change'] ?? null;
    if ($pending && $pending['user_id'] !== (int)$_SESSION['user_id']) {
        $pending = null;
    }
    $fault = checkPending($pending, $code);

    if ($fault === 'expired') {
        unset($_SESSION['pending_email_change']);
        http_response_code(400);
        echo json_encode(['error' => 'El código ha expirado. Vuelve a solicitar el cambio.', 'expired' => true]);
        exit();
    }
    if ($fault === 'wrong') {
        http_response_code(400);
        echo json_encode(['error' => 'Código incorrecto. Inténtalo de nuevo.']);
        exit();
    }

    // Doble verificación de que el nuevo email no esté ya registrado por otro usuario.
    $stmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo = ?");
    $stmt->bind_param('s', $pending['nuevo_email']);
    $stmt->execute();
    $stmt->store_result();
    $exists = $stmt->num_rows > 0;
    $stmt->close();
    if ($exists) {
        unset($_SESSION['pending_email_change']);
        http_response_code(409);
        echo json_encode(['error' => 'Este email ya está en uso por otra cuenta.', 'expired' => true]);
        exit();
    }

    $stmt = $conn->prepare("UPDATE usuarios SET correo = ? WHERE id_usuario = ?");
    $stmt->bind_param('si', $pending['nuevo_email'], $pending['user_id']);
    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['error' => 'Error al actualizar el email. Inténtalo de nuevo.']);
        exit();
    }
    $stmt->close();

    // Correo de confirmación del cambio de email.
    $nuevoEmail = $pending['nuevo_email'];
    $confBody   = emailLayout('
      <h1 style="margin:0 0 8px;font-size:1.5rem;font-weight:800;color:#1e293b;">
        Email actualizado ✅
      </h1>
      <p style="margin:0 0 24px;color:#334155;">
        El email de tu cuenta JavaFit ha sido actualizado correctamente.
      </p>
      <table cellpadding="0" cellspacing="0" role="presentation"
             style="background:#f0fdf4;border-left:4px solid #22c55e;border-radius:0 8px 8px 0;
                    padding:16px 20px;margin:0 0 24px;width:100%;box-sizing:border-box;">
        <tr><td>
          <p style="margin:0 0 4px;font-size:0.78rem;font-weight:700;color:#166534;
                     text-transform:uppercase;letter-spacing:1px;">Tu nuevo email</p>
          <p style="margin:0;font-size:1rem;font-weight:700;color:#166534;">
            ' . htmlspecialchars($nuevoEmail) . '
          </p>
        </td></tr>
      </table>
      <p style="margin:0;font-size:0.85rem;color:#94a3b8;">
        Si no realizaste este cambio, contacta con nosotros de inmediato respondiendo este correo.
      </p>
    ');
    sendMail($nuevoEmail, $_ENV['MAIL_USER'], $_ENV['MAIL_FROM_NAME'],
             'Email actualizado — JavaFit', $confBody);

    unset($_SESSION['pending_email_change']);
    session_regenerate_id(true);
    echo json_encode(['success' => true, 'nuevo_email' => $nuevoEmail]);
    exit();
}

// Valida el código de verificación para el restablecimiento de contraseña.
if ($type === 'password_reset') {
    $correo = trim($_POST['correo'] ?? '');
    if (!$correo || !$code) {
        http_response_code(400);
        echo json_encode(['error' => 'Datos incompletos']);
        exit();
    }

    $stmt = $conn->prepare("SELECT codigo, codigo_expiracion FROM usuarios WHERE correo = ?");
    $stmt->bind_param('s', $correo);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$row || $row['codigo'] === null) {
        http_response_code(400);
        echo json_encode(['error' => 'No hay ningún código activo para este email']);
        exit();
    }
    if (!$row['codigo_expiracion'] || time() > strtotime($row['codigo_expiracion'])) {
        http_response_code(400);
        echo json_encode(['error' => 'El código ha expirado. Solicita uno nuevo.', 'expired' => true]);
        exit();
    }
    if (!hash_equals((string)$row['codigo'], (string)$code)) {
        http_response_code(400);
        echo json_encode(['error' => 'Código incorrecto. Inténtalo de nuevo.']);
        exit();
    }

    echo json_encode(['success' => true]);
    exit();
}

http_response_code(400);
echo json_encode(['error' => 'Tipo de verificación no válido']);
