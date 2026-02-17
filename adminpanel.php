<?php
// Incluimos la conexión a la base de datos
require_once 'assets/php/connection.php';

// Verificar si el usuario es admin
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

// Obtenemos usuarios para el panel de administrador
$stmt = $conn->prepare("SELECT id_usuario, correo, telefono, nombre, apellido, genero, fecha_nacimiento, altura, peso, role, quiere_newsletter, foto_path, bloqueado, creado_en, actualizado_en FROM usuarios");
$stmt->execute();
$result = $stmt->get_result();
$users = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['user_id'])) {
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
    <meta name="description" content="JavaFit te ayuda a crear rutinas de entrenamiento personalizadas, seguir tu progreso y mantener un estilo de vida saludable. Ideal para quienes buscan mejorar su condición física y bienestar diario.">
    <meta name="keywords" content="fitness, planificador de entrenamiento, salud, ejercicio, nutrición, dieta, gimnasio, entrenamiento personalizado, pérdida de peso, musculación, bienestar, actividad física, rutinas de ejercicio, motivación fitness, estilo de vida saludable">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">
    <title>Panel de Administración</title>
    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/adminpanel.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <h1>Panel de Administración</h1>
        <table border="1">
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
                    <th>Bloqueado</th>
                    <th>Creado</th>
                    <th>Actualizado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['id_usuario']) ?></td>
                        <td><?= htmlspecialchars($user['correo']) ?></td>
                        <td><?= htmlspecialchars($user['telefono']) ?></td>
                        <td><?= htmlspecialchars($user['nombre']) ?></td>
                        <td><?= htmlspecialchars($user['apellido']) ?></td>
                        <td><?= htmlspecialchars($user['genero']) ?></td>
                        <td><?= htmlspecialchars($user['fecha_nacimiento']) ?></td>
                        <td><?= htmlspecialchars($user['altura']) ?></td>
                        <td><?= htmlspecialchars($user['peso']) ?></td>
                        <td><?= htmlspecialchars($user['role']) ?></td>
                        <td><?= $user['quiere_newsletter'] ? 'Sí' : 'No' ?></td>
                        <td><?= htmlspecialchars($user['foto_path']) ?></td>
                        <td><?= $user['bloqueado'] ? 'Sí' : 'No' ?></td>
                        <td><?= htmlspecialchars($user['creado_en']) ?></td>
                        <td><?= htmlspecialchars($user['actualizado_en']) ?></td>
                        <td>
                            <a href="?edit_user=<?= $user['id_usuario'] ?>">Editar</a>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="user_id" value="<?= $user['id_usuario'] ?>">
                                <?php if ($user['bloqueado']): ?>
                                    <button type="submit" name="action" value="unblock">Desbloquear</button>
                                <?php else: ?>
                                    <button type="submit" name="action" value="block">Bloquear</button>
                                <?php endif; ?>
                                <button type="submit" name="action" value="delete">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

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
            ?>
            <form id="editUserForm" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="user_id" value="<?= $user['id_usuario'] ?>">
                <label for="correo">Correo:</label>
                <input type="email" id="correo" name="correo" value="<?= htmlspecialchars($user['correo']) ?>" required><br>

                <label for="telefono">Teléfono:</label>
                <input type="text" id="telefono" name="telefono" value="<?= htmlspecialchars($user['telefono']) ?>"><br>

                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($user['nombre']) ?>" required><br>

                <label for="apellido">Apellido:</label>
                <input type="text" id="apellido" name="apellido" value="<?= htmlspecialchars($user['apellido']) ?>" required><br>

                <label for="genero">Género:</label>
                <select id="genero" name="genero" required>
                    <option value="Masculino" <?= $user['genero'] === 'Masculino' ? 'selected' : '' ?>>Masculino</option>
                    <option value="Femenino" <?= $user['genero'] === 'Femenino' ? 'selected' : '' ?>>Femenino</option>
                    <option value="Otro" <?= $user['genero'] === 'Otro' ? 'selected' : '' ?>>Otro</option>
                </select><br>

                <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
                <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="<?= htmlspecialchars($user['fecha_nacimiento']) ?>" required><br>

                <label for="altura">Altura (m):</label>
                <input type="number" id="altura" name="altura" step="0.01" value="<?= htmlspecialchars($user['altura']) ?>" required><br>

                <label for="peso">Peso (kg):</label>
                <input type="number" id="peso" name="peso" step="0.01" value="<?= htmlspecialchars($user['peso']) ?>" required><br>

                <label for="role">Rol:</label>
                <select id="role" name="role" required>
                    <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>Usuario</option>
                    <option value="manager" <?= $user['role'] === 'manager' ? 'selected' : '' ?>>Manager</option>
                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
                </select><br>

                <label for="quiere_newsletter">¿Quiere Newsletter?</label>
                <input type="checkbox" id="quiere_newsletter" name="quiere_newsletter" <?= $user['quiere_newsletter'] ? 'checked' : '' ?>><br>

                <label for="current_photo">Foto Actual:</label>
                <img id="current_photo" src="<?= htmlspecialchars($user['foto_path']) ?>" alt="Foto del Usuario" style="max-width: 100px; max-height: 100px;"><br>

                <label for="new_photo">Nueva Foto:</label>
                <input type="file" id="new_photo" name="new_photo" accept="image/*"><br>

                <label for="new_password">Nueva Contraseña:</label>
                <input type="password" id="new_password" name="new_password" placeholder="Dejar vacío para no cambiar"><br>

                <button type="submit" name="update_user">Actualizar Usuario</button>
                <a href="adminpanel.php"><button type="button">Cancelar</button></a>
            </form>

            <a href="enviarcorreos.php">Enviar Correos</a>

            <script>
            document.getElementById('editUserForm').addEventListener('submit', async function(e){
                e.preventDefault();
                const formData = new FormData(this);

                // Determinar qué campo se está actualizando
                const fotoFile = formData.get('foto_path');
                if(fotoFile && fotoFile.name){
                    formData.append('field','foto_path');
                } else if(formData.get('new_password') && formData.get('new_password').trim() !== ''){
                    formData.append('field','password');
                } else {
                    formData.append('field','update_user'); // estándar actualización de otros campos
                }

                const response = await fetch('assets/php/cambiardatos.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();
                if(data.success){
                    location.href='adminpanel.php';
                } else {
                    console.error(data.error || 'Error desconocido');
                }
            });
            </script>

        <?php endif; ?>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>