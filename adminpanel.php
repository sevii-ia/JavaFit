<?php
require_once 'assets/php/connection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
$stmt = $conn->prepare("SELECT role FROM usuarios WHERE id_usuario = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user || $user['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

$stmt = $conn->prepare("
    SELECT u.id_usuario, u.correo, u.telefono, u.nombre, u.apellido, u.genero,
           u.fecha_nacimiento, u.altura, u.peso, u.role, u.quiere_newsletter,
           u.foto_path, u.bloqueado, u.creado_en, u.actualizado_en,
           p.nombre AS plan_nombre, s.fecha_inicio AS plan_inicio, s.fecha_fin AS plan_fin
    FROM usuarios u
    LEFT JOIN suscripciones s ON s.id_usuario = u.id_usuario AND s.estado = 'activo'
    LEFT JOIN planes p ON p.id_plan = s.id_plan
    ORDER BY u.id_usuario ASC
");
$stmt->execute();
$result = $stmt->get_result();
$users = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['user_id'])) {
    verifyCsrf();

    $userId = intval($_POST['user_id']);
    $action = $_POST['action'];

    if ($action === 'block') {
        $stmt = $conn->prepare("UPDATE usuarios SET bloqueado = 1 WHERE id_usuario = ?");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $stmt->close();
    } elseif ($action === 'unblock') {
        $stmt = $conn->prepare("UPDATE usuarios SET bloqueado = 0 WHERE id_usuario = ?");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $stmt->close();
    } elseif ($action === 'delete') {
        $stmt = $conn->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $stmt->close();
    } elseif ($action === 'set_plan') {
        $idPlan = (int) ($_POST['id_plan'] ?? 0);
        $stmt = $conn->prepare("UPDATE suscripciones SET estado = 'cancelado' WHERE id_usuario = ? AND estado = 'activo'");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $stmt->close();
        if ($idPlan > 0) {
            $hoy = date('Y-m-d');
            $fechaFin = date('Y-m-d', strtotime('+30 days'));
            $stmt = $conn->prepare("INSERT INTO suscripciones (id_usuario, id_plan, estado, fecha_inicio, fecha_fin) VALUES (?, ?, 'activo', ?, ?)");
            $stmt->bind_param('iiss', $userId, $idPlan, $hoy, $fechaFin);
            $stmt->execute();
            $stmt->close();
        }
    }

    header("Location: adminpanel.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('admin.title') ?></title>

    <meta name="description" content="<?= t('admin.meta_desc') ?>">
    <meta name="robots" content="noindex, nofollow">
    <meta name="author" content="Vsevolod Zyabkin">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('admin.title') ?>">
    <meta property="og:description" content="<?= t('admin.meta_desc') ?>">
    <meta property="og:image" content="assets/img/favicon.ico">

    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/adminpanel.css?v=7">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <h1><?= t('admin.h1') ?></h1>

        <div class="admin-filters">
            <div class="admin-search-wrap">
                <svg class="admin-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8" />
                    <path d="M21 21l-4.35-4.35" />
                </svg>
                <input type="search" placeholder="<?= t('admin.search_ph') ?>" class="admin-search-input js-search" autocomplete="off">
            </div>

            <div class="admin-filter-group">
                <select class="admin-filter-select js-filter-role">
                    <option value=""><?= t('admin.filter_roles') ?></option>
                    <option value="user"><?= t('admin.role_user') ?></option>
                    <option value="manager"><?= t('admin.role_manager') ?></option>
                    <option value="admin"><?= t('admin.role_admin') ?></option>
                </select>

                <select class="admin-filter-select js-filter-plan">
                    <option value=""><?= t('admin.filter_plans') ?></option>
                    <option value="sin-plan"><?= t('admin.filter_noplan') ?></option>
                    <?php
                    $planNames = array_unique(array_filter(array_column($users, 'plan_nombre')));
                    sort($planNames);
                    foreach ($planNames as $pn): ?>
                        <option value="<?= htmlspecialchars(strtolower($pn)) ?>"><?= htmlspecialchars($pn) ?></option>
                    <?php endforeach; ?>
                </select>

                <select class="admin-filter-select js-filter-blocked">
                    <option value=""><?= t('admin.filter_status') ?></option>
                    <option value="0"><?= t('admin.filter_active') ?></option>
                    <option value="1"><?= t('admin.filter_blocked') ?></option>
                </select>

                <select class="admin-filter-select js-filter-newsletter">
                    <option value=""><?= t('admin.filter_nl_all') ?></option>
                    <option value="1"><?= t('admin.filter_nl_yes') ?></option>
                    <option value="0"><?= t('admin.filter_nl_no') ?></option>
                </select>
            </div>

            <div class="admin-filter-meta">
                <span class="admin-count js-count"></span>
                <button type="button" class="admin-clear-btn js-clear-filters" hidden>
                    <?= t('admin.clear_filters') ?>
                </button>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="js-admin-table">
                <thead>
                    <tr>
                        <th><?= t('admin.th_id') ?></th>
                        <th><?= t('admin.th_email') ?></th>
                        <th><?= t('admin.th_phone') ?></th>
                        <th><?= t('admin.th_name') ?></th>
                        <th><?= t('admin.th_lastname') ?></th>
                        <th><?= t('admin.th_gender') ?></th>
                        <th><?= t('admin.th_birthdate') ?></th>
                        <th><?= t('admin.th_height') ?></th>
                        <th><?= t('admin.th_weight') ?></th>
                        <th><?= t('admin.th_role') ?></th>
                        <th><?= t('admin.th_newsletter') ?></th>
                        <th><?= t('admin.th_photo') ?></th>
                        <th><?= t('admin.th_plan') ?></th>
                        <th><?= t('admin.th_blocked') ?></th>
                        <th><?= t('admin.th_created') ?></th>
                        <th><?= t('admin.th_updated') ?></th>
                        <th><?= t('admin.th_actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr data-search="<?= htmlspecialchars(strtolower($user['nombre'] . ' ' . $user['apellido'] . ' ' . $user['correo'] . ' ' . $user['telefono'])) ?>"
                            data-role="<?= htmlspecialchars($user['role']) ?>"
                            data-plan="<?= $user['plan_nombre'] ? htmlspecialchars(strtolower($user['plan_nombre'])) : 'sin-plan' ?>"
                            data-blocked="<?= $user['bloqueado'] ? '1' : '0' ?>"
                            data-newsletter="<?= $user['quiere_newsletter'] ? '1' : '0' ?>">
                            <td>
                                <img src="<?= htmlspecialchars($user['foto_path'] ?: 'assets/uploads/default.png') ?>" class="admin-card-avatar" alt="">
                                <?= htmlspecialchars($user['id_usuario']) ?>
                            </td>
                            <td data-label="<?= t('admin.th_email') ?>"><span class="admin-email"><?= htmlspecialchars($user['correo']) ?></span></td>
                            <td><?= htmlspecialchars($user['telefono']) ?></td>
                            <td data-label="<?= t('admin.th_name') ?>"><?= htmlspecialchars($user['nombre']) ?></td>
                            <td><?= htmlspecialchars($user['apellido']) ?></td>
                            <td><?= htmlspecialchars($user['genero']) ?></td>
                            <td><?= htmlspecialchars($user['fecha_nacimiento']) ?></td>
                            <td><?= htmlspecialchars($user['altura']) ?></td>
                            <td><?= htmlspecialchars($user['peso']) ?></td>
                            <td data-label="<?= t('admin.th_role') ?>"><span class="badge badge-<?= htmlspecialchars($user['role']) ?>"><?= htmlspecialchars($user['role']) ?></span></td>
                            <td><?= $user['quiere_newsletter'] ? t('admin.yes') : t('admin.no') ?></td>
                            <td data-label="<?= t('admin.th_photo') ?>">
                                <?php if ($user['foto_path']): ?>
                                    <img src="<?= htmlspecialchars($user['foto_path']) ?>" alt="<?= t('admin.th_photo') ?>" class="admin-user-photo">
                                <?php else: ?>
                                    <img src="assets/uploads/default.png" alt="<?= t('admin.no_photo') ?>" class="admin-user-photo">
                                <?php endif; ?>
                            </td>
                            <td data-label="<?= t('admin.th_plan') ?>">
                                <?php if ($user['plan_nombre']): ?>
                                    <span class="badge badge-plan"><?= htmlspecialchars($user['plan_nombre']) ?></span>
                                    <?php if ($user['plan_fin']): ?>
                                        <br><small><?= htmlspecialchars($user['plan_inicio']) ?> → <?= htmlspecialchars($user['plan_fin']) ?></small>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge badge-sin-plan"><?= t('admin.no_plan') ?></span>
                                <?php endif; ?>
                            </td>
                            <td data-label="<?= t('admin.th_blocked') ?>"><span class="badge badge-<?= $user['bloqueado'] ? 'bloqueado' : 'activo' ?>"><?= $user['bloqueado'] ? t('admin.yes') : t('admin.no') ?></span></td>
                            <td><?= htmlspecialchars($user['creado_en']) ?></td>
                            <td><?= htmlspecialchars($user['actualizado_en']) ?></td>
                            <td>
                                <a href="?edit_user=<?= $user['id_usuario'] ?>#edit-section"><?= t('admin.edit') ?></a>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                    <input type="hidden" name="user_id" value="<?= $user['id_usuario'] ?>">
                                    <?php if ($user['bloqueado']): ?>
                                        <button type="submit" name="action" value="unblock"><?= t('admin.unblock') ?></button>
                                    <?php else: ?>
                                        <button type="submit" name="action" value="block"><?= t('admin.block') ?></button>
                                    <?php endif; ?>
                                    <button type="submit" name="action" value="delete"
                                        onclick="return confirm('<?= t('admin.delete_confirm') ?>')"><?= t('admin.delete') ?></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <a href="enviarcorreos.php"><?= t('admin.send_emails') ?></a>

        <!-- Edit form -->
        <div id="edit-section"></div>
        <?php if (isset($_GET['edit_user'])): ?>
            <?php
            $userId = intval($_GET['edit_user']);
            $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
            $stmt->bind_param('i', $userId);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();
            if (!$user) {
                header('Location: adminpanel.php');
                exit();
            }

            $planesDisponibles = [];
            $resPlanes = $conn->query("SELECT id_plan, nombre, precio FROM planes ORDER BY precio ASC");
            if ($resPlanes)
                while ($r = $resPlanes->fetch_assoc())
                    $planesDisponibles[] = $r;

            $stmtSub = $conn->prepare("SELECT s.id_plan, p.nombre, s.fecha_inicio, s.fecha_fin
                FROM suscripciones s JOIN planes p ON p.id_plan = s.id_plan
                WHERE s.id_usuario = ? AND s.estado = 'activo'
                ORDER BY s.creado_en DESC LIMIT 1");
            $stmtSub->bind_param('i', $userId);
            $stmtSub->execute();
            $activeSub = $stmtSub->get_result()->fetch_assoc();
            $stmtSub->close();
            $currentPlanId = $activeSub ? (int) $activeSub['id_plan'] : 0;
            ?>
            <form class="edit-form js-edit-user-form" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="user_id" value="<?= $user['id_usuario'] ?>">
                <label for="correo"><?= t('admin.ef.email') ?></label>
                <input type="email" class="js-correo" name="correo" value="<?= htmlspecialchars($user['correo']) ?>" required><br>

                <label for="telefono"><?= t('admin.ef.phone') ?></label>
                <input type="text" class="js-telefono" name="telefono" value="<?= htmlspecialchars($user['telefono']) ?>"><br>

                <label for="nombre"><?= t('admin.ef.name') ?></label>
                <input type="text" class="js-nombre" name="nombre" value="<?= htmlspecialchars($user['nombre']) ?>" required><br>

                <label for="apellido"><?= t('admin.ef.lastname') ?></label>
                <input type="text" class="js-apellido" name="apellido" value="<?= htmlspecialchars($user['apellido']) ?>" required><br>

                <label for="genero"><?= t('admin.ef.gender') ?></label>
                <select class="js-genero" name="genero" required>
                    <option value="Masculino" <?= $user['genero'] === 'Masculino' ? 'selected' : '' ?>><?= t('admin.gender_male') ?></option>
                    <option value="Femenino" <?= $user['genero'] === 'Femenino' ? 'selected' : '' ?>><?= t('admin.gender_female') ?></option>
                    <option value="Otro" <?= $user['genero'] === 'Otro' ? 'selected' : '' ?>><?= t('admin.gender_other') ?></option>
                </select><br>

                <label for="fecha_nacimiento"><?= t('admin.ef.birthdate') ?></label>
                <input type="date" class="js-fecha-nacimiento" name="fecha_nacimiento" value="<?= htmlspecialchars($user['fecha_nacimiento']) ?>" required><br>

                <label for="altura"><?= t('admin.ef.height') ?></label>
                <input type="number" class="js-altura" name="altura" step="0.01" value="<?= htmlspecialchars($user['altura']) ?>" required><br>

                <label for="peso"><?= t('admin.ef.weight') ?></label>
                <input type="number" class="js-peso" name="peso" step="0.01" value="<?= htmlspecialchars($user['peso']) ?>" required><br>

                <label for="role"><?= t('admin.ef.role') ?></label>
                <select class="js-role" name="role" required>
                    <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>><?= t('admin.role_user') ?></option>
                    <option value="manager" <?= $user['role'] === 'manager' ? 'selected' : '' ?>><?= t('admin.role_manager') ?></option>
                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>><?= t('admin.role_admin') ?></option>
                </select><br>

                <label for="quiere_newsletter"><?= t('admin.ef.newsletter') ?></label>
                <input type="checkbox" class="js-quiere-newsletter" name="quiere_newsletter" <?= $user['quiere_newsletter'] ? 'checked' : '' ?>><br>

                <label for="current_photo"><?= t('admin.ef.photo_cur') ?></label>
                <img class="js-current-photo edit-user-photo" src="<?= htmlspecialchars($user['foto_path'] ?: 'assets/uploads/default.png') ?>" alt="<?= t('admin.th_photo') ?>"><br>

                <label for="foto_path"><?= t('admin.ef.photo_new') ?></label>
                <input type="file" class="js-foto-path" name="foto_path" accept="image/jpeg,image/png,image/gif,image/webp"><br>

                <label for="new_password"><?= t('admin.ef.new_pw') ?></label>
                <input type="password" class="js-new-password" name="new_password" placeholder="<?= t('admin.ef.pw_hint') ?>"><br>

                <button type="submit" name="update_user"><?= t('admin.ef.update') ?></button>
                <a href="adminpanel.php"><button type="button"><?= t('admin.ef.cancel') ?></button></a>
            </form>

            <div class="edit-plan-section">
                <h3><?= t('admin.ep.h3') ?></h3>
                <?php if ($activeSub): ?>
                    <p class="edit-plan-current">
                        <?= t('admin.ep.current') ?><strong><?= htmlspecialchars($activeSub['nombre']) ?></strong>
                        <?php if ($activeSub['fecha_fin']): ?>
                            <?= t('admin.ep.valid') ?><strong><?= htmlspecialchars($activeSub['fecha_fin']) ?></strong>
                        <?php endif; ?>
                    </p>
                <?php else: ?>
                    <p class="edit-plan-current edit-plan-none"><?= t('admin.ep.none') ?></p>
                <?php endif; ?>

                <form method="POST" action="adminpanel.php" class="edit-plan-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <input type="hidden" name="user_id" value="<?= $user['id_usuario'] ?>">
                    <input type="hidden" name="action" value="set_plan">
                    <select name="id_plan" class="edit-plan-select">
                        <option value="0" <?= $currentPlanId === 0 ? 'selected' : '' ?>><?= t('admin.ep.no_plan') ?></option>
                        <?php foreach ($planesDisponibles as $p): ?>
                            <option value="<?= (int) $p['id_plan'] ?>" <?= $currentPlanId === (int) $p['id_plan'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nombre']) ?> (€<?= number_format((float) $p['precio'], 2) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="edit-plan-btn"><?= t('admin.ep.change') ?></button>
                </form>
            </div>

            <script src="assets/js/adminpanel-edituser.js"></script>

        <?php endif; ?>
    </main>

    <?php include 'footer.php'; ?>
    <script src="assets/js/adminpanel-filters.js"></script>
</body>

</html>
