<?php
require_once 'assets/php/connection.php';

// Verifica que el usuario autenticado tenga rol de administrador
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

// Obtiene todos los usuarios con su plan de suscripción activo si lo tienen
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
        // Cancela la suscripción activa antes de asignar un nuevo plan
        $stmt = $conn->prepare("UPDATE suscripciones SET estado = 'cancelado' WHERE id_usuario = ? AND estado = 'activo'");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $stmt->close();
        // Si se seleccionó un plan real, crea una nueva suscripción activa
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
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="Panel de Administración - JavaFit">
    <meta name="description"
        content="JavaFit te ayuda a crear rutinas de entrenamiento personalizadas, seguir tu progreso y mantener un estilo de vida saludable. Ideal para quienes buscan mejorar su condición física y bienestar diario.">
    <meta name="keywords"
        content="fitness, planificador de entrenamiento, salud, ejercicio, nutrición, dieta, gimnasio, entrenamiento personalizado, pérdida de peso, musculación, bienestar, actividad física, rutinas de ejercicio, motivación fitness, estilo de vida saludable">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">
    <title>Panel de Administración</title>
    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/adminpanel.css">
    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <h1>Panel de Administración</h1>

        <div class="admin-filters">
            <div class="admin-search-wrap">
                <svg class="admin-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8" />
                    <path d="M21 21l-4.35-4.35" />
                </svg>
                <input type="search" placeholder="Buscar por nombre, correo o teléfono…" class="admin-search-input js-search"
                    autocomplete="off">
            </div>

            <div class="admin-filter-group">
                <select class="admin-filter-select js-filter-role">
                    <option value="">Todos los roles</option>
                    <option value="user">Usuario</option>
                    <option value="manager">Manager</option>
                    <option value="admin">Admin</option>
                </select>

                <select class="admin-filter-select js-filter-plan">
                    <option value="">Todos los planes</option>
                    <option value="sin-plan">Sin plan</option>
                    <?php
                    $planNames = array_unique(array_filter(array_column($users, 'plan_nombre')));
                    sort($planNames);
                    foreach ($planNames as $pn): ?>
                        <option value="<?= htmlspecialchars(strtolower($pn)) ?>">
                            <?= htmlspecialchars($pn) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select class="admin-filter-select js-filter-blocked">
                    <option value="">Cualquier estado</option>
                    <option value="0">Activo</option>
                    <option value="1">Bloqueado</option>
                </select>

                <select class="admin-filter-select js-filter-newsletter">
                    <option value="">Newsletter: todos</option>
                    <option value="1">Con newsletter</option>
                    <option value="0">Sin newsletter</option>
                </select>
            </div>

            <div class="admin-filter-meta">
                <span class="admin-count js-count"></span>
                <button type="button" class="admin-clear-btn js-clear-filters" hidden>
                    Limpiar filtros
                </button>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="js-admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Correo</th>
                        <th>Teléfono</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Género</th>
                        <th>Fecha de Nacimiento</th>
                        <th>Altura</th>
                        <th>Peso</th>
                        <th>Rol</th>
                        <th>Newsletter</th>
                        <th>Foto</th>
                        <th>Plan</th>
                        <th>Bloqueado</th>
                        <th>Creado</th>
                        <th>Actualizado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr data-search="<?= htmlspecialchars(strtolower($user['nombre'] . ' ' . $user['apellido'] . ' ' . $user['correo'] . ' ' . $user['telefono'])) ?>"
                            data-role="<?= htmlspecialchars($user['role']) ?>"
                            data-plan="<?= $user['plan_nombre'] ? htmlspecialchars(strtolower($user['plan_nombre'])) : 'sin-plan' ?>"
                            data-blocked="<?= $user['bloqueado'] ? '1' : '0' ?>"
                            data-newsletter="<?= $user['quiere_newsletter'] ? '1' : '0' ?>">
                            <td><?= htmlspecialchars($user['id_usuario']) ?></td>
                            <td><?= htmlspecialchars($user['correo']) ?></td>
                            <td><?= htmlspecialchars($user['telefono']) ?></td>
                            <td><?= htmlspecialchars($user['nombre']) ?></td>
                            <td><?= htmlspecialchars($user['apellido']) ?></td>
                            <td><?= htmlspecialchars($user['genero']) ?></td>
                            <td><?= htmlspecialchars($user['fecha_nacimiento']) ?></td>
                            <td><?= htmlspecialchars($user['altura']) ?></td>
                            <td><?= htmlspecialchars($user['peso']) ?></td>
                            <td><span
                                    class="badge badge-<?= htmlspecialchars($user['role']) ?>"><?= htmlspecialchars($user['role']) ?></span>
                            </td>
                            <td><?= $user['quiere_newsletter'] ? 'Sí' : 'No' ?></td>
                            <td>
                                <?php if ($user['foto_path']): ?>
                                    <img src="<?= htmlspecialchars($user['foto_path']) ?>" alt="Foto" class="admin-user-photo">
                                <?php else: ?>
                                    <img src="assets/uploads/default.png" alt="Sin foto" class="admin-user-photo">
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($user['plan_nombre']): ?>
                                    <span class="badge badge-plan"><?= htmlspecialchars($user['plan_nombre']) ?></span>
                                    <?php if ($user['plan_fin']): ?>
                                        <br><small><?= htmlspecialchars($user['plan_inicio']) ?> →
                                            <?= htmlspecialchars($user['plan_fin']) ?></small>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge badge-sin-plan">Sin plan</span>
                                <?php endif; ?>
                            </td>
                            <td><span
                                    class="badge badge-<?= $user['bloqueado'] ? 'bloqueado' : 'activo' ?>"><?= $user['bloqueado'] ? 'Sí' : 'No' ?></span>
                            </td>
                            <td><?= htmlspecialchars($user['creado_en']) ?></td>
                            <td><?= htmlspecialchars($user['actualizado_en']) ?></td>
                            <td>
                                <a href="?edit_user=<?= $user['id_usuario'] ?>">Editar</a>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="csrf_token"
                                        value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                    <input type="hidden" name="user_id" value="<?= $user['id_usuario'] ?>">
                                    <?php if ($user['bloqueado']): ?>
                                        <button type="submit" name="action" value="unblock">Desbloquear</button>
                                    <?php else: ?>
                                        <button type="submit" name="action" value="block">Bloquear</button>
                                    <?php endif; ?>
                                    <button type="submit" name="action" value="delete"
                                        onclick="return confirm('¿Seguro que quieres eliminar este usuario? Esta acción no se puede deshacer.')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <a href="enviarcorreos.php">Enviar Correos</a>

        <!-- Formulario de edición -->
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

            // Carga todos los planes disponibles
            $planesDisponibles = [];
            $resPlanes = $conn->query("SELECT id_plan, nombre, precio FROM planes ORDER BY precio ASC");
            if ($resPlanes)
                while ($r = $resPlanes->fetch_assoc())
                    $planesDisponibles[] = $r;

            // Obtener la suscripción activa del usuario (si tiene)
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
                <label for="correo">Correo:</label>
                <input type="email" class="js-correo" name="correo" value="<?= htmlspecialchars($user['correo']) ?>" required><br>

                <label for="telefono">Teléfono:</label>
                <input type="text" class="js-telefono" name="telefono" value="<?= htmlspecialchars($user['telefono']) ?>"><br>

                <label for="nombre">Nombre:</label>
                <input type="text" class="js-nombre" name="nombre" value="<?= htmlspecialchars($user['nombre']) ?>" required><br>

                <label for="apellido">Apellido:</label>
                <input type="text" class="js-apellido" name="apellido" value="<?= htmlspecialchars($user['apellido']) ?>"
                    required><br>

                <label for="genero">Género:</label>
                <select class="js-genero" name="genero" required>
                    <option value="Masculino" <?= $user['genero'] === 'Masculino' ? 'selected' : '' ?>>Masculino</option>
                    <option value="Femenino" <?= $user['genero'] === 'Femenino' ? 'selected' : '' ?>>Femenino</option>
                    <option value="Otro" <?= $user['genero'] === 'Otro' ? 'selected' : '' ?>>Otro</option>
                </select><br>

                <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
                <input type="date" class="js-fecha-nacimiento" name="fecha_nacimiento"
                    value="<?= htmlspecialchars($user['fecha_nacimiento']) ?>" required><br>

                <label for="altura">Altura (m):</label>
                <input type="number" class="js-altura" name="altura" step="0.01" value="<?= htmlspecialchars($user['altura']) ?>"
                    required><br>

                <label for="peso">Peso (kg):</label>
                <input type="number" class="js-peso" name="peso" step="0.01" value="<?= htmlspecialchars($user['peso']) ?>"
                    required><br>

                <label for="role">Rol:</label>
                <select class="js-role" name="role" required>
                    <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>Usuario</option>
                    <option value="manager" <?= $user['role'] === 'manager' ? 'selected' : '' ?>>Manager</option>
                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
                </select><br>

                <label for="quiere_newsletter">¿Quiere Newsletter?</label>
                <input type="checkbox" class="js-quiere-newsletter" name="quiere_newsletter" <?= $user['quiere_newsletter'] ? 'checked' : '' ?>><br>

                <label for="current_photo">Foto Actual:</label>
                <img class="js-current-photo edit-user-photo" src="<?= htmlspecialchars($user['foto_path'] ?: 'assets/uploads/default.png') ?>"
                    alt="Foto del Usuario"><br>

                <label for="foto_path">Nueva Foto:</label>
                <input type="file" class="js-foto-path" name="foto_path" accept="image/jpeg,image/png,image/gif,image/webp"><br>

                <label for="new_password">Nueva Contraseña:</label>
                <input type="password" class="js-new-password" name="new_password" placeholder="Dejar vacío para no cambiar"><br>

                <button type="submit" name="update_user">Actualizar Usuario</button>
                <a href="adminpanel.php"><button type="button">Cancelar</button></a>
            </form>

            <!-- Edición de plan de suscripción ── -->
            <div class="edit-plan-section">
                <h3>Plan de suscripción</h3>
                <?php if ($activeSub): ?>
                    <p class="edit-plan-current">
                        Plan actual: <strong><?= htmlspecialchars($activeSub['nombre']) ?></strong>
                        <?php if ($activeSub['fecha_fin']): ?>
                            · válido hasta <strong><?= htmlspecialchars($activeSub['fecha_fin']) ?></strong>
                        <?php endif; ?>
                    </p>
                <?php else: ?>
                    <p class="edit-plan-current edit-plan-none">Sin suscripción activa</p>
                <?php endif; ?>

                <form method="POST" action="adminpanel.php" class="edit-plan-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <input type="hidden" name="user_id" value="<?= $user['id_usuario'] ?>">
                    <input type="hidden" name="action" value="set_plan">
                    <select name="id_plan" class="edit-plan-select">
                        <option value="0" <?= $currentPlanId === 0 ? 'selected' : '' ?>>— Sin plan —</option>
                        <?php foreach ($planesDisponibles as $p): ?>
                            <option value="<?= (int) $p['id_plan'] ?>" <?= $currentPlanId === (int) $p['id_plan'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nombre']) ?> (€<?= number_format((float) $p['precio'], 2) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="edit-plan-btn">Cambiar plan</button>
                </form>
            </div>

            <script>
                document.querySelector('.js-edit-user-form')?.addEventListener('submit', async function (e) {
                    e.preventDefault();
                    const formData = new FormData(this);
                    formData.set('csrf_token', document.querySelector('meta[name="csrf-token"]')?.content ?? '');

                    // Determinar qué campo se está actualizando
                    const fotoFile = formData.get('foto_path');
                    if (fotoFile && fotoFile.name) {
                        formData.append('field', 'foto_path');
                    } else if (formData.get('new_password') && formData.get('new_password').trim() !== '') {
                        formData.append('field', 'password');
                    } else {
                        formData.append('field', 'update_user');
                    }

                    const response = await fetch('assets/php/cambiardatos.php', {
                        method: 'POST',
                        body: formData
                    });

                    const data = await response.json();
                    if (data.success) {
                        location.href = 'adminpanel.php';
                    } else {
                        console.error(data.error || 'Error desconocido');
                    }
                });
            </script>

        <?php endif; ?>
    </main>

    <?php include 'footer.php'; ?>

    <script>
        (function () {
            const search = document.querySelector('.js-search');
            const selRole = document.querySelector('.js-filter-role');
            const selPlan = document.querySelector('.js-filter-plan');
            const selBlocked = document.querySelector('.js-filter-blocked');
            const selNews = document.querySelector('.js-filter-newsletter');
            const count = document.querySelector('.js-count');
            const clearBtn = document.querySelector('.js-clear-filters');
            const rows = Array.from(document.querySelectorAll('.js-admin-table tbody tr'));
            const total = rows.length;

            function applyFilters() {
                const q = search.value.toLowerCase().trim();
                const role = selRole.value;
                const plan = selPlan.value;
                const blocked = selBlocked.value;
                const news = selNews.value;

                let visible = 0;

                rows.forEach(row => {
                    const match =
                        (!q || row.dataset.search.includes(q)) &&
                        (!role || row.dataset.role === role) &&
                        (!plan || row.dataset.plan === plan) &&
                        (!blocked || row.dataset.blocked === blocked) &&
                        (!news || row.dataset.newsletter === news);

                    row.hidden = !match;
                    if (match) visible++;
                });

                count.textContent = visible === total
                    ? `${total} usuarios`
                    : `${visible} de ${total} usuarios`;

                const hasFilter = q || role || plan || blocked || news;
                clearBtn.hidden = !hasFilter;
            }

            function clearAll() {
                search.value = '';
                selRole.value = selPlan.value = selBlocked.value = selNews.value = '';
                applyFilters();
                search.focus();
            }

            search.addEventListener('input', applyFilters);
            selRole.addEventListener('change', applyFilters);
            selPlan.addEventListener('change', applyFilters);
            selBlocked.addEventListener('change', applyFilters);
            selNews.addEventListener('change', applyFilters);
            clearBtn.addEventListener('click', clearAll);

            applyFilters();
        })();
    </script>
</body>

</html>