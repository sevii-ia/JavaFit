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
    <title>Cambiar Contraseña - JavaFit</title>

    <meta name="description" content="Cambia tu contraseña de JavaFit de forma segura para mantener protegida tu cuenta y tu información personal.">
    <meta name="robots" content="noindex, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">

    <meta property="og:type" content="website">
    <meta property="og:title" content="Cambiar Contraseña - JavaFit">
    <meta property="og:description" content="Cambia tu contraseña de JavaFit de forma segura para mantener protegida tu cuenta y tu información personal.">
    <meta property="og:image" content="assets/img/favicon.ico">
    <meta property="og:locale" content="es_ES">

    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/changepassword.css">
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