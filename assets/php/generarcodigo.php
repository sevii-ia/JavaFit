<?php
/* Author: Vsevolod Zyabkin */
try {
    require_once __DIR__ . '/connection.php';
    require_once __DIR__ . '/enviarcorreos.php';
    require_once __DIR__ . '/pending_registration_utils.php';
    $conn = appDbConnection();
} catch (Throwable $e) {
    appLog('error', 'generarcodigo bootstrap error', [
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
    ]);
    http_response_code(500);
    echo htmlspecialchars('Error interno del servidor.');
    exit;
}

try {
    mainFlow();
} catch (Throwable $e) {
    appLog('error', 'generarcodigo flow error', [
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
    ]);
    http_response_code(500);
    echo htmlspecialchars('Error interno del servidor.');
}
exit;

function clearGeneratedCodeAttempts(string $type, string $scope): void
{
    $_SESSION['verification_attempts'] ??= [];
    $key = hash('sha256', $type . '|' . $scope);
    unset($_SESSION['verification_attempts'][$key]);
}

function registrationBirthdateIsValid(string $date): bool
{
    if ($date === '') {
        return false;
    }

    $today = date('Y-m-d');
    $minDate = date('Y-m-d', strtotime('-120 years'));
    $maxDate = date('Y-m-d', strtotime('-14 years'));

    return $date >= $minDate && $date <= $maxDate && $date <= $today;
}

