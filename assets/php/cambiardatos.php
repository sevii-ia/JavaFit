<?php
// Iniciar la sesión
session_start();

// Incluir la conexión a la base de datos
require_once 'connection.php';

// Verificar si el usuario está autenticado
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

// Obtener el ID del usuario desde la sesión
$userId = $_SESSION['user_id'];

// Obtener los datos de entrada
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['field']) || !isset($data['value'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Datos inválidos']);
    exit();
}

$field = $data['field'];
$value = $data['value'];

// Validar los campos permitidos
$allowedFields = ['correo', 'telefono', 'fecha_nacimiento', 'peso', 'altura', 'nombre', 'apellido'];
if (!in_array($field, $allowedFields)) {
    http_response_code(400);
    echo json_encode(['error' => 'Campo no permitido']);
    exit();
}

// Preparar la consulta SQL
$sql = "UPDATE usuarios SET $field = ? WHERE id_usuario = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param('si', $value, $userId);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error al actualizar los datos']);
    }

    $stmt->close();
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Error al preparar la consulta']);
}

$conn->close();
?>