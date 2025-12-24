<?php

require_once 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recuperar datos del formulario
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];

    // Preparar la consulta SQL para obtener los datos del usuario
    $sql = "SELECT id_usuario, password_hash FROM usuarios WHERE correo = ?";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param('s', $correo);

        // Ejecutar la consulta
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verificar la contraseña
            if (password_verify($password, $user['password_hash'])) {
                // Iniciar sesión y almacenar el ID del usuario
                session_start();
                $_SESSION['user_id'] = $user['id_usuario'];

                // Redirigir a perfil.php si el inicio de sesión es exitoso
                header('Location: ../../perfil.php');
                exit();
            } else {
                echo 'Error: Contraseña incorrecta.';
            }
        } else {
            echo 'Error: No se encontró una cuenta con ese correo electrónico.';
        }

        $stmt->close();
    } else {
        echo 'Error: No se pudo preparar la consulta.';
    }

    // Cerrar la conexión a la base de datos
    $conn->close();
}
?>