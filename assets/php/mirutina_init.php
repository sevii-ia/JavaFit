<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/connection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userId = (int) $_SESSION['user_id'];
$rutina = null;
$routineId = isset($_GET['id']) ? max(0, (int)$_GET['id']) : 0;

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
               u.fecha_nacimiento,
               (SELECT COUNT(*) FROM rutina_dias rd WHERE rd.id_rutina = r.id_rutina) AS num_dias
        FROM rutinas r
        JOIN tipos_cuerpo tc ON tc.id_tipo_cuerpo = r.id_tipo_cuerpo
        LEFT JOIN rutina_objetivos ro ON ro.id_rutina = r.id_rutina
        LEFT JOIN objetivos o ON o.id_objetivo = ro.id_objetivo
        JOIN usuarios u ON u.id_usuario = r.id_usuario
        WHERE r.id_usuario = ?
          AND (? = 0 OR r.id_rutina = ?)
        ORDER BY r.actualizado_en DESC
        LIMIT 1
    ");
    if ($stmt) {
        $stmt->bind_param('iii', $userId, $routineId, $routineId);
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

$cuerpoSlugMap = [
    'Delgado'  => 'slim',
    'Promedio' => 'average',
    'Grande'   => 'large',
    'Pesado'   => 'heavy',
];
$metaSlugMap = [
    'Perder peso'       => 'weight-loss',
    'Ganar musculo'     => 'muscle-gain',
    'Definir tu cuerpo' => 'body-definition',
    'Definir cuerpo'    => 'body-definition',
];

$bodyTypeSlug = $cuerpoSlugMap[$rutina['tipo_cuerpo'] ?? ''] ?? '';
$goalSlug     = $metaSlugMap[$rutina['meta'] ?? ''] ?? '';
$generoSlug   = ($rutina['genero'] ?? '') === 'Femenino' ? 'female' : 'male';
$numDias      = (int) ($rutina['num_dias'] ?? 0);
if ($numDias < 3 || $numDias > 6)
    $numDias = 3;

$edad = $rutina['edad'] ?? '';
if (empty($edad) && !empty($rutina['fecha_nacimiento'])) {
    $age = (new DateTime)->diff(new DateTime($rutina['fecha_nacimiento']))->y;
    if ($age < 30)      $edad = '18-29';
    elseif ($age < 40)  $edad = '30-39';
    elseif ($age < 50)  $edad = '40-49';
    else                $edad = '50+';
}
if (empty($edad))
    $edad = '18-29';

$hasRoutine = $rutina && $bodyTypeSlug && $goalSlug;
