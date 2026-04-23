<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/connection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['user_id'];
$sql = "SELECT id_usuario FROM usuarios WHERE id_usuario = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        session_unset();
        session_destroy();
        header('Location: login.php?error=user_deleted');
        exit();
    }
    $stmt->close();
} else {
    echo 'Error: No se pudo preparar la consulta.';
    exit();
}

$sql = "SELECT nombre, apellido, correo, telefono, fecha_nacimiento, peso, altura, quiere_newsletter, foto_path, bloqueado, genero FROM usuarios WHERE id_usuario = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $userData = $result->fetch_assoc();
    } else {
        header('Location: login.php');
        exit();
    }
    $stmt->close();
} else {
    exit();
}

$rutina = null;
try {
    $col = $conn->query("SHOW COLUMNS FROM rutinas LIKE 'edad'");
    if ($col && $col->num_rows === 0) {
        $conn->query("ALTER TABLE rutinas ADD COLUMN edad VARCHAR(10) NULL");
    }
    $stmt = $conn->prepare("
        SELECT r.id_rutina, r.edad, r.actualizado_en,
               tc.nombre AS tipo_cuerpo,
               o.nombre  AS meta,
               u.genero,
               (SELECT COUNT(*) FROM rutina_dias rd WHERE rd.id_rutina = r.id_rutina) AS num_dias
        FROM rutinas r
        JOIN tipos_cuerpo tc ON tc.id_tipo_cuerpo = r.id_tipo_cuerpo
        LEFT JOIN rutina_objetivos ro ON ro.id_rutina = r.id_rutina
        LEFT JOIN objetivos o ON o.id_objetivo = ro.id_objetivo
        JOIN usuarios u ON u.id_usuario = r.id_usuario
        WHERE r.id_usuario = ?
        ORDER BY r.actualizado_en DESC
        LIMIT 1
    ");
    if ($stmt) {
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 1) {
            $rutina = $result->fetch_assoc();
        }
        $stmt->close();
    }
} catch (Throwable $e) {
    appLog('rutina', 'Error al cargar rutina', ['error' => $e->getMessage()]);
}
