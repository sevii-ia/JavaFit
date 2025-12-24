<?php
// Iniciamos la sesión
session_start();

// Incluimos la conexión a la base de datos
require_once 'assets/php/connection.php';

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['user_id'])) {
    if (basename($_SERVER['PHP_SELF']) !== 'login.php') {
        header('Location: login.php');
        exit();
    }
}

// Check if the user exists in the database
$userId = $_SESSION['user_id'];
$sql = "SELECT id_usuario FROM usuarios WHERE id_usuario = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        // User does not exist, destroy session and redirect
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
// Consulta SQL corregida para coincidir con los nombres reales de la tabla y columnas
$sql = "SELECT nombre, apellido, correo, telefono, fecha_nacimiento, peso, altura FROM usuarios WHERE id_usuario = ?";

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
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

$conn->close();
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
    <header></header>
    <main>
        <h1>Perfil</h1>
        <article>
            <!-- NOMBRE -->
            <section>
                <p><strong>Nombre:</strong></p>
                <output><?php echo htmlspecialchars($user['nombre']); ?></output>
                <button type="button">Cambiar Nombre</button>

                <input type="text" name="nombre" hidden>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- APELLIDO -->
            <section>
                <p><strong>Apellido:</strong></p>
                <output><?php echo htmlspecialchars($user['apellido']); ?></output>
                <button type="button">Cambiar Apellido</button>

                <input type="text" name="apellido" hidden>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>  
            </section>

            <!-- FOTO -->
            <section>
                <p><strong>Foto:</strong></p>
                <output>Foto actual</output>
                <button type="button">Cambiar Foto</button>

                <input type="file" hidden>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- EMAIL -->
            <section>
                <p><strong>Email:</strong></p>
                <output><?php echo htmlspecialchars($user['correo']); ?></output>
                <button type="button">Cambiar Email</button>

                <input type="email" name="correo" hidden>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- TELÉFONO -->
            <section>
                <p><strong>Teléfono:</strong></p>
                <output><?php echo htmlspecialchars($user['telefono']); ?></output>
                <button type="button">Cambiar Teléfono</button>

                <input type="tel" name="telefono" hidden>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- CONTRASEÑA -->
            <section>
                <p><strong>Contraseña:</strong></p>
                <button type="button" onclick="location.href='changepassword.php'">Cambiar Contraseña</button>
            </section>

            <!-- FECHA DE NACIMIENTO -->
            <section>
                <p><strong>Fecha de nacimiento:</strong></p>
                <output><?php echo htmlspecialchars($user['fecha_nacimiento']); ?></output>
                <button type="button">Cambiar Fecha de nacimiento</button>

                <input type="date" name="fecha_nacimiento" hidden>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- PESO -->
            <section>
                <p><strong>Peso:</strong></p>
                <output><?php echo htmlspecialchars($user['peso']); ?></output>
                <button type="button">Cambiar Peso</button>

                <input type="number" name="peso" step="0.1" hidden>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- ALTURA -->
            <section>
                <p><strong>Altura:</strong></p>
                <output><?php echo htmlspecialchars($user['altura']); ?></output>
                <button type="button">Cambiar Altura</button>

                <input type="number" name="altura" step="0.1" hidden>
                <button type="button" hidden>Guardar</button>
                <button type="button" hidden>Cancelar</button>
            </section>

            <!-- CERRAR SESIÓN -->
            <section>
                <a href="assets/php/logout.php">Cerrar Sesión</a>
            </section>
        </article>
    </main>
    <footer></footer>

    <script src="assets/js/header.js"></script>
    <script src="assets/js/footer.js"></script>
    <script src="assets/js/perfil.js"></script>
</body>
</html>