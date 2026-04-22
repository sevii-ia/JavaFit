<?php
require_once 'assets/php/connection.php';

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
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('profile.title') ?></title>

    <meta name="description" content="<?= t('profile.meta_desc') ?>">
    <meta name="robots" content="noindex, follow">
    <meta name="author" content="Vsevolod Zyabkin">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('profile.title') ?>">
    <meta property="og:description" content="<?= t('profile.meta_desc') ?>">
    <meta property="og:image" content="assets/img/favicon.ico">

    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/perfil.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <h1><?= t('profile.h1') ?></h1>
        <article data-user-id="<?php echo $userId; ?>">

            <!-- EMAIL -->
            <section>
                <p><?= t('profile.email') ?></p>
                <input type="email" name="correo" value="<?php echo htmlspecialchars($userData['correo'] ?? ''); ?>" readonly>
                <button type="button"><?= t('profile.edit') ?></button>
                <button type="button" hidden><?= t('profile.save') ?></button>
                <button type="button" hidden><?= t('profile.cancel') ?></button>
            </section>

            <!-- CONTRASEÑA -->
            <section>
                <p><?= t('profile.password') ?></p>
                <output>••••••••</output>
                <button type="button" onclick="location.href='changepassword.php'"><?= t('profile.edit') ?></button>
            </section>

            <!-- TELÉFONO -->
            <section>
                <p><?= t('profile.phone') ?></p>
                <input type="tel" name="telefono" value="<?php echo htmlspecialchars($userData['telefono'] ?? ''); ?>" readonly>
                <button type="button"><?= t('profile.edit') ?></button>
                <button type="button" hidden><?= t('profile.save') ?></button>
                <button type="button" hidden><?= t('profile.cancel') ?></button>
            </section>

            <!-- NOMBRE -->
            <section>
                <p><?= t('profile.name') ?></p>
                <input type="text" name="nombre" value="<?php echo htmlspecialchars($userData['nombre'] ?? ''); ?>" readonly>
                <button type="button"><?= t('profile.edit') ?></button>
                <button type="button" hidden><?= t('profile.save') ?></button>
                <button type="button" hidden><?= t('profile.cancel') ?></button>
            </section>

            <!-- APELLIDO -->
            <section>
                <p><?= t('profile.lastname') ?></p>
                <input type="text" name="apellido" value="<?php echo htmlspecialchars($userData['apellido'] ?? ''); ?>" readonly>
                <button type="button"><?= t('profile.edit') ?></button>
                <button type="button" hidden><?= t('profile.save') ?></button>
                <button type="button" hidden><?= t('profile.cancel') ?></button>
            </section>

            <!-- GENERO -->
            <section>
                <p><?= t('profile.gender') ?></p>
                <select name="genero" disabled>
                    <option value="Masculino" <?php echo ($userData['genero'] === 'Masculino') ? 'selected' : ''; ?>><?= t('profile.gender_male') ?></option>
                    <option value="Femenino" <?php echo ($userData['genero'] === 'Femenino') ? 'selected' : ''; ?>><?= t('profile.gender_female') ?></option>
                    <option value="Otro" <?php echo ($userData['genero'] === 'Otro') ? 'selected' : ''; ?>><?= t('profile.gender_other') ?></option>
                </select>
                <button type="button"><?= t('profile.edit') ?></button>
                <button type="button" hidden><?= t('profile.save') ?></button>
                <button type="button" hidden><?= t('profile.cancel') ?></button>
            </section>

            <!-- FECHA DE NACIMIENTO -->
            <section>
                <p><?= t('profile.birthdate') ?></p>
                <input type="date" name="fecha_nacimiento" value="<?php echo htmlspecialchars($userData['fecha_nacimiento'] ?? ''); ?>" readonly>
                <button type="button"><?= t('profile.edit') ?></button>
                <button type="button" hidden><?= t('profile.save') ?></button>
                <button type="button" hidden><?= t('profile.cancel') ?></button>
            </section>

            <!-- ALTURA -->
            <section>
                <p><?= t('profile.height') ?></p>
                <input type="number" name="altura" step="0.1" value="<?php echo htmlspecialchars($userData['altura'] ?? ''); ?>" readonly>
                <button type="button"><?= t('profile.edit') ?></button>
                <button type="button" hidden><?= t('profile.save') ?></button>
                <button type="button" hidden><?= t('profile.cancel') ?></button>
            </section>

            <!-- PESO -->
            <section>
                <p><?= t('profile.weight') ?></p>
                <input type="number" name="peso" step="0.1" value="<?php echo htmlspecialchars($userData['peso'] ?? ''); ?>" readonly>
                <button type="button"><?= t('profile.edit') ?></button>
                <button type="button" hidden><?= t('profile.save') ?></button>
                <button type="button" hidden><?= t('profile.cancel') ?></button>
            </section>

            <!-- QUIERE NEWSLETTER -->
            <section>
                <p><?= t('profile.newsletter') ?></p>
                <output><?php echo ($userData['quiere_newsletter'] ?? false) ? t('profile.yes') : t('profile.no'); ?></output>
                <button type="button"><?= t('profile.edit') ?></button>
                <input type="checkbox" name="quiere_newsletter" hidden <?php echo ($userData['quiere_newsletter'] ?? false) ? 'checked' : ''; ?>>
                <button type="button" hidden><?= t('profile.save') ?></button>
                <button type="button" hidden><?= t('profile.cancel') ?></button>
            </section>

            <!-- FOTO -->
            <section>
                <p><?= t('profile.photo') ?></p>
                <img src="<?php echo htmlspecialchars($userData['foto_path'] ?? 'assets/uploads/default.png'); ?>" data-output="foto_path">
                <button type="button" data-edit="foto_path"><?= t('profile.edit') ?></button>
                <input type="file" name="foto_path" hidden>
                <button type="button" hidden data-save="foto_path"><?= t('profile.save') ?></button>
                <button type="button" hidden data-cancel="foto_path"><?= t('profile.cancel') ?></button>
            </section>

            <!-- CERRAR SESIÓN -->
            <section>
                <a href="assets/php/logout.php"><?= t('profile.logout') ?></a>
            </section>

        </article>

        <!-- RUTINA GUARDADA -->
        <div class="profile-routine">
            <h2><?= t('profile.routine_h2') ?></h2>
            <?php if ($rutina): ?>
                <div class="profile-routine-card">
                    <div class="profile-routine-meta">
                        <div class="profile-routine-tag">
                            <span class="tag-label"><?= t('profile.routine_goal') ?></span>
                            <span class="tag-value"><?php echo htmlspecialchars($rutina['meta'] ?? '—'); ?></span>
                        </div>
                        <div class="profile-routine-tag">
                            <span class="tag-label"><?= t('profile.routine_age') ?></span>
                            <span class="tag-value"><?php echo htmlspecialchars($rutina['edad'] ?? '—'); ?></span>
                        </div>
                        <div class="profile-routine-tag">
                            <span class="tag-label"><?= t('profile.routine_gender') ?></span>
                            <span class="tag-value"><?php echo htmlspecialchars($rutina['genero'] ?? '—'); ?></span>
                        </div>
                        <div class="profile-routine-tag">
                            <span class="tag-label"><?= t('profile.routine_body') ?></span>
                            <span class="tag-value"><?php echo htmlspecialchars($rutina['tipo_cuerpo'] ?? '—'); ?></span>
                        </div>
                        <?php if (!empty($rutina['num_dias'])): ?>
                            <div class="profile-routine-tag">
                                <span class="tag-label"><?= t('profile.routine_days') ?></span>
                                <span class="tag-value"><?php echo (int) $rutina['num_dias']; ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <p class="profile-routine-date"><?= t('profile.routine_updated', ['date' => htmlspecialchars(date('d/m/Y H:i', strtotime($rutina['actualizado_en'])))]) ?></p>
                    <div class="profile-routine-actions">
                        <a href="mirutina.php" class="profile-routine-btn"><?= t('profile.routine_view') ?></a>
                        <a href="rutina.php" class="profile-routine-btn profile-routine-btn--secondary"><?= t('profile.routine_regen') ?></a>
                    </div>
                </div>
            <?php else: ?>
                <div class="profile-routine-empty">
                    <p><?= t('profile.routine_empty') ?></p>
                    <a href="rutina.php" class="profile-routine-btn"><?= t('profile.routine_create') ?></a>
                </div>
            <?php endif; ?>
        </div>

    </main>

    <?php include 'footer.php'; ?>

    <script src="assets/js/perfil.js"></script>
</body>

</html>
