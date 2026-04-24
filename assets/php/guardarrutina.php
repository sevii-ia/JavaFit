<?php
/* Author: Vsevolod Zyabkin */
require 'connection.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Metodo no permitido']);
    exit();
}

verifyCsrf();

$stmt = $conn->prepare("
    SELECT p.id_plan, p.nombre, p.max_rutinas, p.acceso_ejercicios, s.fecha_fin
    FROM suscripciones s
    JOIN planes p ON p.id_plan = s.id_plan
    WHERE s.id_usuario = ? AND s.estado = 'activo'
    ORDER BY s.creado_en DESC, s.id_suscripcion DESC
    LIMIT 1
");
$userId = (int)$_SESSION['user_id'];
$stmt->bind_param('i', $userId);
$stmt->execute();
$activePlan = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$activePlan) {
    http_response_code(403);
    echo json_encode(['error' => 'Necesitas un plan para guardar rutinas', 'upgrade' => true]);
    exit();
}

$_SESSION['id_plan'] = (int)$activePlan['id_plan'];
$_SESSION['plan_nombre'] = $activePlan['nombre'];
$_SESSION['plan_max_rutinas'] = $activePlan['max_rutinas'] !== null ? (int)$activePlan['max_rutinas'] : null;
$_SESSION['plan_ejercicios'] = $activePlan['acceso_ejercicios'];
$_SESSION['plan_fecha_fin'] = $activePlan['fecha_fin'];

$input      = json_decode(file_get_contents('php://input'), true);
$edad       = $input['edad']        ?? '';
$tipoCuerpo = $input['tipo_cuerpo'] ?? '';
$meta       = $input['meta']        ?? '';
$dias       = (int)($input['dias']  ?? 0);

$validCuerpos = ['slim', 'average', 'large', 'heavy'];
$validMetas   = ['weight-loss', 'muscle-gain', 'body-definition'];
$validDias    = [3, 4, 5, 6];

if (
    !in_array($tipoCuerpo, $validCuerpos, true) ||
    !in_array($meta, $validMetas, true) ||
    !in_array($dias, $validDias, true)
) {
    http_response_code(400);
    echo json_encode(['error' => 'Datos invalidos']);
    exit();
}

$cuerpoMap = ['slim' => 1, 'average' => 2, 'large' => 3, 'heavy' => 4];
$metaMap   = ['weight-loss' => 1, 'muscle-gain' => 2, 'body-definition' => 3];

$diasMap = [
    3 => [1, 3, 5],
    4 => [1, 2, 4, 5],
    5 => [1, 2, 3, 4, 5],
    6 => [1, 2, 3, 4, 5, 6],
];

$gruposMap = [
    'weight-loss'     => [1, 4, 5, 7],
    'muscle-gain'     => [3, 4, 5, 6, 8],
    'body-definition' => [1, 3, 4, 6, 7, 8],
];

$idTipoCuerpo = $cuerpoMap[$tipoCuerpo];
$idObjetivo   = $metaMap[$meta];

$col = $conn->query("SHOW COLUMNS FROM rutinas LIKE 'edad'");
if ($col && $col->num_rows === 0) {
    $conn->query("ALTER TABLE rutinas ADD COLUMN edad VARCHAR(10) NULL");
}

$maxRutinas = $activePlan['max_rutinas'] !== null ? (int)$activePlan['max_rutinas'] : null;
if ($maxRutinas !== null) {
    $cnt = $conn->prepare("SELECT COUNT(*) AS c FROM rutinas WHERE id_usuario = ?");
    $cnt->bind_param('i', $userId);
    $cnt->execute();
    $numRutinas = (int)$cnt->get_result()->fetch_assoc()['c'];
    $cnt->close();

    if ($numRutinas >= $maxRutinas) {
        http_response_code(403);
        echo json_encode(['error' => 'Has alcanzado el limite de rutinas de tu plan', 'upgrade' => true]);
        exit();
    }
}

$stmt = $conn->prepare("INSERT INTO rutinas (id_usuario, id_tipo_cuerpo, edad) VALUES (?, ?, ?)");
$stmt->bind_param('iis', $userId, $idTipoCuerpo, $edad);
$stmt->execute();
$idRutina = (int)$conn->insert_id;
$stmt->close();

$stmt = $conn->prepare("INSERT INTO rutina_objetivos (id_rutina, id_objetivo) VALUES (?, ?)");
$stmt->bind_param('ii', $idRutina, $idObjetivo);
$stmt->execute();
$stmt->close();

$stmt = $conn->prepare("INSERT INTO rutina_dias (id_rutina, id_dia) VALUES (?, ?)");
foreach ($diasMap[$dias] as $idDia) {
    $stmt->bind_param('ii', $idRutina, $idDia);
    $stmt->execute();
}
$stmt->close();

$stmt = $conn->prepare("INSERT INTO rutina_grupos_musculares (id_rutina, id_grupo_muscular) VALUES (?, ?)");
foreach ($gruposMap[$meta] as $idGrupo) {
    $stmt->bind_param('ii', $idRutina, $idGrupo);
    $stmt->execute();
}
$stmt->close();

echo json_encode(['success' => true, 'id_rutina' => $idRutina]);
$conn->close();
