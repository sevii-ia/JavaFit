<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/connection.php';

$conn = appDbConnection();
header('Content-Type: application/json');

function normalizeProfileDate(string $date): ?string
{
    if ($date === '') {
        return null;
    }

    $today = date('Y-m-d');
    $minDate = date('Y-m-d', strtotime('-120 years'));
    $maxDate = date('Y-m-d', strtotime('-14 years'));

    if ($date > $today || $date < $minDate || $date > $maxDate) {
        return null;
    }

    return $date;
}

function validateProfileValue(string $field, mixed $value): array
{
    switch ($field) {
        case 'telefono':
            $value = trim((string) $value);
            if ($value === '') {
                return [false, 'El telefono es obligatorio.'];
            }
            return [true, $value];

        case 'nombre':
        case 'apellido':
            $value = mb_convert_case(trim((string) $value), MB_CASE_TITLE, 'UTF-8');
            if ($value === '') {
                return [false, 'Este campo es obligatorio.'];
            }
            return [true, $value];

        case 'genero':
            $value = trim((string) $value);
            if (!in_array($value, ['Masculino', 'Femenino', 'Otro'], true)) {
                return [false, 'Genero no valido.'];
            }
            return [true, $value];

        case 'fecha_nacimiento':
            $normalized = normalizeProfileDate(trim((string) $value));
            if ($normalized === null) {
                return [false, 'Fecha de nacimiento no valida.'];
            }
            return [true, $normalized];

        case 'altura':
            $value = (float) $value;
            if ($value < 50 || $value > 300) {
                return [false, 'La altura debe estar entre 50 y 300 cm.'];
            }
            return [true, $value];

        case 'peso':
            $value = (float) $value;
            if ($value < 30 || $value > 500) {
                return [false, 'El peso debe estar entre 30 y 500 kg.'];
            }
            return [true, $value];

        case 'quiere_newsletter':
        case 'bloqueado':
            return [true, !empty($value) ? 1 : 0];

        case 'correo':
            $value = trim((string) $value);
            if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                return [false, 'Email no valido.'];
            }
            return [true, $value];

        case 'role':
            $value = trim((string) $value);
            if (!in_array($value, ['user', 'manager', 'admin'], true)) {
                return [false, 'Rol no valido.'];
            }
            return [true, $value];
    }

    return [true, $value];
}

function bindParamsByReference(mysqli_stmt $stmt, string $types, array &$params): bool
{
    $bindArgs = [$types];

    foreach ($params as $index => &$value) {
        $bindArgs[] = &$params[$index];
    }
    unset($value);

    return call_user_func_array([$stmt, 'bind_param'], $bindArgs);
}

function dbUpdateContext(mysqli $conn): array
{
    $context = [
        'db_name' => null,
        'db_user' => null,
    ];

    $result = $conn->query("SELECT DATABASE() AS db_name, CURRENT_USER() AS db_user");
    if ($result instanceof mysqli_result) {
        $row = $result->fetch_assoc() ?: [];
        $context['db_name'] = $row['db_name'] ?? null;
        $context['db_user'] = $row['db_user'] ?? null;
        $result->close();
    }

    return $context;
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

verifyCsrf();

$sessionUserId = (int) $_SESSION['user_id'];
$sessionRole = (string) ($_SESSION['role'] ?? '');
$isAdmin = $sessionRole === 'admin';
$canManageUsers = in_array($sessionRole, ['admin', 'manager'], true);

if (empty($_POST) && str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
    $input = json_decode(file_get_contents('php://input'), true);
    $_POST = is_array($input) ? $input : [];
}

$userId = isset($_POST['user_id']) ? (int) $_POST['user_id'] : 0;
if ($userId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Usuario no especificado']);
    exit();
}

if ($userId !== $sessionUserId && !$canManageUsers) {
    http_response_code(403);
    echo json_encode(['error' => 'No tienes permiso para modificar este usuario']);
    exit();
}

if (isset($_POST['correo']) && !$canManageUsers) {
    http_response_code(400);
    echo json_encode(['error' => 'El cambio de correo requiere verificacion por codigo.']);
    exit();
}

if (isset($_FILES['foto_path']) && $_FILES['foto_path']['name']) {
    $correo = null;
    $currentPhoto = null;
    $uploadDir = __DIR__ . '/../uploads/';

    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
        http_response_code(500);
        echo json_encode(['error' => 'No se pudo preparar la carpeta de subida.']);
        exit();
    }

    $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($_FILES['foto_path']['tmp_name']);
    if (!in_array($mimeType, $allowedMimes, true)) {
        http_response_code(400);
        echo json_encode(['error' => 'Tipo de archivo no permitido']);
        exit();
    }

    $ext = strtolower(pathinfo($_FILES['foto_path']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts, true)) {
        http_response_code(400);
        echo json_encode(['error' => 'Extension de archivo no permitida']);
        exit();
    }

    $stmt = $conn->prepare("SELECT correo, foto_path FROM usuarios WHERE id_usuario = ?");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $stmt->bind_result($correo, $currentPhoto);
    $fetched = $stmt->fetch();
    $stmt->close();

    if (!$fetched || !$correo) {
        http_response_code(404);
        echo json_encode(['error' => 'Usuario no encontrado']);
        exit();
    }

    $safeEmail = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $correo);
    $fileName = "assets/uploads/{$safeEmail}.{$ext}";
    $filePath = __DIR__ . '/../../' . $fileName;

    if (!move_uploaded_file($_FILES['foto_path']['tmp_name'], $filePath)) {
        http_response_code(500);
        echo json_encode(['error' => 'Error al subir la foto']);
        exit();
    }

    if ($currentPhoto && $currentPhoto !== $fileName) {
        $currentPhotoPath = __DIR__ . '/../../' . ltrim($currentPhoto, '/\\');
        if (is_file($currentPhotoPath)) {
            unlink($currentPhotoPath);
        }
    }

    $stmt = $conn->prepare("UPDATE usuarios SET foto_path = ? WHERE id_usuario = ?");
    $stmt->bind_param('si', $fileName, $userId);
    $stmt->execute();
    $stmt->close();

    echo json_encode(['success' => true, 'path' => $fileName]);
    exit();
}

