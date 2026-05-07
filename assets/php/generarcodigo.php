<?php
/* Author: Vsevolod Zyabkin */
try {
    require_once 'connection.php';
    require_once 'enviarcorreos.php';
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

function mainFlow(): void
{
    global $conn;

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo htmlspecialchars('Método de solicitud no permitido.');
        exit();
    }

    verifyCsrf();

    $type = $_POST['type'] ?? 'password_reset';

    // Valida el formulario completo de registro, guarda datos en sesión, envía código.
    if ($type === 'registro') {
        header('Content-Type: application/json');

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

        $allowedGeneros = ['Masculino', 'Femenino', 'Otro'];
        if (!in_array($genero, $allowedGeneros, true)) {
            http_response_code(400);
            echo json_encode(['error' => 'Género no válido']);
            exit();
        }

        if (!$correo || !$password || !$nombre || !$apellido || !$telefono || !$genero || !$fechaNac || !$altura || !$peso) {
            http_response_code(400);
            echo json_encode(['error' => 'Todos los campos son obligatorios']);
            exit();
        }
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['error' => 'Email no válido']);
            exit();
        }
        if ($password !== $confirmPassword) {
            http_response_code(400);
            echo json_encode(['error' => 'Las contraseñas no coinciden']);
            exit();
        }
        $today = date('Y-m-d');
        $minAge = date('Y-m-d', strtotime('-120 years'));
        if ($fechaNac > $today || $fechaNac < $minAge) {
            http_response_code(400);
            echo json_encode(['error' => 'Fecha de nacimiento no válida']);
            exit();
        }
        if ($altura <= 0 || $altura > 300) {
            http_response_code(400);
            echo json_encode(['error' => 'Altura no válida (entre 1 y 300 cm)']);
            exit();
        }
        if ($peso <= 0 || $peso > 200) {
            http_response_code(400);
            echo json_encode(['error' => 'Peso no válido (entre 1 y 200 kg)']);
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

        // Mover la foto a una carpeta temporal para luego moverla a su ubicación definitiva al confirmar el código. Esto evita tener archivos huérfanos si el usuario no completa el registro.
        $tempPhotoName = null;
        if (isset($_FILES['foto_path']) && $_FILES['foto_path']['error'] === UPLOAD_ERR_OK) {
            $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($_FILES['foto_path']['tmp_name']);
            $ext = strtolower(pathinfo($_FILES['foto_path']['name'], PATHINFO_EXTENSION));
            if (in_array($mimeType, $allowedMimes, true) && in_array($ext, $allowedExts, true)) {
                $tmpDir = __DIR__ . '/../../assets/uploads/tmp/';
                if (!is_dir($tmpDir))
                    mkdir($tmpDir, 0755, true);
                $tmpName = bin2hex(random_bytes(16)) . '.' . $ext;
                if (move_uploaded_file($_FILES['foto_path']['tmp_name'], "{$tmpDir}{$tmpName}")) {
                    $tempPhotoName = $tmpName;
                }
            }
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expires = time() + 600;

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
        ];

        $intro = 'Hola, <strong>' . htmlspecialchars($nombre) . '</strong>. '
            . 'Usa el código de abajo para completar tu registro en JavaFit.';
        $body = codigoEmailHtml(
            $code,
            $intro,
            'Este código expira en 10 minutos. Si no lo usas a tiempo, vuelve a completar el formulario.',
            'Si no intentaste registrarte en JavaFit, ignora este mensaje.'
        );
        sendMail(
            $correo,
            $_ENV['MAIL_USER'],
            $_ENV['MAIL_FROM_NAME'],
            'Confirma tu registro — JavaFit',
            $body
        );

        echo json_encode(['success' => true, 'email' => $correo]);
        exit();
    }

    // Valida el nuevo email, guarda datos en sesión, envía código para confirmar cambio de email.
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
            echo json_encode(['error' => 'Email no válido']);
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
            echo json_encode(['error' => 'Este email ya está en uso por otra cuenta']);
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

        $_SESSION['pending_email_change'] = [
            'user_id' => (int) $_SESSION['user_id'],
            'nuevo_email' => $nuevoEmail,
            'code' => $code,
            'expires' => $expires,
        ];

        $intro = 'Hola' . ($nombre ? ', <strong>' . htmlspecialchars($nombre) . '</strong>' : '') . '. '
            . 'Usa este código para confirmar el cambio de email de tu cuenta JavaFit a '
            . '<strong>' . htmlspecialchars($nuevoEmail) . '</strong>.';
        $body = codigoEmailHtml(
            $code,
            $intro,
            'Este código expira en 10 minutos.',
            'Si no solicitaste este cambio, ignora este mensaje. Tu email actual no cambiará.'
        );
        sendMail(
            $nuevoEmail,
            $_ENV['MAIL_USER'],
            $_ENV['MAIL_FROM_NAME'],
            'Confirma tu nuevo email — JavaFit',
            $body
        );

        echo json_encode(['success' => true]);
        exit();
    }

    // Valida el email, verifica si ya hay un código válido, genera nuevo código, guarda en BD, envía email.
    $email = trim($_POST['correo'] ?? '');

    if (empty($email)) {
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
        echo htmlspecialchars('Ya existe un código válido. Por favor, revisa tu correo.');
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
            break;
        } catch (mysqli_sql_exception $e) {
            $stmt->close();
        }
    }

    if ($code === null) {
        $message = "Hubo un error al generar el código. Inténtalo de nuevo más tarde.";
        echo htmlspecialchars($message);
        exit();
    }

    $body = codigoEmailHtml(
        $code,
        'Usa el siguiente código para restablecer tu contraseña.',
        'Este código expira en 5 minutos. Si no lo usas a tiempo, solicita uno nuevo.',
        'Si no solicitaste este código, alguien podría estar intentando acceder a tu cuenta. No compartas este código con nadie.'
    );
    $sent = sendMail(
        $email,
        $_ENV['MAIL_USER'],
        $_ENV['MAIL_FROM_NAME'],
        'Tu código de verificación — JavaFit',
        $body
    );
    $message = ($sent === true) ? "Correo enviado correctamente a $email" : "SMTP Error: " . $sent;

    $stmt->close();
    echo htmlspecialchars($message);
} // end mainFlow
