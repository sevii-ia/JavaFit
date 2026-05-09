<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/connection.php';
$conn = appDbConnection();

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
$rutinas = [];
$routineCount = 0;
$routineLimit = null;
$routineLimitReached = false;
$activePlan = null;

$stmt = $conn->prepare("
    SELECT p.id_plan, p.nombre, p.max_rutinas, p.acceso_ejercicios, s.fecha_fin
    FROM suscripciones s
    JOIN planes p ON p.id_plan = s.id_plan
    WHERE s.id_usuario = ? AND s.estado = 'activo'
    ORDER BY s.creado_en DESC, s.id_suscripcion DESC
    LIMIT 1
");
if ($stmt) {
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $activePlan = $stmt->get_result()->fetch_assoc() ?: null;
    $stmt->close();

    $_SESSION['id_plan'] = $activePlan ? (int) $activePlan['id_plan'] : null;
    $_SESSION['plan_nombre'] = $activePlan ? $activePlan['nombre'] : null;
    $_SESSION['plan_max_rutinas'] = ($activePlan && $activePlan['max_rutinas'] !== null) ? (int) $activePlan['max_rutinas'] : null;
    $_SESSION['plan_ejercicios'] = $activePlan ? $activePlan['acceso_ejercicios'] : 'ninguno';
    $_SESSION['plan_fecha_fin'] = $activePlan ? $activePlan['fecha_fin'] : null;

    $routineLimit = ($activePlan && $activePlan['max_rutinas'] !== null) ? (int) $activePlan['max_rutinas'] : null;
}
try {
    $edadSelect = appRutinasHasEdadColumn($conn) ? 'r.edad' : "NULL AS edad";
    $stmt = $conn->prepare("
        SELECT r.id_rutina, {$edadSelect}, r.actualizado_en,
               tc.nombre AS tipo_cuerpo,
               o.nombre  AS meta,
               u.genero,
               u.fecha_nacimiento,
               (SELECT COUNT(*) FROM rutina_dias rd WHERE rd.id_rutina = r.id_rutina) AS num_dias
        FROM rutinas r
        JOIN tipos_cuerpo tc ON tc.id_tipo_cuerpo = r.id_tipo_cuerpo
        LEFT JOIN rutina_objetivos ro ON ro.id_rutina = r.id_rutina
        LEFT JOIN objetivos o ON o.id_objetivo = ro.id_objetivo
        JOIN usuarios u ON u.id_usuario = r.id_usuario
        WHERE r.id_usuario = ?
        ORDER BY r.actualizado_en DESC
    ");
    if ($stmt) {
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            if (empty($row['edad']) && !empty($row['fecha_nacimiento'])) {
                $age = (new DateTime())->diff(new DateTime($row['fecha_nacimiento']))->y;
                if ($age < 30) {
                    $row['edad'] = '18-29';
                } elseif ($age < 40) {
                    $row['edad'] = '30-39';
                } elseif ($age < 50) {
                    $row['edad'] = '40-49';
                } else {
                    $row['edad'] = '50+';
                }
            }
            $rutinas[] = $row;
        }
        $rutina = $rutinas[0] ?? null;
        $routineCount = count($rutinas);
        $routineLimitReached = $routineLimit !== null && $routineCount >= (int) $routineLimit;
        $stmt->close();
    }
} catch (Throwable $e) {
    appLog('rutina', 'Error al cargar rutina', ['error' => $e->getMessage()]);
}
