<?php
// Incluimos la conexión
require_once 'assets/php/connection.php';

// Incluimos la configuración para enviar correos
require_once 'assets/php/enviarcorreos.php';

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

// Enviar correos a los usuarios que desean recibir el newsletter
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim($_POST['subject'] ?? '');
    $body    = trim($_POST['body'] ?? '');

    if (!$subject || !$body) {
        $message = 'Campos incompletos';
    } else {

        $stmt = $conn->prepare("SELECT correo FROM usuarios WHERE quiere_newsletter = 1");
        $stmt->execute();
        $result = $stmt->get_result();
        $users = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        foreach ($users as $u) {
            sendMail(
                $u['correo'],               // para
                'contacto.javafit@gmail.com',
                'JavaFit',
                $subject,
                nl2br(htmlspecialchars($body)),
                true
            );
        }

        $message = 'Correos enviados exitosamente.';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="Enviar Correos - JavaFit">
    <meta name="description" content="JavaFit te ayuda a crear rutinas de entrenamiento personalizadas, seguir tu progreso y mantener un estilo de vida saludable. Ideal para quienes buscan mejorar su condición física y bienestar diario.">
    <meta name="keywords" content="fitness, planificador de entrenamiento, salud, ejercicio, nutrición, dieta, gimnasio, entrenamiento personalizado, pérdida de peso, musculación, bienestar, actividad física, rutinas de ejercicio, motivación fitness, estilo de vida saludable">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">
    <title>Enviar Correos</title>
    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/enviarcorreos.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <h1>Enviar Correos</h1>

        <?php if (isset($message)): ?>
            <p><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form method="POST">
            <label for="subject">Asunto:</label><br>
            <input type="text" id="subject" name="subject" required><br><br>

            <label for="body">Mensaje:</label><br>
            <textarea id="body" name="body" rows="10" required></textarea><br><br>

            <button type="submit">Enviar Correos</button>
        </form>
    </main>
    
    <?php include 'footer.php'; ?>
</body>
</html>