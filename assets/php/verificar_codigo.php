<?php
/* Author: Vsevolod Zyabkin */
require_once 'connection.php';
require_once 'enviarcorreos.php';
require_once 'pending_registration_utils.php';
$conn = appDbConnection();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Metodo no permitido']);
    exit();
}

verifyCsrf();

$type = $_POST['type'] ?? '';
$code = trim($_POST['codigo'] ?? '');
$flowToken = trim($_POST['flow_token'] ?? '');

function verificationAttemptKey(string $type, string $scope): string
{
    return hash('sha256', $type . '|' . $scope);
}

function verificationTooManyAttempts(string $type, string $scope, int $maxAttempts = 5, int $windowSeconds = 600): bool
{
    $key = verificationAttemptKey($type, $scope);
    $now = time();
    $_SESSION['verification_attempts'] ??= [];
    $record = $_SESSION['verification_attempts'][$key] ?? ['count' => 0, 'first' => $now];

    if (($now - (int) $record['first']) > $windowSeconds) {
        $record = ['count' => 0, 'first' => $now];
    }

    $_SESSION['verification_attempts'][$key] = $record;

    return (int) $record['count'] >= $maxAttempts;
}

function recordVerificationAttempt(string $type, string $scope, int $windowSeconds = 600): void
{
    $key = verificationAttemptKey($type, $scope);
    $now = time();
    $_SESSION['verification_attempts'] ??= [];
    $record = $_SESSION['verification_attempts'][$key] ?? ['count' => 0, 'first' => $now];

    if (($now - (int) $record['first']) > $windowSeconds) {
        $record = ['count' => 0, 'first' => $now];
    }

    $record['count'] = (int) $record['count'] + 1;
    $_SESSION['verification_attempts'][$key] = $record;
}

function clearVerificationAttempts(string $type, string $scope): void
{
    $key = verificationAttemptKey($type, $scope);
    unset($_SESSION['verification_attempts'][$key]);
}

function pendingFault(?array $pending, string $code, string $flowToken = ''): ?string
{
    if (!$pending || !isset($pending['code'], $pending['expires'])) {
        return 'expired';
    }

    if ($flowToken !== '' && !hash_equals((string) ($pending['flow_token'] ?? ''), $flowToken)) {
        return 'expired';
    }

    if (time() > (int) $pending['expires']) {
        return 'expired';
    }

    if (!hash_equals((string) $pending['code'], $code)) {
        return 'wrong';
    }

    return null;
}

function registrationPendingErrorResponse(?array $pending = null): void
{
    if (!empty($pending['foto_tmp'])) {
        deleteRegistrationTempUpload((string) $pending['foto_tmp']);
    }

    unset($_SESSION['pending_registration']);
    http_response_code(400);
    echo json_encode([
        'error' => 'El codigo ha expirado. Vuelve a completar el formulario.',
        'expired' => true,
    ]);
    exit();
}

if ($type === 'registro') {
    $pending = $_SESSION['pending_registration'] ?? null;
    $attemptScope = (string) ($pending['correo'] ?? 'registro');

    if (verificationTooManyAttempts('registro', $attemptScope)) {
        http_response_code(429);
        echo json_encode(['error' => 'Has superado el numero de intentos. Vuelve a solicitar el codigo.', 'expired' => true]);
        exit();
    }

    $fault = pendingFault($pending, $code, $flowToken);

    if ($fault === 'expired') {
        clearVerificationAttempts('registro', $attemptScope);
        registrationPendingErrorResponse(is_array($pending) ? $pending : null);
    }

    if ($fault === 'wrong') {
        recordVerificationAttempt('registro', $attemptScope);
        http_response_code(400);
        echo json_encode(['error' => 'Codigo incorrecto. Intentalo de nuevo.']);
        exit();
    }

    $fotoPath = null;
    if (!empty($pending['foto_tmp'])) {
        $fotoPath = moveRegistrationTempUploadToFinal((string) $pending['foto_tmp'], (string) $pending['correo']);
    }

    $sql = "INSERT INTO usuarios
               (correo, password_hash, telefono, nombre, apellido, genero, fecha_nacimiento,
                altura, peso, role, quiere_newsletter, foto_path, bloqueado)
               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'user', ?, ?, 0)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        'sssssssddis',
        $pending['correo'],
        $pending['password'],
        $pending['telefono'],
        $pending['nombre'],
        $pending['apellido'],
        $pending['genero'],
        $pending['fecha_nac'],
        $pending['altura'],
        $pending['peso'],
        $pending['newsletter'],
        $fotoPath
    );

    if (!$stmt->execute()) {
        appLog('db', 'Error al crear usuario', ['error' => $stmt->error]);
        http_response_code(500);
        echo json_encode(['error' => 'Error al crear la cuenta. Intentalo de nuevo.']);
        exit();
    }
    $stmt->close();

    $nombre = (string) $pending['nombre'];
    $correo = (string) $pending['correo'];
    $welBody = emailLayout('
      <h1 style="margin:0 0 8px;font-size:1.6rem;font-weight:800;color:#1e293b;">
        Hola, ' . htmlspecialchars($nombre) . '!
      </h1>
      <p style="margin:0 0 24px;color:#64748b;font-size:0.9rem;font-weight:600;
                 text-transform:uppercase;letter-spacing:1px;">Bienvenido a JavaFit</p>
      <p style="margin:0 0 20px;color:#334155;">
        Tu cuenta ha sido verificada y creada correctamente.
        Ya puedes empezar a disenar tu rutina de entrenamiento personalizada.
      </p>
    ');
    sendMail(
        $correo,
        $_ENV['MAIL_USER'],
        $_ENV['MAIL_FROM_NAME'],
        "Bienvenido a JavaFit, {$nombre}!",
        $welBody
    );

    clearVerificationAttempts('registro', $attemptScope);
    deleteRegistrationTempUpload((string) ($pending['foto_tmp'] ?? ''));
    $returnParam = (($pending['return'] ?? '') === 'rutina') ? '?return=rutina' : '';
    unset($_SESSION['pending_registration']);
    echo json_encode(['success' => true, 'redirect' => "login.php{$returnParam}"]);
    exit();
}

