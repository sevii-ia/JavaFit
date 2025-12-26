<?php
// PHPMailer importes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Autocarga de Composer
require_once __DIR__ . '/../../vendor/autoload.php';

// Función para enviar correos
function sendMail(
    string $to,
    string $fromEmail,
    string $fromName,
    string $subject,
    string $body,
    bool $isHtml = true
): bool {
    $mail = new PHPMailer(true);

    // Configuración del servidor SMTP
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = getenv('GMAIL_USER');
        $mail->Password   = getenv('GMAIL_PASS');
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('contacto.javafit@gmail.com', 'JavaFit Web');
        $mail->addAddress($to);
        $mail->addReplyTo($fromEmail, $fromName);

        $mail->isHTML($isHtml);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        return $mail->send();
    } catch (Exception $e) {
        error_log('Mailer error: ' . $mail->ErrorInfo);
        return false;
    }
}