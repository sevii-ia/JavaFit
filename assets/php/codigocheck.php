<?php
header('Content-Type: text/plain; charset=UTF-8');

// Incluimos la conexión
require_once __DIR__ . '/connection.php';

if (!isset($_POST['correo'], $_POST['codigo'])) {
    echo 'Datos incompletos.';
    exit;
}

$correo = trim($_POST['correo']);
$codigo = trim($_POST['codigo']);

if ($correo === '' || $codigo === '') {
    echo 'Datos incompletos.';
    exit;
}

// Verificar el código en la base de datos
$stmt = $conn->prepare("SELECT 1 FROM usuarios WHERE correo = ? AND codigo = ? LIMIT 1");
$stmt->bind_param('si', $correo, $codigo);

// Verificar si la ejecución fue exitosa
if (!$stmt->execute()) {
    error_log("Error executing query: " . $stmt->error);
    echo 'Error en la consulta.';
    exit;
}

$stmt->store_result();

if ($stmt->num_rows === 1) {
    exit;
} else {
    echo 'INVALID';
}

$stmt->close();
$conn->close();
?>