if ($type === 'email_change') {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['error' => 'No autorizado']);
        exit();
    }

    $pending = $_SESSION['pending_email_change'] ?? null;
    if ($pending && ((int) ($pending['user_id'] ?? 0)) !== (int) $_SESSION['user_id']) {
        $pending = null;
    }

    $attemptScope = (string) ($pending['nuevo_email'] ?? ('user:' . (int) $_SESSION['user_id']));
    if (verificationTooManyAttempts('email_change', $attemptScope)) {
        http_response_code(429);
        echo json_encode(['error' => 'Has superado el numero de intentos. Vuelve a solicitar el codigo.', 'expired' => true]);
        exit();
    }

    $fault = pendingFault($pending, $code, $flowToken);
    if ($fault === 'expired') {
        clearVerificationAttempts('email_change', $attemptScope);
        unset($_SESSION['pending_email_change']);
        http_response_code(400);
        echo json_encode(['error' => 'El codigo ha expirado. Vuelve a solicitar el cambio.', 'expired' => true]);
        exit();
    }

    if ($fault === 'wrong') {
        recordVerificationAttempt('email_change', $attemptScope);
        http_response_code(400);
        echo json_encode(['error' => 'Codigo incorrecto. Intentalo de nuevo.']);
        exit();
    }

    $stmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo = ?");
    $stmt->bind_param('s', $pending['nuevo_email']);
    $stmt->execute();
    $stmt->store_result();
    $exists = $stmt->num_rows > 0;
    $stmt->close();

    if ($exists) {
        unset($_SESSION['pending_email_change']);
        http_response_code(409);
        echo json_encode(['error' => 'Este email ya esta en uso por otra cuenta.', 'expired' => true]);
        exit();
    }

    $stmt = $conn->prepare("UPDATE usuarios SET correo = ? WHERE id_usuario = ?");
    $stmt->bind_param('si', $pending['nuevo_email'], $pending['user_id']);
    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['error' => 'Error al actualizar el email. Intentalo de nuevo.']);
        exit();
    }
    $stmt->close();

    $nuevoEmail = (string) $pending['nuevo_email'];
    $confBody = emailLayout('
      <h1 style="margin:0 0 8px;font-size:1.5rem;font-weight:800;color:#1e293b;">
        Email actualizado
      </h1>
      <p style="margin:0 0 24px;color:#334155;">
        El email de tu cuenta JavaFit ha sido actualizado correctamente.
      </p>
    ');
    sendMail(
        $nuevoEmail,
        $_ENV['MAIL_USER'],
        $_ENV['MAIL_FROM_NAME'],
        'Email actualizado - JavaFit',
        $confBody
    );

    clearVerificationAttempts('email_change', $attemptScope);
    unset($_SESSION['pending_email_change']);
    session_regenerate_id(true);
    echo json_encode(['success' => true, 'nuevo_email' => $nuevoEmail]);
    exit();
}

if ($type === 'password_reset') {
    $correo = trim($_POST['correo'] ?? '');
    if ($correo === '' || $code === '') {
        http_response_code(400);
        echo json_encode(['error' => 'Datos incompletos']);
        exit();
    }

    if (verificationTooManyAttempts('password_reset', $correo)) {
        http_response_code(429);
        echo json_encode(['error' => 'Has superado el numero de intentos. Solicita un codigo nuevo.', 'expired' => true]);
        exit();
    }

    $stmt = $conn->prepare("SELECT codigo, codigo_expiracion FROM usuarios WHERE correo = ?");
    $stmt->bind_param('s', $correo);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$row || $row['codigo'] === null) {
        http_response_code(400);
        echo json_encode(['error' => 'No hay ningun codigo activo para este email']);
        exit();
    }

    if (!$row['codigo_expiracion'] || time() > strtotime((string) $row['codigo_expiracion'])) {
        clearVerificationAttempts('password_reset', $correo);
        http_response_code(400);
        echo json_encode(['error' => 'El codigo ha expirado. Solicita uno nuevo.', 'expired' => true]);
        exit();
    }

    if (!hash_equals((string) $row['codigo'], $code)) {
        recordVerificationAttempt('password_reset', $correo);
        http_response_code(400);
        echo json_encode(['error' => 'Codigo incorrecto. Intentalo de nuevo.']);
        exit();
    }

    clearVerificationAttempts('password_reset', $correo);
    echo json_encode(['success' => true]);
    exit();
}

http_response_code(400);
echo json_encode(['error' => 'Tipo de verificacion no valido']);
