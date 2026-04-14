<?php
/* Author: Vsevolod Zyabkin */
require_once 'connection.php';
require_once 'enviarcorreos.php';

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
    if ($altura <= 0 || $altura > 300) {
        die('Error: La altura debe estar entre 0 y 3 metros.');
    }

    // Validar peso
    if ($peso <= 0 || $peso > 200) {
        die('Error: El peso debe estar entre 0 y 200 kilogramos.');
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
    $bloqueado = 0;

    // Manejo de la foto de perfil
    $fotoPath = null;
    if (isset($_FILES['foto_path']) && $_FILES['foto_path']['error'] === UPLOAD_ERR_OK) {
        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $allowedExts  = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        $finfo    = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($_FILES['foto_path']['tmp_name']);
        $ext      = strtolower(pathinfo($_FILES['foto_path']['name'], PATHINFO_EXTENSION));

        if (!in_array($mimeType, $allowedMimes, true) || !in_array($ext, $allowedExts, true)) {
            header('Location: ../../registrar.php?error=invalid_file');
            exit();
        }

        $uploadDir = __DIR__ . '/../../assets/uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $safeEmail = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $correo);
        $fileName = $safeEmail . '.' . $ext;
        $destination = $uploadDir . $fileName;
        if (!move_uploaded_file($_FILES['foto_path']['tmp_name'], $destination)) {
            header('Location: ../../registrar.php?error=upload_error');
            exit();
        }
        $fotoPath = 'assets/uploads/' . $fileName;
    }

    // Preparar la consulta SQL para insertar los datos del usuario
    $sql = "INSERT INTO usuarios (correo, password_hash, telefono, nombre, apellido, genero, fecha_nacimiento, altura, peso, role, quiere_newsletter, foto_path, bloqueado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $conn->prepare($sql)) {
        // Corregir la llamada a bind_param para que coincida con la consulta SQL
        $stmt->bind_param('sssssssddsisi', $correo, $hashedPassword, $telefono, $nombre, $apellido, $genero, $fechaNacimiento, $altura, $peso, $role, $quiereNewsletter, $fotoPath, $bloqueado);

        // Ejecutar la consulta
        if ($stmt->execute()) {
            // Enviar correo de bienvenida
            $subject = '¡Bienvenido a JavaFit, ' . $nombre . '!';
            $body = emailLayout('
              <h1 style="margin:0 0 8px;font-size:1.6rem;font-weight:800;color:#1e293b;">
                ¡Hola, ' . htmlspecialchars($nombre) . '! 👋
              </h1>
              <p style="margin:0 0 24px;color:#64748b;font-size:0.9rem;font-weight:600;
                         text-transform:uppercase;letter-spacing:1px;">Bienvenido a JavaFit</p>

              <p style="margin:0 0 20px;color:#334155;">
                Estamos emocionados de tenerte aquí. Tu cuenta ha sido creada correctamente
                y ya puedes empezar a diseñar tu rutina de entrenamiento personalizada.
              </p>

              <table cellpadding="0" cellspacing="0" role="presentation"
                     style="background:#f1f5f9;border-radius:10px;padding:20px 24px;
                            margin:0 0 28px;width:100%;box-sizing:border-box;">
                <tr>
                  <td>
                    <p style="margin:0 0 6px;font-size:0.8rem;font-weight:700;
                               color:#94a3b8;text-transform:uppercase;letter-spacing:1px;">
                      Tu cuenta
                    </p>
                    <p style="margin:0;font-size:1rem;color:#1e293b;font-weight:600;">
                      ' . htmlspecialchars($correo) . '
                    </p>
                  </td>
                </tr>
              </table>

              <table cellpadding="0" cellspacing="0" role="presentation" style="width:100%;">
                <tr>
                  <td style="padding:14px 28px;background:#6366f1;border-radius:8px;
                             text-align:center;">
                    <a href="https://javafit.com/rutina.php"
                       style="color:#ffffff;font-weight:700;font-size:0.95rem;
                              text-decoration:none;display:inline-block;">
                      Crear mi rutina &rarr;
                    </a>
                  </td>
                </tr>
              </table>

              <p style="margin:28px 0 0;font-size:0.85rem;color:#94a3b8;">
                Si no creaste esta cuenta, puedes ignorar este mensaje.
              </p>
            ');
            sendMail($correo, 'contacto.javafit@gmail.com', 'JavaFit Web', $subject, $body);

            // Redireccionar al login, preservando el destino de retorno si está presente
            $returnTo = isset($_POST['return']) && $_POST['return'] === 'rutina' ? '?return=rutina' : '';
            header('Location: ../../login.php' . $returnTo);
            exit();
        } else {
            error_log('Error al registrar usuario: ' . $stmt->error);
            header('Location: ../../registrar.php?error=register_error');
            exit();
        }

    } else {
        echo 'Error: No se pudo preparar la consulta.';
    }

    $conn->close();
}
?>