if (!empty($_POST['new_password'])) {
    $newPassword = (string) $_POST['new_password'];
    if (mb_strlen($newPassword) < 8) {
        http_response_code(400);
        echo json_encode(['error' => 'La contrasena debe tener al menos 8 caracteres.']);
        exit();
    }

    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE usuarios SET password_hash = ? WHERE id_usuario = ?");
    $stmt->bind_param('si', $hashedPassword, $userId);
    $stmt->execute();
    $stmt->close();
}

$allowedFields = ['telefono', 'nombre', 'apellido', 'genero', 'fecha_nacimiento', 'altura', 'peso', 'quiere_newsletter'];
if ($canManageUsers) {
    $allowedFields[] = 'correo';
}
if ($isAdmin) {
    $allowedFields[] = 'role';
    $allowedFields[] = 'bloqueado';
}

$fields = [];
$params = [];
$types = '';

foreach ($allowedFields as $field) {
    if (!array_key_exists($field, $_POST)) {
        continue;
    }

    [$isValid, $normalized] = validateProfileValue($field, $_POST[$field]);
    if (!$isValid) {
        http_response_code(400);
        echo json_encode(['error' => $normalized]);
        exit();
    }

    $fields[] = "{$field} = ?";
    if ($field === 'quiere_newsletter' || $field === 'bloqueado') {
        $types .= 'i';
    } elseif ($field === 'altura' || $field === 'peso') {
        $types .= 'd';
    } else {
        $types .= 's';
    }
    $params[] = $normalized;
}

if (!empty($fields)) {
    $types .= 'i';
    $params[] = $userId;

    $sql = "UPDATE usuarios SET " . implode(', ', $fields) . " WHERE id_usuario = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        http_response_code(500);
        echo json_encode(['error' => 'Error al preparar la consulta']);
        exit();
    }

    if (!bindParamsByReference($stmt, $types, $params)) {
        appLog('profile', 'Error al enlazar parametros de actualizacion', [
            'user_id' => $userId,
            'fields' => implode(',', $fields),
            'types' => $types,
            'error' => $stmt->error,
        ] + dbUpdateContext($conn));
        http_response_code(500);
        echo json_encode(['error' => 'Error al preparar los datos para guardar']);
        exit();
    }

    if (!$stmt->execute()) {
        appLog('profile', 'Error al ejecutar actualizacion de usuario', [
            'user_id' => $userId,
            'fields' => implode(',', $fields),
            'error' => $stmt->error,
        ] + dbUpdateContext($conn));
        http_response_code(500);
        echo json_encode(['error' => 'Error al ejecutar la consulta']);
        exit();
    }
    $affectedRows = $stmt->affected_rows;
    $stmt->close();

    appLog('profile', 'Actualizacion de usuario ejecutada', [
        'user_id' => $userId,
        'fields' => implode(',', $fields),
        'affected_rows' => $affectedRows,
    ] + dbUpdateContext($conn));
}

echo json_encode([
    'success' => true,
    'updated_fields' => $fields ?? [],
    'affected_rows' => $affectedRows ?? 0,
]);
$conn->close();
?>
