<?php
// Incluimos la conexión
require 'connection.php';

// Check if Content-Type is JSON
if (empty($_POST) && str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
    $input = json_decode(file_get_contents('php://input'), true);
    $_POST = $input ?? [];
}

$userId = $_POST['user_id'] ?? null;
if (!$userId) {
    http_response_code(400);
    echo json_encode(['error' => 'Usuario no especificado']);
    exit();
}

// -------------------- FOTO --------------------
if (isset($_FILES['foto_path']) && $_FILES['foto_path']['name']) {
    $uploadDir = __DIR__ . '/../../uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $fileName = 'uploads/' . uniqid() . '_' . basename($_FILES['foto_path']['name']);
    $filePath = __DIR__ . '/../../' . $fileName;

    // Obtener foto actual
    $stmt = $conn->prepare("SELECT foto_path FROM usuarios WHERE id_usuario=?");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $stmt->bind_result($currentPhoto);
    $stmt->fetch();
    $stmt->close();

    if ($currentPhoto && file_exists(__DIR__ . '/../../' . $currentPhoto)) {
        unlink(__DIR__ . '/../../' . $currentPhoto);
    }

    if (move_uploaded_file($_FILES['foto_path']['tmp_name'], $filePath)) {
        $stmt = $conn->prepare("UPDATE usuarios SET foto_path=? WHERE id_usuario=?");
        $stmt->bind_param('si', $fileName, $userId);
        $stmt->execute();
        $stmt->close();
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error al subir la foto']);
        exit();
    }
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
$allowedFields = [
    'correo', 'telefono', 'nombre', 'apellido', 'genero',
    'fecha_nacimiento', 'altura', 'peso', 'role', 'quiere_newsletter', 'bloqueado'
];

$fields = [];
$params = [];
$types = '';

foreach ($allowedFields as $field) {
    if (isset($_POST[$field])) {
        $fields[] = "$field=?";
        $value = $_POST[$field];
        // Convert checkbox
        if ($field === 'quiere_newsletter' || $field === 'bloqueado') {
            $value = $value ? 1 : 0;
        }
        // Convert numeric
        if ($field === 'altura' || $field === 'peso') {
            $value = floatval($value);
            $types .= 'd';
        } else {
            $types .= 's';
        }
        $params[] = $value;
    }
}

// Log SQL errors
if (!empty($fields)) {
    $types .= 'i'; // para user_id
    $params[] = $userId;

    $sql = "UPDATE usuarios SET " . implode(', ', $fields) . " WHERE id_usuario=?";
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
