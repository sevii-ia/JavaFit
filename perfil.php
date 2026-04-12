<?php
require_once 'assets/php/connection.php';

// Verificar si el usuario está autenticado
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

// Obtener datos del usuario
$sql = "SELECT nombre, apellido, correo, telefono, fecha_nacimiento, peso, altura, quiere_newsletter, foto_path, bloqueado, genero FROM usuarios WHERE id_usuario = ?";

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $userData = $result->fetch_assoc();
    } else {
        echo 'Error: Usuario no encontrado.';
        header('Location: login.php');
        exit();
    }

    $stmt->close();
} else {
    echo 'Error: No se pudo preparar la consulta.';
    exit();
}

// Obtener rutina guardada del usuario (usando el esquema real de la BD)
$rutina = null;
try {
    // Add edad column if not present (migration)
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
    error_log('Error al cargar rutina: ' . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="Perfil - JavaFit">
    <meta name="description"
        content="JavaFit te ayuda a crear rutinas de entrenamiento personalizadas, seguir tu progreso y mantener un estilo de vida saludable. Ideal para quienes buscan mejorar su condición física y bienestar diario.">
    <meta name="keywords"
        content="fitness, planificador de entrenamiento, salud, ejercicio, nutrición, dieta, gimnasio, entrenamiento personalizado, pérdida de peso, musculación, bienestar, actividad física, rutinas de ejercicio, motivación fitness, estilo de vida saludable">
    <meta name="robots" content="noindex, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">
    <title>Perfil</title>
    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/perfil.css">
    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <h1>Perfil</h1>
        <article data-user-id="<?php echo $userId; ?>">

            <!-- EMAIL -->
            <section>
                <p>Email</p>
                <input type="email" name="correo" value="<?php echo htmlspecialchars($userData['correo'] ?? ''); ?>"
                    readonly>
                <button type="button">Editar</button>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- CONTRASEÑA -->
            <section>
                <p>Contraseña</p>
                <output>••••••••</output>
                <button type="button" onclick="location.href='changepassword.php'">Editar</button>
            </section>

            <!-- TELÉFONO -->
            <section>
                <p>Teléfono</p>
                <input type="tel" name="telefono" value="<?php echo htmlspecialchars($userData['telefono'] ?? ''); ?>"
                    readonly>
                <button type="button">Editar</button>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- NOMBRE -->
            <section>
                <p>Nombre</p>
                <input type="text" name="nombre" value="<?php echo htmlspecialchars($userData['nombre'] ?? ''); ?>"
                    readonly>
                <button type="button">Editar</button>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- APELLIDO -->
            <section>
                <p>Apellido</p>
                <input type="text" name="apellido" value="<?php echo htmlspecialchars($userData['apellido'] ?? ''); ?>"
                    readonly>
                <button type="button">Editar</button>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- GENERO -->
            <section>
                <p>Género</p>
                <select name="genero" disabled>
                    <option value="Masculino" <?php echo ($userData['genero'] === 'Masculino') ? 'selected' : ''; ?>>
                        Masculino</option>
                    <option value="Femenino" <?php echo ($userData['genero'] === 'Femenino') ? 'selected' : ''; ?>>
                        Femenino</option>
                    <option value="Otro" <?php echo ($userData['genero'] === 'Otro') ? 'selected' : ''; ?>>Otro</option>
                </select>
                <button type="button">Editar</button>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- FECHA DE NACIMIENTO -->
            <section>
                <p>Fecha de nacimiento</p>
                <input type="date" name="fecha_nacimiento"
                    value="<?php echo htmlspecialchars($userData['fecha_nacimiento'] ?? ''); ?>" readonly>
                <button type="button">Editar</button>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- ALTURA -->
            <section>
                <p>Altura</p>
                <input type="number" name="altura" step="0.1"
                    value="<?php echo htmlspecialchars($userData['altura'] ?? ''); ?>" readonly>
                <button type="button">Editar</button>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- PESO -->
            <section>
                <p>Peso</p>
                <input type="number" name="peso" step="0.1"
                    value="<?php echo htmlspecialchars($userData['peso'] ?? ''); ?>" readonly>
                <button type="button">Editar</button>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- QUIERE NEWSLETTER -->
            <section>
                <p>Newsletter</p>
                <output><?php echo ($userData['quiere_newsletter'] ?? false) ? 'Sí' : 'No'; ?></output>
                <button type="button">Editar</button>
                <input type="checkbox" name="quiere_newsletter" hidden <?php echo ($userData['quiere_newsletter'] ?? false) ? 'checked' : ''; ?>>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- FOTO -->
            <section>
                <p>Foto</p>
                <img src="<?php echo htmlspecialchars($userData['foto_path'] ?? 'assets/uploads/default.png'); ?>"
                    data-output="foto_path">
                <button type="button" data-edit="foto_path">Editar</button>
                <input type="file" name="foto_path" hidden>
                <button type="button" hidden data-save="foto_path">Guardar</button>
                <button type="button" hidden data-cancel="foto_path">Cancelar</button>
            </section>

            <!-- CERRAR SESIÓN -->
            <section>
                <a href="assets/php/logout.php">Cerrar Sesión</a>
            </section>

        </article>

        <!-- RUTINA GUARDADA -->
        <div class="profile-routine">
            <h2>Mi Rutina</h2>
            <?php if ($rutina): ?>
                <div class="profile-routine-card">
                    <div class="profile-routine-meta">
                        <div class="profile-routine-tag">
                            <span class="tag-label">Meta</span>
                            <span class="tag-value"><?php echo htmlspecialchars($rutina['meta'] ?? '—'); ?></span>
                        </div>
                        <div class="profile-routine-tag">
                            <span class="tag-label">Edad</span>
                            <span class="tag-value"><?php echo htmlspecialchars($rutina['edad'] ?? '—'); ?></span>
                        </div>
                        <div class="profile-routine-tag">
                            <span class="tag-label">Género</span>
                            <span class="tag-value"><?php echo htmlspecialchars($rutina['genero'] ?? '—'); ?></span>
                        </div>
                        <div class="profile-routine-tag">
                            <span class="tag-label">Tipo de cuerpo</span>
                            <span class="tag-value"><?php echo htmlspecialchars($rutina['tipo_cuerpo'] ?? '—'); ?></span>
                        </div>
                        <?php if (!empty($rutina['num_dias'])): ?>
                            <div class="profile-routine-tag">
                                <span class="tag-label">Días / semana</span>
                                <span class="tag-value"><?php echo (int) $rutina['num_dias']; ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <p class="profile-routine-date">Actualizada el
                        <?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($rutina['actualizado_en']))); ?></p>
                    <div class="profile-routine-actions">
                        <a href="mirutina.php" class="profile-routine-btn">Ver rutina completa</a>
                        <a href="rutina.php" class="profile-routine-btn profile-routine-btn--secondary">Generar nueva</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="profile-routine-empty">
                    <p>Todavía no has generado ninguna rutina.</p>
                    <a href="rutina.php" class="profile-routine-btn">Crear mi rutina</a>
                </div>
            <?php endif; ?>
        </div>

    </main>

    <?php include 'footer.php'; ?>

    <script src="assets/js/perfil.js"></script>
</body>

</html>