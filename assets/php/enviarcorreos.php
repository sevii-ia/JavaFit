<?php
// PHPMailer importes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Cargar variables de entorno
use Dotenv\Dotenv;

// Autocarga de Composer
require_once __DIR__ . '/../../vendor/autoload.php';

// Cargar .env
$dotenv = Dotenv::createImmutable(
    realpath(__DIR__ . '/../')
);
$dotenv->load();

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
        $mail->Username   = $_ENV['GMAIL_USER'];
        $mail->Password   = $_ENV['GMAIL_PASSWORD'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('contacto.javafit@gmail.com', 'JavaFit Web');
        $mail->addAddress($to);
        $mail->addReplyTo($fromEmail, $fromName);

        $mail->isHTML($isHtml);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        // Debug
        /*$mail->SMTPDebug = 2;
        $mail->Debugoutput = function($str, $level) {
            echo "Debug PHPMailer (level $level): $str<br>";
        };*/

        return $mail->send();
    } catch (Exception $e) {
        error_log('Mailer error: ' . $mail->ErrorInfo);
        return false;
    }
}
?>