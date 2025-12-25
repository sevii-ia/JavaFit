<?php
// PhpMailer importes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Incluimos PHPMailer
require_once __DIR__ . '/../../vendor/autoload.php';

// Función para enviar el correo electrónico
function sendEmail($to, $subject, $body) {
    $mail = new PHPMailer(true);

    try {
        // Configuración del servidor
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Servidor SMTP de Gmail
        $mail->SMTPAuth = true;
        $mail->Username = 'contacto.javafit@gmail.com'; // Tu correo electrónico
        $mail->Password = 'placeholder'; // Tu contraseña de aplicación
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Remitente y destinatario
        $mail->setFrom('contacto.javafit@gmail.com', 'JavaFit');
        $mail->addAddress($to);

        // Contenido del correo
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;

        $mail->send();
    } catch (Exception $e) {
        error_log("PHPMailer Error: {$mail->ErrorInfo}"); // Log del error
        throw new Exception("No se pudo enviar el correo. Error: {$mail->ErrorInfo}");
    }
}
?>