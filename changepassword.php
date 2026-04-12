<?php
require_once 'assets/php/connection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['user_id'];

$sql = "SELECT correo FROM usuarios WHERE id_usuario = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $email = $user['correo'];
    } else {
        echo "Error: Usuario no encontrado.";
        exit();
    }
    $stmt->close();
} else {
    echo "Error: No se pudo preparar la consulta.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="Cambiar Contraseña - JavaFit">
    <meta name="description"
        content="JavaFit te ayuda a crear rutinas de entrenamiento personalizadas, seguir tu progreso y mantener un estilo de vida saludable. Ideal para quienes buscan mejorar su condición física y bienestar diario.">
    <meta name="keywords"
        content="fitness, planificador de entrenamiento, salud, ejercicio, nutrición, dieta, gimnasio, entrenamiento personalizado, pérdida de peso, musculación, bienestar, actividad física, rutinas de ejercicio, motivación fitness, estilo de vida saludable">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">
    <title>Cambiar Contraseña</title>
    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/changepassword.css">
    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <h1>Cambiar Contraseña</h1>
        <article>
            <section>
                <form action="assets/php/changepassword.php" method="POST" id="changePasswordForm">
                    <input type="hidden" name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <label for="correo">Email</label>
                    <input type="email" id="correo" name="correo" value="<?php echo htmlspecialchars($email); ?>"
                        readonly required>
                    <label for="codigo">Codigo</label>
                    <input type="number" id="codigo" name="codigo" required>
                    <label for="npassword">Nueva Contraseña</label>
                    <input type="password" id="password" name="password" required>
                    <label for="confirm-password">Confirmar Contraseña</label>
                    <input type="password" id="confirm-password" name="confirm-password" required>
                    <button type="submit">Cambiar Contraseña</button>
                </form>
                <p class="response"></p>
            </section>
        </article>
    </main>

    <?php include 'footer.php'; ?>

    <script src="assets/js/passwordcheck.js"></script>
    <script src="assets/js/codigocheck.js"></script>
    <script src="assets/js/generarcodigo.js"></script>
    <script src="assets/js/showpassword.js"></script>

</body>

</html>