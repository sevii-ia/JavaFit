<?php
/* Author: Vsevolod Zyabkin */
require_once 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Limite de intentos: máximo 10 intentos de inicio de sesión por 15 minutos por sesión
    $now = time();
    $attempts = $_SESSION['login_attempts'] ?? [];
    $attempts = array_filter($attempts, fn($t) => $now - $t < 900);
    if (count($attempts) >= 10) {
        header('Location: ../../login.php?error=too_many_attempts');
        exit();
    }
    $attempts[] = $now;
    $_SESSION['login_attempts'] = array_values($attempts);

    // Recuperar datos del formulario
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];

    // Preparar la consulta SQL para obtener los datos del usuario
    $sql = "SELECT id_usuario, password_hash, role FROM usuarios WHERE correo = ?";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param('s', $correo);

        // Ejecutar la consulta
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verificar la contraseña
            if (password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id_usuario'];
                $_SESSION['role'] = $user['role'];
                session_regenerate_id(true);
                $returnTo = isset($_POST['return']) && $_POST['return'] === 'rutina' ? 'rutina.php' : 'perfil.php';
                header('Location: ../../' . $returnTo);
                exit();
            } else {
                header('Location: ../../login.php?error=invalid_credentials');
                exit();
            }
        } else {
            // Mismo error que contraseña incorrecta para evitar enumeración de correos
            header('Location: ../../login.php?error=invalid_credentials');
            exit();
        }

    } else {
        error_log('Login prepare failed: ' . $conn->error);
        header('Location: ../../login.php?error=server_error');
        exit();
    }
}
?>