<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Incluimos PHPMailer
require '../../vendor/autoload.php';

// Incluimos la conexión a la base de datos
require 'connection.php';

// Función para enviar el correo electrónico
function sendEmail($to, $subject, $body) {
    $mail = new PHPMailer(true);

    try {
        // Configuración del servidor
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Set the SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'contacto.javafit@gmail.com'; // Your email
        $mail->Password = 'placeholder'; // Your email app password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('contacto.javafit@gmail.com', 'JavaFit');
        $mail->addAddress($to);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;

        $mail->send();
        echo 'El correo ha sido enviado exitosamente.';
    } catch (Exception $e) {
        error_log("PHPMailer Error: {$mail->ErrorInfo}"); // Log the error
        echo "No se pudo enviar el correo. Error: {$mail->ErrorInfo}";
    }
}

// Generar y enviar código de verificación
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['correo'] ?? '';

    if (!empty($email)) {
        $code = rand(100000, 999999); // Generar un código de 6 dígitos
        $expiration = date('Y-m-d H:i:s', time() + 300); // Establecer tiempo de expiración (5 minutos)

        // Guardar el código y el tiempo de expiración en la base de datos
        $stmt = $conn->prepare('UPDATE usuarios SET codigo = ?, codigo_expiracion = ? WHERE correo = ?');
        $stmt->bind_param('sss', $code, $expiration, $email);

        if ($stmt->execute()) {
            $subject = 'Código de verificación';
            $body = "Tu código de verificación es: $code. Este código es válido por 5 minutos.";
            sendEmail($email, $subject, $body);
        } else {
            error_log('Database Error: ' . $stmt->error); // Registrar error de base de datos
            echo 'Hubo un error al generar el código. Inténtalo de nuevo más tarde.';
        }

        $stmt->close();
        $conn->close();
    } else {
        echo 'El correo es obligatorio.';
    }
} else {
    echo 'Método de solicitud no permitido.';
}
?>