<?php
/* Author: Vsevolod Zyabkin */
require 'connection.php';

// Tiene que ser admin o el mismo usuario para modificar datos
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

verifyCsrf();

$sessionUserId = (int)$_SESSION['user_id'];
$isAdmin = ($_SESSION['role'] ?? '') === 'admin';

if (empty($_POST) && str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
    $input = json_decode(file_get_contents('php://input'), true);
    $_POST = $input ?? [];
}

$userId = isset($_POST['user_id']) ? (int)$_POST['user_id'] : null;
if (!$userId) {
    http_response_code(400);
    echo json_encode(['error' => 'Usuario no especificado']);
    exit();
}

// Solo se puede editar los datos propios a menos que sea admin
if ($userId !== $sessionUserId && !$isAdmin) {
    http_response_code(403);
    echo json_encode(['error' => 'No tienes permiso para modificar este usuario']);
    exit();
}

if (isset($_POST['correo']) && !$isAdmin) {
    http_response_code(400);
    echo json_encode(['error' => 'El cambio de correo requiere verificaciГіn por cГіdigo.']);
    exit();
}

// -------------------- FOTO --------------------
if (isset($_FILES['foto_path']) && $_FILES['foto_path']['name']) {
    $uploadDir = __DIR__ . '/../../assets/uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    // Validar extensión también por seguridad, aunque MIME es más confiable
    $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $allowedExts  = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    $finfo    = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($_FILES['foto_path']['tmp_name']);

    if (!in_array($mimeType, $allowedMimes, true)) {
        http_response_code(400);
        echo json_encode(['error' => 'Tipo de archivo no permitido']);
        exit();
    }

    $ext = strtolower(pathinfo($_FILES['foto_path']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts, true)) {
        http_response_code(400);
        echo json_encode(['error' => 'Extensión de archivo no permitida']);
        exit();
    }

    // Esto es necesario para nombrar el archivo y eliminar la foto anterior si existe
    $stmt = $conn->prepare("SELECT correo, foto_path FROM usuarios WHERE id_usuario=?");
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
    $fileName  = "assets/uploads/{$safeEmail}.{$ext}";
    $filePath  = __DIR__ . '/../../' . $fileName;

    // Esto evita que el usuario pierda su foto actual si hay un error al subir la nueva
    if (move_uploaded_file($_FILES['foto_path']['tmp_name'], $filePath)) {
        if ($currentPhoto && $currentPhoto !== $fileName && file_exists(__DIR__ . '/../../' . $currentPhoto)) {
            unlink(__DIR__ . '/../../' . $currentPhoto);
        }

        $stmt = $conn->prepare("UPDATE usuarios SET foto_path=? WHERE id_usuario=?");
        $stmt->bind_param('si', $fileName, $userId);
        $stmt->execute();
        $stmt->close();

        echo json_encode(['success' => true, 'path' => $fileName]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error al subir la foto']);
    }
    exit();
}

// -------------------- PASSWORD --------------------
if (!empty($_POST['new_password'])) {
    $hashedPassword = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE usuarios SET password_hash=? WHERE id_usuario=?");
    $stmt->bind_param('si', $hashedPassword, $userId);
    $stmt->execute();
    $stmt->close();
}

// -------------------- CAMPOS NORMALES --------------------
// Usuarios normales no pueden cambiar role o bloqueado — solo admins pueden
$allowedFields = ['telefono', 'nombre', 'apellido', 'genero', 'fecha_nacimiento', 'altura', 'peso', 'quiere_newsletter'];
if ($isAdmin) {
    $allowedFields[] = 'correo';
    $allowedFields[] = 'role';
    $allowedFields[] = 'bloqueado';
}

$fields = [];
$params = [];
$types  = '';

foreach ($allowedFields as $field) {
    if (isset($_POST[$field])) {
        $fields[] = "$field=?";
        $value = $_POST[$field];
        if ($field === 'quiere_newsletter' || $field === 'bloqueado') {
            $value  = $value ? 1 : 0;
            $types .= 'i';
        } elseif ($field === 'altura' || $field === 'peso') {
            $value  = floatval($value);
            $types .= 'd';
        } else {
            $types .= 's';
        }
        $params[] = $value;
    }
}

if (!empty($fields)) {
    $types   .= 'i';
    $params[] = $userId;

    $sql  = "UPDATE usuarios SET " . implode(', ', $fields) . " WHERE id_usuario=?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        http_response_code(500);
        echo json_encode(['error' => 'Error al preparar la consulta']);
        exit();
    }
    $stmt->bind_param($types, ...$params);
    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['error' => 'Error al ejecutar la consulta']);
        exit();
    }
    $stmt->close();
}

echo json_encode(['success' => true]);
$conn->close();
?>
