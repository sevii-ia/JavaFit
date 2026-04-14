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
    echo json_encode(['error' => 'Método no permitido']);
    exit();
}

verifyCsrf();

// Revisar plan: si no tienen plan, error 403 con mensaje "Necesitas un plan para guardar rutinas" y upgrade=true
if (empty($_SESSION['plan_nombre'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Necesitas un plan para guardar rutinas', 'upgrade' => true]);
    exit();
}

$input      = json_decode(file_get_contents('php://input'), true);
$edad       = $input['edad']        ?? '';
$tipoCuerpo = $input['tipo_cuerpo'] ?? '';
$meta       = $input['meta']        ?? '';
$dias       = (int)($input['dias']  ?? 0);

$validCuerpos = ['slim', 'average', 'large', 'heavy'];
$validMetas   = ['weight-loss', 'muscle-gain', 'body-definition'];
$validDias    = [3, 4, 5, 6];

if (!in_array($tipoCuerpo, $validCuerpos, true) ||
    !in_array($meta, $validMetas, true) ||
    !in_array($dias, $validDias, true)) {
    http_response_code(400);
    echo json_encode(['error' => 'Datos inválidos']);
    exit();
}

// Mapa tipo de cuerpo → ID (1=slim, 2=average, 3=large, 4=heavy)
$cuerpoMap = ['slim' => 1, 'average' => 2, 'large' => 3, 'heavy' => 4];
$metaMap   = ['weight-loss' => 1, 'muscle-gain' => 2, 'body-definition' => 3];

// Mapa cantidad de días → IDs de días (1=Lun, 2=Mar, 3=Mié, 4=Jue, 5=Vie, 6=Sáb)
$diasMap = [
    3 => [1, 3, 5],         // Lun, Mié, Vie
    4 => [1, 2, 4, 5],      // Lun, Mar, Jue, Vie
    5 => [1, 2, 3, 4, 5],   // Lun a Vie
    6 => [1, 2, 3, 4, 5, 6] // Lun a Sáb
];

// Mapa objetivo → IDs de grupos musculares (1=Abdomen, 2=Antebrazo, 3=Bíceps, 4=Cuádriceps, 5=Gemelos, 6=Hombros, 7=Oblicuos, 8=Tríceps)
$gruposMap = [
    'weight-loss'    => [1, 4, 5, 7],       // Abdomen, Cuádriceps, Gemelos, Oblicuos
    'muscle-gain'    => [3, 4, 5, 6, 8],    // Bíceps, Cuádriceps, Gemelos, Hombros, Tríceps
    'body-definition'=> [1, 3, 4, 6, 7, 8], // Abdomen, Bíceps, Cuádriceps, Hombros, Oblicuos, Tríceps
];

$idTipoCuerpo = $cuerpoMap[$tipoCuerpo];
$idObjetivo   = $metaMap[$meta];
$userId       = (int)$_SESSION['user_id'];

// Add edad column if not present (runs once)
// Anadir columna edad si no existe (se ejecuta una vez)
$col = $conn->query("SHOW COLUMNS FROM rutinas LIKE 'edad'");
if ($col && $col->num_rows === 0) {
    $conn->query("ALTER TABLE rutinas ADD COLUMN edad VARCHAR(10) NULL");
}

// Verificar si el usuario ya tiene una rutina
$stmt = $conn->prepare("SELECT id_rutina FROM rutinas WHERE id_usuario = ? ORDER BY actualizado_en DESC LIMIT 1");
$stmt->bind_param('i', $userId);
$stmt->execute();
$result   = $stmt->get_result();
$existing = $result->fetch_assoc();
$stmt->close();

// Solo aplicar límite de rutinas en nuevas inserciones (null = ilimitado)
$maxRutinas = $_SESSION['plan_max_rutinas'] ?? null;
if (!$existing && $maxRutinas !== null) {
    $cnt = $conn->prepare("SELECT COUNT(*) AS c FROM rutinas WHERE id_usuario = ?");
    $cnt->bind_param('i', $userId);
    $cnt->execute();
    $numRutinas = (int)$cnt->get_result()->fetch_assoc()['c'];
    $cnt->close();
    if ($numRutinas >= $maxRutinas) {
        http_response_code(403);
        echo json_encode(['error' => 'Has alcanzado el límite de rutinas de tu plan', 'upgrade' => true]);
        exit();
    }
}

if ($existing) {
    $idRutina = (int)$existing['id_rutina'];

    $stmt = $conn->prepare("UPDATE rutinas SET id_tipo_cuerpo = ?, edad = ? WHERE id_rutina = ?");
    $stmt->bind_param('isi', $idTipoCuerpo, $edad, $idRutina);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM rutina_objetivos WHERE id_rutina = ?");
    $stmt->bind_param('i', $idRutina);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM rutina_dias WHERE id_rutina = ?");
    $stmt->bind_param('i', $idRutina);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM rutina_grupos_musculares WHERE id_rutina = ?");
    $stmt->bind_param('i', $idRutina);
    $stmt->execute();
    $stmt->close();
} else {
    $stmt = $conn->prepare("INSERT INTO rutinas (id_usuario, id_tipo_cuerpo, edad) VALUES (?, ?, ?)");
    $stmt->bind_param('iis', $userId, $idTipoCuerpo, $edad);
    $stmt->execute();
    $idRutina = (int)$conn->insert_id;
    $stmt->close();
}

// Insertar objetivo
$stmt = $conn->prepare("INSERT INTO rutina_objetivos (id_rutina, id_objetivo) VALUES (?, ?)");
$stmt->bind_param('ii', $idRutina, $idObjetivo);
$stmt->execute();
$stmt->close();

// Insertar días de entrenamiento
$stmt = $conn->prepare("INSERT INTO rutina_dias (id_rutina, id_dia) VALUES (?, ?)");
foreach ($diasMap[$dias] as $idDia) {
    $stmt->bind_param('ii', $idRutina, $idDia);
    $stmt->execute();
}
$stmt->close();

// Insertar grupos musculares
$stmt = $conn->prepare("INSERT INTO rutina_grupos_musculares (id_rutina, id_grupo_muscular) VALUES (?, ?)");
foreach ($gruposMap[$meta] as $idGrupo) {
    $stmt->bind_param('ii', $idRutina, $idGrupo);
    $stmt->execute();
}
$stmt->close();

echo json_encode(['success' => true]);
$conn->close();
?>
