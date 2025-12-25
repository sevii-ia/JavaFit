<?php
// Incluimos la conexión
require 'connection.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Incluimos PHPMailer
require_once __DIR__ . '/../../vendor/autoload.php';

// Incluimos la configuración para enviar correos
require_once 'enviarcorreos.php';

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
            try {
                sendEmail($email, $subject, $body);
            } catch (Exception $e) {
                error_log("Error al enviar el correo de verificación: " . $e->getMessage());
                echo 'Hubo un error al enviar el correo. Inténtalo de nuevo más tarde.';
            }
        } else {
            error_log('Error en la base de datos: ' . $stmt->error); // Registrar error de base de datos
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