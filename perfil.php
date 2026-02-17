<?php
// Incluimos la conexión
require_once 'assets/php/connection.php';

// Verificar si el usuario existe
$userId = $_SESSION['user_id'];
$sql = "SELECT id_usuario FROM usuarios WHERE id_usuario = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        // El usuario no existe, cerramos sesión y redirigimos al login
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
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="Perfil - JavaFit">
    <meta name="description" content="JavaFit te ayuda a crear rutinas de entrenamiento personalizadas, seguir tu progreso y mantener un estilo de vida saludable. Ideal para quienes buscan mejorar su condición física y bienestar diario.">
    <meta name="keywords" content="fitness, planificador de entrenamiento, salud, ejercicio, nutrición, dieta, gimnasio, entrenamiento personalizado, pérdida de peso, musculación, bienestar, actividad física, rutinas de ejercicio, motivación fitness, estilo de vida saludable">
    <meta name="robots" content="noindex, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">
    <title>Perfil</title>
    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/perfil.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <h1>Perfil</h1>
        <article data-user-id="<?php echo $userId; ?>">
            <!-- EMAIL -->
            <section>
                <p><strong>Email:</strong></p>
                <output><?php echo htmlspecialchars($userData['correo'] ?? ''); ?></output>
                <button type="button">Cambiar Email</button>

                <input type="email" name="correo" hidden>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- CONTRASEÑA -->
            <section>
                <p><strong>Contraseña:</strong></p>
                <button type="button" onclick="location.href='changepassword.php'">Cambiar Contraseña</button>
            </section>

            <!-- TELÉFONO -->
            <section>
                <p><strong>Teléfono:</strong></p>
                <output><?php echo htmlspecialchars($userData['telefono'] ?? ''); ?></output>
                <button type="button">Cambiar Teléfono</button>

                <input type="tel" name="telefono" hidden>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- NOMBRE -->
            <section>
                <p><strong>Nombre:</strong></p>
                <output><?php echo htmlspecialchars($userData['nombre'] ?? ''); ?></output>
                <button type="button">Cambiar Nombre</button>

                <input type="text" name="nombre" hidden>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- APELLIDO -->
            <section>
                <p><strong>Apellido:</strong></p>
                <output><?php echo htmlspecialchars($userData['apellido'] ?? ''); ?></output>
                <button type="button">Cambiar Apellido</button>

                <input type="text" name="apellido" hidden>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>  
            </section>

            <!-- GENERO -->
            <section>
                <p><strong>Género:</strong></p>
                <output><?php echo htmlspecialchars($userData['genero'] ?? 'No especificado'); ?></output>
                <button type="button">Cambiar Género</button>

                <select name="genero" hidden>
                    <option value="Masculino" <?php echo ($user['genero'] === 'Masculino') ? 'selected' : ''; ?>>Masculino</option>
                    <option value="Femenino" <?php echo ($user['genero'] === 'Femenino') ? 'selected' : ''; ?>>Femenino</option>
                    <option value="Otro" <?php echo ($user['genero'] === 'Otro') ? 'selected' : ''; ?>>Otro</option>
                </select>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- FECHA DE NACIMIENTO -->
            <section>
                <p><strong>Fecha de nacimiento:</strong></p>
                <output><?php echo htmlspecialchars($userData['fecha_nacimiento'] ?? ''); ?></output>
                <button type="button">Cambiar Fecha de nacimiento</button>

                <input type="date" name="fecha_nacimiento" hidden>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- ALTURA -->
            <section>
                <p><strong>Altura:</strong></p>
                <output><?php echo htmlspecialchars($userData['altura'] ?? ''); ?></output>
                <button type="button">Cambiar Altura</button>

                <input type="number" name="altura" step="0.1" hidden>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- PESO -->
            <section>
                <p><strong>Peso:</strong></p>
                <output><?php echo htmlspecialchars($userData['peso'] ?? ''); ?></output>
                <button type="button">Cambiar Peso</button>

                <input type="number" name="peso" step="0.1" hidden>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- QUIERE NEWSLETTER -->
            <section>
                <p><strong>Quieres newsletter:</strong></p>
                <output><?php echo ($userData['quiere_newsletter'] ?? false) ? 'Sí' : 'No'; ?></output>
                <button type="button">Cambiar Newsletter</button>

                <input type="checkbox" name="quiere_newsletter" hidden <?php echo ($userData['quiere_newsletter'] ?? false) ? 'checked' : ''; ?>>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- FOTO -->
            <section>
                <p><strong>Foto:</strong></p>
                <img 
                    src="<?php echo htmlspecialchars($userData['foto_path'] ?? 'assets/uploads/default.png'); ?>" 
                    width="100"
                    data-output="foto_path"
                >
                <button type="button" data-edit="foto_path">Cambiar Foto</button>
                <input type="file" name="foto_path" hidden>
                <button type="button" hidden data-save="foto_path">Guardar</button>
                <button type="button" hidden data-cancel="foto_path">Cancelar</button>
            </section>

            <!-- CERRAR SESIÓN -->
            <section>
                <a href="assets/php/logout.php">Cerrar Sesión</a>
            </section>
        </article>
    </main>

    <?php include 'footer.php'; ?>

    <script src="assets/js/perfil.js"></script>
</body>
</html>