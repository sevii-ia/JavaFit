<?php
require_once 'assets/php/connection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userId = (int) $_SESSION['user_id'];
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
               u.fecha_nacimiento,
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
    error_log('Error al cargar rutina: ' . $e->getMessage());
}

// Mapa de tipos de cuerpo y objetivos a slugs amigables para JS/CSS
$cuerpoSlugMap = [
    'Delgado' => 'slim',
    'Promedio' => 'average',
    'Grande' => 'large',
    'Pesado' => 'heavy',
];
$metaSlugMap = [
    'Perder peso' => 'weight-loss',
    'Ganar musculo' => 'muscle-gain',
    'Ganar músculo' => 'muscle-gain',
    'Definir tu cuerpo' => 'body-definition',
    'Definir cuerpo' => 'body-definition',
];

$bodyTypeSlug = $cuerpoSlugMap[$rutina['tipo_cuerpo'] ?? ''] ?? '';
$goalSlug = $metaSlugMap[$rutina['meta'] ?? ''] ?? '';
$generoSlug = ($rutina['genero'] ?? '') === 'Femenino' ? 'female' : 'male';
$numDias = (int) ($rutina['num_dias'] ?? 0);
if ($numDias < 3 || $numDias > 6)
    $numDias = 3;

// Usar la edad guardada; si no, intentar auto-detectar a partir de fecha_nacimiento
$edad = $rutina['edad'] ?? '';
if (empty($edad) && !empty($rutina['fecha_nacimiento'])) {
    $age = (new DateTime)->diff(new DateTime($rutina['fecha_nacimiento']))->y;
    if ($age < 30)
        $edad = '18-29';
    elseif ($age < 40)
        $edad = '30-39';
    elseif ($age < 50)
        $edad = '40-49';
    else
        $edad = '50+';
}
if (empty($edad))
    $edad = '18-29';

$hasRoutine = $rutina && $bodyTypeSlug && $goalSlug;
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Rutina - JavaFit</title>

    <meta name="description" content="Consulta tu rutina de entrenamiento personalizada en JavaFit y sigue tu plan adaptado a tus objetivos y características físicas.">
    <meta name="robots" content="noindex, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">

    <meta property="og:type" content="website">
    <meta property="og:title" content="Mi Rutina - JavaFit">
    <meta property="og:description" content="Consulta tu rutina de entrenamiento personalizada en JavaFit y sigue tu plan adaptado a tus objetivos y características físicas.">
    <meta property="og:image" content="assets/img/rutina/meta/ganar-musculo.webp">
    <meta property="og:locale" content="es_ES">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/rutina.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main data-gender="<?= $generoSlug ?>">

        <?php if ($hasRoutine): ?>
            <article class="routine-result" data-view="true" data-age="<?= htmlspecialchars($edad) ?>"
                data-gender="<?= $generoSlug ?>" data-days="<?= $numDias ?>"
                data-body-type="<?= htmlspecialchars($bodyTypeSlug) ?>" data-goal="<?= htmlspecialchars($goalSlug) ?>">
                <div class="routine-loading">
                    <p>Cargando tu rutina&hellip;</p>
                </div>
            </article>
        <?php else: ?>
            <div class="routine-empty-state"
                style="padding:100px 10%;text-align:center;display:flex;flex-direction:column;align-items:center;gap:24px;">
                <p style="color:#94a3b8;font-size:1.2rem;font-family:sans-serif;">Todavía no tienes ninguna rutina guardada.
                </p>
                <a href="rutina.php" class="restart-btn"
                    style="display:inline-block;padding:14px 40px;background:#6366f1;color:#fff;border-radius:6px;font-weight:700;font-family:sans-serif;">Crear
                    mi rutina</a>
            </div>
        <?php endif; ?>

    </main>

    <?php include 'footer.php'; ?>
    <script src="assets/js/rutina.js"></script>
</body>

</html>