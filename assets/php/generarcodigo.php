<?php
// Incluimos la conexión
require_once 'connection.php';

// Importar PHPMailer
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
        // Verificar si ya existe un código válido
        $stmt = $conn->prepare('SELECT codigo, codigo_expiracion FROM usuarios WHERE correo = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $currentTime = time();

            if ($currentTime <= strtotime($row['codigo_expiracion'])) {
                $message = "Ya existe un código válido. Por favor, revisa tu correo.";
                $stmt->close();
                $conn->close();
                echo htmlspecialchars($message); // Output plain text response
                exit();
            }
        }

        // Generar nuevo código
        $code = rand(100000, 999999); // Generar un código de 6 dígitos
        $expiration = date('Y-m-d H:i:s', time() + 300); // Establecer tiempo de expiración (5 minutos)

        $stmt = $conn->prepare('UPDATE usuarios SET codigo = ?, codigo_expiracion = ? WHERE correo = ?');
        $stmt->bind_param('sss', $code, $expiration, $email);

        if ($stmt->execute()) {
            $fromEmail = 'contacto.javafit@gmail.com';
            $fromName  = 'JavaFit Web';
            $subject   = 'Código de verificación';
            $body      = "Tu código de verificación es: $code. Este código es válido por 5 minutos.";

            try {
                if(sendMail($email, $fromEmail, $fromName, $subject, $body)) {
                    $message = "Correo enviado correctamente a $email";
                } else {
                    $message = "Error al enviar correo";
                }
            } catch (Exception $e) {
                $message = "Excepción PHPMailer: " . htmlspecialchars($e->getMessage());
            }
        } else {
            error_log('Error en la base de datos: ' . $stmt->error);
            $message = "Hubo un error al generar el código. Inténtalo de nuevo más tarde.";
        }

        $stmt->close();
        $conn->close();
        echo htmlspecialchars($message);
    } else {
        $message = "El correo es obligatorio.";
        echo htmlspecialchars($message);
    }
} else {
    $message = "Método de solicitud no permitido.";
    echo htmlspecialchars($message);
}
?>