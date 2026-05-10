<?php require_once 'assets/php/adminpanel_init.php'; ?>
<?php
function adminFormatDecimal($value, int $decimals = 2): string
{
    if ($value === null || $value === '') {
        return '';
    }

    if (!is_numeric($value)) {
        return (string)$value;
    }

    return number_format((float)$value, $decimals, ',', '');
}

function adminFormatDate(?string $value): string
{
    if ($value === null || $value === '') {
        return '';
    }

    $date = date_create($value);
    return $date ? $date->format('d.m.Y') : $value;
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

    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

    <?php include 'assets/php/favicon.php'; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/adminpanel.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <h1><?= t('admin.h1') ?></h1>

        <section class="admin-filters">
            <p class="admin-search-wrap">
                <svg class="admin-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8" />
                    <path d="M21 21l-4.35-4.35" />
                </svg>
                <input type="search" placeholder="<?= t('admin.search_ph') ?>" class="admin-search-input js-search" autocomplete="off">
            </p>

            <section class="admin-filter-group">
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
            </section>

            <p class="admin-filter-meta">
                <span class="admin-count js-count"></span>
                <button type="button" class="admin-clear-btn js-clear-filters" hidden>
                    <?= t('admin.clear_filters') ?>
                </button>
            </p>
        </section>

        <section class="table-wrapper">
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
                                <?php if ($user['foto_path']): ?>
                                    <img src="<?= htmlspecialchars($user['foto_path']) ?>" class="admin-card-avatar" alt="">
                                <?php else: ?>
                                    <span class="admin-card-avatar admin-avatar-letter" aria-hidden="true"><?= mb_strtoupper(mb_substr($user['nombre'] ?: $user['correo'], 0, 1)) ?></span>
                                <?php endif; ?>
                                <?= htmlspecialchars($user['id_usuario']) ?>
                            </td>
                            <td data-label="<?= t('admin.th_email') ?>"><span class="admin-email"><?= htmlspecialchars($user['correo']) ?></span></td>
                            <td><?= htmlspecialchars($user['telefono']) ?></td>
                            <td data-label="<?= t('admin.th_name') ?>"><?= htmlspecialchars($user['nombre']) ?></td>
                            <td><?= htmlspecialchars($user['apellido']) ?></td>
                            <td><?= htmlspecialchars($user['genero']) ?></td>
                            <td><?= htmlspecialchars(adminFormatDate($user['fecha_nacimiento'])) ?></td>
                            <td><?= htmlspecialchars(adminFormatDecimal($user['altura'])) ?></td>
                            <td><?= htmlspecialchars(adminFormatDecimal($user['peso'])) ?></td>
                            <td data-label="<?= t('admin.th_role') ?>"><span class="badge badge-<?= htmlspecialchars($user['role']) ?>"><?= htmlspecialchars($user['role']) ?></span></td>
                            <td><?= $user['quiere_newsletter'] ? t('admin.yes') : t('admin.no') ?></td>
                            <td data-label="<?= t('admin.th_photo') ?>">
                                <?php if ($user['foto_path']): ?>
                                    <img src="<?= htmlspecialchars($user['foto_path']) ?>" alt="<?= t('admin.th_photo') ?>" class="admin-user-photo">
                                <?php else: ?>
                                    <span class="admin-user-photo admin-avatar-letter" aria-hidden="true"><?= mb_strtoupper(mb_substr($user['nombre'] ?: $user['correo'], 0, 1)) ?></span>
                                <?php endif; ?>
                            </td>
                            <td data-label="<?= t('admin.th_plan') ?>">
                                <?php if ($user['plan_nombre']): ?>
                                    <span class="badge badge-plan"><?= htmlspecialchars($user['plan_nombre']) ?></span>
                                    <?php if ($user['plan_fin']): ?>
                                        <br><small><?= htmlspecialchars($user['plan_inicio']) ?> -> <?= htmlspecialchars($user['plan_fin']) ?></small>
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
        </section>

        <menu class="admin-actions">
            <a href="enviarcorreos.php" class="admin-action-link"><?= t('admin.send_emails') ?></a>
            <a href="status.php" class="admin-action-link admin-action-link-secondary"><?= t('admin.view_status') ?></a>
            <?php if ($isAdmin): ?>
                <a href="adminlogs.php" class="admin-action-link admin-action-link-secondary"><?= t('admin.view_logs') ?></a>
                <form method="POST" class="admin-maintenance-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <input type="hidden" name="toggle_maintenance" value="1">
                    <button type="submit" class="admin-maintenance-switch" role="switch" aria-checked="<?= $maintenanceEnabled ? 'true' : 'false' ?>">
                        <span class="admin-maintenance-switch-track<?= $maintenanceEnabled ? ' is-on' : '' ?>">
                            <span class="admin-maintenance-switch-thumb"></span>
                        </span>
                        <span class="admin-maintenance-switch-copy">
                            <strong><?= $maintenanceEnabled ? t('admin.maintenance_off') : t('admin.maintenance_on') ?></strong>
                        </span>
                    </button>
                </form>
            <?php endif; ?>
        </menu>

        <!-- Edit form -->
        <section id="edit-section"></section>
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
            <section class="edit-page-grid">
                <form class="edit-form js-edit-user-form" method="POST" enctype="multipart/form-data">
                    <h2 class="ef-heading"><?= t('admin.ef.title') ?></h2>
                    <input type="hidden" name="user_id" value="<?= $user['id_usuario'] ?>">

                    <p class="ef-group">
                        <label><?= t('admin.ef.email') ?></label>
                        <input type="email" class="js-correo" name="correo" value="<?= htmlspecialchars($user['correo']) ?>" required>
                    </p>
                    <p class="ef-group">
                        <label><?= t('admin.ef.phone') ?></label>
                        <input type="text" class="js-telefono" name="telefono" value="<?= htmlspecialchars($user['telefono']) ?>">
                    </p>

                    <p class="ef-group">
                        <label><?= t('admin.ef.name') ?></label>
                        <input type="text" class="js-nombre" name="nombre" value="<?= htmlspecialchars($user['nombre']) ?>" required>
                    </p>
                    <p class="ef-group">
                        <label><?= t('admin.ef.lastname') ?></label>
                        <input type="text" class="js-apellido" name="apellido" value="<?= htmlspecialchars($user['apellido']) ?>" required>
                    </p>

                    <p class="ef-group">
                        <label><?= t('admin.ef.gender') ?></label>
                        <select class="js-genero" name="genero" required>
                            <option value="Masculino" <?= $user['genero'] === 'Masculino' ? 'selected' : '' ?>><?= t('admin.gender_male') ?></option>
                            <option value="Femenino" <?= $user['genero'] === 'Femenino' ? 'selected' : '' ?>><?= t('admin.gender_female') ?></option>
                            <option value="Otro" <?= $user['genero'] === 'Otro' ? 'selected' : '' ?>><?= t('admin.gender_other') ?></option>
                        </select>
                    </p>
                    <p class="ef-group">
                        <label><?= t('admin.ef.birthdate') ?></label>
                        <input type="date" class="js-fecha-nacimiento" name="fecha_nacimiento" value="<?= htmlspecialchars($user['fecha_nacimiento']) ?>" required>
                    </p>

                    <p class="ef-group">
                        <label><?= t('admin.ef.height') ?></label>
                        <input type="number" class="js-altura" name="altura" step="0.01" value="<?= htmlspecialchars($user['altura']) ?>" required>
                    </p>
                    <p class="ef-group">
                        <label><?= t('admin.ef.weight') ?></label>
                        <input type="number" class="js-peso" name="peso" step="0.01" value="<?= htmlspecialchars($user['peso']) ?>" required>
                    </p>

                    <?php if ($isAdmin): ?>
                    <p class="ef-group">
                        <label><?= t('admin.ef.role') ?></label>
                        <select class="js-role" name="role" required>
                            <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>><?= t('admin.role_user') ?></option>
                            <option value="manager" <?= $user['role'] === 'manager' ? 'selected' : '' ?>><?= t('admin.role_manager') ?></option>
                            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>><?= t('admin.role_admin') ?></option>
                        </select>
                    </p>
                    <p class="ef-group">
                        <label><?= t('admin.ef.newsletter') ?></label>
                        <input type="checkbox" class="js-quiere-newsletter" name="quiere_newsletter" <?= $user['quiere_newsletter'] ? 'checked' : '' ?>>
                    </p>
                    <?php else: ?>
                    <input type="hidden" name="role" value="<?= htmlspecialchars($user['role']) ?>">
                    <p class="ef-group ef-group--full">
                        <label><?= t('admin.ef.newsletter') ?></label>
                        <input type="checkbox" class="js-quiere-newsletter" name="quiere_newsletter" <?= $user['quiere_newsletter'] ? 'checked' : '' ?>>
                    </p>
                    <?php endif; ?>

                    <section class="ef-group ef-group--full">
                        <section class="ef-photo-pair">
                            <figure class="ef-photo-current">
                                <label><?= t('admin.ef.photo_cur') ?></label>
                                <?php if ($user['foto_path']): ?>
                                    <img class="js-current-photo edit-user-photo" src="<?= htmlspecialchars($user['foto_path']) ?>" alt="<?= t('admin.th_photo') ?>">
                                <?php else: ?>
                                    <span class="js-current-photo edit-user-photo admin-avatar-letter" aria-hidden="true"><?= mb_strtoupper(mb_substr($user['nombre'] ?: $user['correo'], 0, 1)) ?></span>
                                <?php endif; ?>
                            </figure>
                            <section class="ef-photo-upload">
                                <label><?= t('admin.ef.photo_new') ?></label>
                                <input type="file" class="js-foto-path" name="foto_path" accept="image/jpeg,image/png,image/gif,image/webp">
                            </section>
                        </section>
                    </section>

                    <p class="ef-group ef-group--full">
                        <label><?= t('admin.ef.new_pw') ?></label>
                        <input type="password" class="js-new-password" name="new_password" placeholder="<?= t('admin.ef.pw_hint') ?>">
                    </p>

                    <menu class="ef-group ef-group--full ef-actions">
                        <button type="submit" name="update_user"><?= t('admin.ef.update') ?></button>
                        <a href="adminpanel.php"><button type="button"><?= t('admin.ef.cancel') ?></button></a>
                    </menu>
                </form>

                <aside class="edit-plan-section">
                    <h3><?= t('admin.ep.h3') ?></h3>
                    <?php if ($activeSub): ?>
                        <p class="edit-plan-current">
                            <?= t('admin.ep.current') ?><strong><?= htmlspecialchars($activeSub['nombre']) ?></strong>
                            <?php if ($activeSub['fecha_fin']): ?>
                                <span class="edit-plan-valid"><?= t('admin.ep.valid') ?><strong><?= htmlspecialchars($activeSub['fecha_fin']) ?></strong></span>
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
                                    <?= htmlspecialchars($p['nombre']) ?> (EUR <?= number_format((float) $p['precio'], 2) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="edit-plan-btn"><?= t('admin.ep.change') ?></button>
                    </form>
                </aside>
            </section>

            <script src="assets/js/adminpanel-edituser.js"></script>

        <?php endif; ?>
    </main>

    <?php include 'footer.php'; ?>
    <script src="assets/js/adminpanel-filters.js"></script>
</body>

</html>
