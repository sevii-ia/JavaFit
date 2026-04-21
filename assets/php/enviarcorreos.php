<?php
/* Author: Vsevolod Zyabkin */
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

// Función para generar el HTML del correo con el código de verificación
function codigoEmailHtml(string $code, string $intro, string $expira, string $aviso): string {
    return emailLayout('
      <h1 style="margin:0 0 8px;font-size:1.5rem;font-weight:800;color:#1e293b;">
        Código de verificación 🔐
      </h1>
      <p style="margin:0 0 28px;color:#64748b;font-size:0.9rem;">' . $intro . '</p>

      <table cellpadding="0" cellspacing="0" role="presentation"
             style="width:100%;margin:0 0 24px;">
        <tr>
          <td style="background:#f1f5f9;border:2px dashed #6366f1;border-radius:12px;
                     padding:28px;text-align:center;">
            <p style="margin:0 0 6px;font-size:0.78rem;font-weight:700;color:#94a3b8;
                       text-transform:uppercase;letter-spacing:1.5px;">Tu código</p>
            <span style="font-size:2.8rem;font-weight:900;letter-spacing:10px;
                         color:#6366f1;font-family:monospace;">' . $code . '</span>
          </td>
        </tr>
      </table>

      <table cellpadding="0" cellspacing="0" role="presentation"
             style="background:#fef9c3;border-radius:8px;padding:14px 18px;
                    margin:0 0 20px;width:100%;box-sizing:border-box;">
        <tr>
          <td>
            <p style="margin:0;font-size:0.85rem;color:#854d0e;">
              ⏱️ <strong>' . $expira . '</strong>
            </p>
          </td>
        </tr>
      </table>

      <p style="margin:0;font-size:0.85rem;color:#94a3b8;">' . $aviso . '</p>
    ');
}

function emailLayout(string $content): string {
    return '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:\'Helvetica Neue\',Arial,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" role="presentation"
         style="background:#f1f5f9;padding:40px 16px;">
    <tr>
      <td align="center">
        <table width="600" cellpadding="0" cellspacing="0" role="presentation"
               style="max-width:600px;width:100%;background:#ffffff;border-radius:14px;
                      overflow:hidden;box-shadow:0 4px 32px rgba(0,0,0,0.09);">

          <!-- Header -->
          <tr>
            <td style="background:#6366f1;padding:30px 40px;text-align:center;">
              <span style="font-size:1.9rem;font-weight:900;color:#ffffff;
                           letter-spacing:-0.5px;font-family:\'Helvetica Neue\',Arial,sans-serif;">
                Java<span style="color:#c7d2fe;">Fit</span>
              </span>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding:40px 40px 32px;color:#1e293b;
                       font-family:\'Helvetica Neue\',Arial,sans-serif;font-size:0.95rem;
                       line-height:1.7;">
              ' . $content . '
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background:#f8fafc;border-top:1px solid #e2e8f0;
                       padding:20px 40px;text-align:center;">
              <p style="margin:0;font-size:0.78rem;color:#94a3b8;">
                © ' . date('Y') . ' JavaFit &mdash; Tu plataforma de fitness personalizado.<br>
                Si no solicitaste este correo, puedes ignorarlo de forma segura.
              </p>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>';
}

// ── Función para enviar correos
function sendMail(
    string $to,
    string $fromEmail,
    string $fromName,
    string $subject,
    string $body,
    bool $isHtml = true
) {
    $mail = new PHPMailer(true);

    try {
        $driver = $_ENV['MAIL_DRIVER'] ?? 'smtp';
        if ($driver === 'mail') {
            $mail->isMail();
        } else {
            $mail->isSMTP();
            $mail->Host    = $_ENV['MAIL_HOST'];
            $mail->Port    = (int)$_ENV['MAIL_PORT'];
            $mail->Timeout = 10;
            if ($mail->Port === 25) {
                $mail->SMTPAuth   = false;
                $mail->SMTPSecure = '';
            } else {
                $mail->SMTPAuth   = true;
                $mail->Username   = $_ENV['MAIL_USER'];
                $mail->Password   = $_ENV['MAIL_PASSWORD'];
                $mail->SMTPSecure = $mail->Port === 465
                    ? PHPMailer::ENCRYPTION_SMTPS
                    : PHPMailer::ENCRYPTION_STARTTLS;
            }
        }
        $mail->CharSet = 'UTF-8';


        $mail->setFrom($_ENV['MAIL_USER'], $_ENV['MAIL_FROM_NAME']);
        $mail->addAddress($to);
        $mail->addReplyTo($fromEmail, $fromName);

        $mail->isHTML($isHtml);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        return $mail->send();
    } catch (Exception $e) {
        error_log('Mailer error: ' . $mail->ErrorInfo);
        return $mail->ErrorInfo;
    }
}
?>