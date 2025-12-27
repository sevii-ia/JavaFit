<?php
// Incluimos la conexión
require_once 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recuperar datos del formulario
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm-password'];
    $telefono = trim($_POST['telefono']);
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $genero = trim($_POST['genero']);
    $fechaNacimiento = $_POST['fecha-nacimiento'];
    $altura = (float)$_POST['altura'];
    $peso = (float)$_POST['peso'];

    // Rol por defecto para nuevos usuarios
    $role = 'user';

    // Validar fecha de nacimiento
    $currentDate = date('Y-m-d');
    $minDate = date('Y-m-d', strtotime('-120 years'));
    if ($fechaNacimiento > $currentDate || $fechaNacimiento < $minDate) {
        die('Error: La fecha de nacimiento debe estar entre ' . $minDate . ' y ' . $currentDate . '.');
    }

    // Validar altura
    if ($altura <= 0 || $altura > 3.00) {
        die('Error: La altura debe estar entre 0 y 3.00 metros.');
    }

    // Validar peso
    if ($peso <= 0 || $peso > 500) {
        die('Error: El peso debe estar entre 0 y 500 kilogramos.');
    }

    // Revisar si el usuario ya existe
    $checkUserSql = "SELECT id_usuario FROM usuarios WHERE correo = ?";
    if ($stmt = $conn->prepare($checkUserSql)) {
        $stmt->bind_param('s', $correo);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            header('Location: ../../registrar.php?error=user_exists');
            exit();
        }

        $stmt->close();
    } else {
        header('Location: ../../registrar.php?error=query_error');
        exit();
    }

    // Validar que las contraseñas coincidan
    if ($password !== $confirmPassword) {
        header('Location: ../../registrar.php?error=password_mismatch');
        exit();
    }

    // Hashear la contraseña
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $quiereNewsletter = isset($_POST['quiere_newsletter']) ? 1 : 0;
    $fotoPath = isset($_FILES['foto_path']) && $_FILES['foto_path']['error'] === UPLOAD_ERR_OK
        ? '../uploads/' . basename($_FILES['foto_path']['name'])
        : null;
    $bloqueado = 0;

    $uploadDir = '../assets/uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $fotoPath = null;
    if (isset($_FILES['foto_path']) && $_FILES['foto_path']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['foto_path']['name'], PATHINFO_EXTENSION);
        $safeEmail = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $correo);
        $destination = $uploadDir . $safeEmail . '.' . $ext;
        if (!move_uploaded_file($_FILES['foto_path']['tmp_name'], $destination)) {
            die('Error: No se pudo guardar la foto de perfil.');
        }
        $fotoPath = 'assets/uploads/' . $safeEmail . '.' . $ext;
    }

    // Preparar la consulta SQL para insertar los datos del usuario
    $sql = "INSERT INTO usuarios (correo, password_hash, telefono, nombre, apellido, genero, fecha_nacimiento, altura, peso, role, quiere_newsletter, foto_path, bloqueado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $conn->prepare($sql)) {
        // Corregir la llamada a bind_param para que coincida con la consulta SQL
        $stmt->bind_param('sssssssdsssii', $correo, $hashedPassword, $telefono, $nombre, $apellido, $genero, $fechaNacimiento, $altura, $peso, $role, $quiereNewsletter, $fotoPath, $bloqueado);

        // Ejecutar la consulta
        if ($stmt->execute()) {
            // Redirigir a la página de login tras un registro exitoso
            header('Location: ../../login.php');
            exit();
        } else {
            echo 'Error: No se pudo registrar el usuario. ' . $stmt->error;
        }

        $stmt->close();
    } else {
        echo 'Error: No se pudo preparar la consulta.';
    }

    // Cerrar la conexión a la base de datos
    $conn->close();
}
?>