function mainFlow(): void
{
    global $conn;

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo htmlspecialchars('Metodo de solicitud no permitido.');
        exit();
    }

    verifyCsrf();

    $type = $_POST['type'] ?? 'password_reset';

    if ($type === 'registro') {
        header('Content-Type: application/json');
        pruneStaleRegistrationTempUploads();

        $correo = trim($_POST['correo'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm-password'] ?? '';
        $nombre = mb_convert_case(trim($_POST['nombre'] ?? ''), MB_CASE_TITLE, 'UTF-8');
        $apellido = mb_convert_case(trim($_POST['apellido'] ?? ''), MB_CASE_TITLE, 'UTF-8');
        $telefono = trim($_POST['telefono'] ?? '');
        $genero = trim($_POST['genero'] ?? '');
        $fechaNac = $_POST['fecha-nacimiento'] ?? '';
        $altura = (float) ($_POST['altura'] ?? 0);
        $peso = (float) ($_POST['peso'] ?? 0);
        $newsletter = isset($_POST['quiere_newsletter']) ? 1 : 0;
        $returnTo = (($_POST['return'] ?? '') === 'rutina') ? 'rutina' : '';

        if (!in_array($genero, ['Masculino', 'Femenino', 'Otro'], true)) {
            http_response_code(400);
            echo json_encode(['error' => 'Genero no valido']);
            exit();
        }

        if (!$correo || !$password || !$nombre || !$apellido || !$telefono || !$genero || !$fechaNac || !$altura || !$peso) {
            http_response_code(400);
            echo json_encode(['error' => 'Todos los campos son obligatorios']);
            exit();
        }

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['error' => 'Email no valido']);
            exit();
        }

        if (mb_strlen($password) < 8) {
            http_response_code(400);
            echo json_encode(['error' => 'La contrasena debe tener al menos 8 caracteres']);
            exit();
        }

        if ($password !== $confirmPassword) {
            http_response_code(400);
            echo json_encode(['error' => 'Las contrasenas no coinciden']);
            exit();
        }

        if (!registrationBirthdateIsValid($fechaNac)) {
            http_response_code(400);
            echo json_encode(['error' => 'Fecha de nacimiento no valida']);
            exit();
        }

        if ($altura < 50 || $altura > 300) {
            http_response_code(400);
            echo json_encode(['error' => 'La altura debe estar entre 50 y 300 cm']);
            exit();
        }

        if ($peso < 30 || $peso > 500) {
            http_response_code(400);
            echo json_encode(['error' => 'El peso debe estar entre 30 y 500 kg']);
            exit();
        }

        $stmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo = ?");
        $stmt->bind_param('s', $correo);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();

        if ($exists) {
            http_response_code(409);
            echo json_encode(['error' => 'Ya existe una cuenta con este email']);
            exit();
        }

        $tempPhotoName = null;
        if (isset($_FILES['foto_path']) && $_FILES['foto_path']['error'] === UPLOAD_ERR_OK) {
            $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($_FILES['foto_path']['tmp_name']);
            $ext = strtolower(pathinfo($_FILES['foto_path']['name'], PATHINFO_EXTENSION));

            if (in_array($mimeType, $allowedMimes, true) && in_array($ext, $allowedExts, true)) {
                $tmpDir = registrationTempUploadsDir();
                if (!is_dir($tmpDir)) {
                    mkdir($tmpDir, 0755, true);
                }

                $tmpName = bin2hex(random_bytes(16)) . '.' . $ext;
                if (move_uploaded_file($_FILES['foto_path']['tmp_name'], "{$tmpDir}{$tmpName}")) {
                    $tempPhotoName = $tmpName;
                }
            }
        }

        $previousPending = $_SESSION['pending_registration']['foto_tmp'] ?? null;
        if ($previousPending && $previousPending !== $tempPhotoName) {
            deleteRegistrationTempUpload((string) $previousPending);
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expires = time() + 600;
        $flowToken = bin2hex(random_bytes(16));

        $_SESSION['pending_registration'] = [
            'correo' => $correo,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'nombre' => $nombre,
            'apellido' => $apellido,
            'telefono' => $telefono,
            'genero' => $genero,
            'fecha_nac' => $fechaNac,
            'altura' => $altura,
            'peso' => $peso,
            'newsletter' => $newsletter,
            'foto_tmp' => $tempPhotoName,
            'return' => $returnTo,
            'code' => $code,
            'expires' => $expires,
            'flow_token' => $flowToken,
        ];
        clearGeneratedCodeAttempts('registro', $correo);

        $intro = 'Hola, <strong>' . htmlspecialchars($nombre) . '</strong>. '
            . 'Usa el codigo de abajo para completar tu registro en JavaFit.';
        $body = codigoEmailHtml(
            $code,
            $intro,
            'Este codigo expira en 10 minutos. Si no lo usas a tiempo, vuelve a completar el formulario.',
            'Si no intentaste registrarte en JavaFit, ignora este mensaje.'
        );
        sendMail(
            $correo,
            $_ENV['MAIL_USER'],
            $_ENV['MAIL_FROM_NAME'],
            'Confirma tu registro - JavaFit',
            $body
        );

        echo json_encode(['success' => true, 'email' => $correo, 'flow_token' => $flowToken]);
        exit();
    }

    if ($type === 'email_change') {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'No autorizado']);
            exit();
        }

        $nuevoEmail = trim($_POST['nuevo_email'] ?? '');
        if (!$nuevoEmail || !filter_var($nuevoEmail, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['error' => 'Email no valido']);
            exit();
        }

        $stmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo = ?");
        $stmt->bind_param('s', $nuevoEmail);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();

        if ($exists) {
            http_response_code(409);
            echo json_encode(['error' => 'Este email ya esta en uso por otra cuenta']);
            exit();
        }

        $stmt = $conn->prepare("SELECT nombre FROM usuarios WHERE id_usuario = ?");
        $stmt->bind_param('i', $_SESSION['user_id']);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $nombre = $row['nombre'] ?? '';

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expires = time() + 600;
        $flowToken = bin2hex(random_bytes(16));

        $_SESSION['pending_email_change'] = [
            'user_id' => (int) $_SESSION['user_id'],
            'nuevo_email' => $nuevoEmail,
            'code' => $code,
            'expires' => $expires,
            'flow_token' => $flowToken,
        ];
        clearGeneratedCodeAttempts('email_change', $nuevoEmail);

        $intro = 'Hola' . ($nombre ? ', <strong>' . htmlspecialchars($nombre) . '</strong>' : '') . '. '
            . 'Usa este codigo para confirmar el cambio de email de tu cuenta JavaFit a '
            . '<strong>' . htmlspecialchars($nuevoEmail) . '</strong>.';
        $body = codigoEmailHtml(
            $code,
            $intro,
            'Este codigo expira en 10 minutos.',
            'Si no solicitaste este cambio, ignora este mensaje. Tu email actual no cambiara.'
        );
        sendMail(
            $nuevoEmail,
            $_ENV['MAIL_USER'],
            $_ENV['MAIL_FROM_NAME'],
            'Confirma tu nuevo email - JavaFit',
            $body
        );

        echo json_encode(['success' => true, 'flow_token' => $flowToken]);
        exit();
    }

    $email = trim($_POST['correo'] ?? '');
    if ($email === '') {
        echo htmlspecialchars('El correo es obligatorio.');
        exit();
    }

    $stmt = $conn->prepare('SELECT codigo_expiracion, bloqueado FROM usuarios WHERE correo = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($row && !empty($row['bloqueado'])) {
        echo htmlspecialchars('Correo enviado correctamente a ' . $email);
        exit();
    }

    if ($row && $row['codigo_expiracion'] && time() <= strtotime($row['codigo_expiracion'])) {
        echo htmlspecialchars('Ya existe un codigo valido. Por favor, revisa tu correo.');
        exit();
    }

    $expiration = date('Y-m-d H:i:s', time() + 300);
    $code = null;

    for ($attempt = 0; $attempt < 10; $attempt++) {
        $candidate = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $stmt = $conn->prepare('UPDATE usuarios SET codigo = ?, codigo_expiracion = ? WHERE correo = ? AND bloqueado = 0');
        $stmt->bind_param('sss', $candidate, $expiration, $email);

        try {
            $stmt->execute();
            $code = $candidate;
            clearGeneratedCodeAttempts('password_reset', $email);
            break;
        } catch (mysqli_sql_exception $e) {
            $stmt->close();
            appLog('auth', 'Password reset code generation retry', [
                'email' => $email,
                'attempt' => $attempt + 1,
                'error' => $e->getMessage(),
            ]);
        }
    }

    if ($code === null) {
        appLog('auth', 'Password reset code generation failed after retries', [
            'email' => $email,
        ]);
        http_response_code(503);
        echo htmlspecialchars('Hubo un error al generar el codigo. Intentalo de nuevo mas tarde.');
        exit();
    }

    $body = codigoEmailHtml(
        $code,
        'Usa el siguiente codigo para restablecer tu contrasena.',
        'Este codigo expira en 5 minutos. Si no lo usas a tiempo, solicita uno nuevo.',
        'Si no solicitaste este codigo, alguien podria estar intentando acceder a tu cuenta. No compartas este codigo con nadie.'
    );
    $sent = sendMail(
        $email,
        $_ENV['MAIL_USER'],
        $_ENV['MAIL_FROM_NAME'],
        'Tu codigo de verificacion - JavaFit',
        $body
    );
    $message = ($sent === true) ? "Correo enviado correctamente a $email" : 'SMTP Error: ' . $sent;

    if (isset($stmt) && $stmt instanceof mysqli_stmt) {
        $stmt->close();
    }
    echo htmlspecialchars($message);
}
