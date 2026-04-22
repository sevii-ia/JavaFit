<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/bootstrap.php';

use Dotenv\Dotenv;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

require_once __DIR__ . '/../../vendor/autoload.php';

$envFiles = ['.env.public'];
if (appIsLocalEnvironment()) {
    $envFiles[] = '.env.local';
}

$dotenv = Dotenv::createMutable(realpath(__DIR__ . '/../'), $envFiles, false);
$dotenv->load();

function codigoEmailHtml(string $code, string $intro, string $expira, string $aviso): string {
    return emailLayout('
      <h1 style="margin:0 0 8px;font-size:1.5rem;font-weight:800;color:#1e293b;">
        Codigo de verificacion
      </h1>
      <p style="margin:0 0 28px;color:#64748b;font-size:0.9rem;">' . $intro . '</p>

      <table cellpadding="0" cellspacing="0" role="presentation"
             style="width:100%;margin:0 0 24px;">
        <tr>
          <td style="background:#f1f5f9;border:2px dashed #6366f1;border-radius:12px;
                     padding:28px;text-align:center;">
            <p style="margin:0 0 6px;font-size:0.78rem;font-weight:700;color:#94a3b8;
                       text-transform:uppercase;letter-spacing:1.5px;">Tu codigo</p>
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
              <strong>' . $expira . '</strong>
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
          <tr>
            <td style="background:#6366f1;padding:30px 40px;text-align:center;">
              <span style="font-size:1.9rem;font-weight:900;color:#ffffff;
                           letter-spacing:-0.5px;font-family:\'Helvetica Neue\',Arial,sans-serif;">
                Java<span style="color:#c7d2fe;">Fit</span>
              </span>
            </td>
          </tr>
          <tr>
            <td style="padding:40px 40px 32px;color:#1e293b;
                       font-family:\'Helvetica Neue\',Arial,sans-serif;font-size:0.95rem;
                       line-height:1.7;">
              ' . $content . '
            </td>
          </tr>
          <tr>
            <td style="background:#f8fafc;border-top:1px solid #e2e8f0;
                       padding:20px 40px;text-align:center;">
              <p style="margin:0;font-size:0.78rem;color:#94a3b8;">
                &copy; ' . date('Y') . ' JavaFit &mdash; Tu plataforma de fitness personalizado.<br>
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

function buildMailTransport(string $prefix = 'MAIL_'): ?array {
    $driver = $_ENV[$prefix . 'DRIVER'] ?? 'smtp';
    $user = trim($_ENV[$prefix . 'USER'] ?? '');
    $host = trim($_ENV[$prefix . 'HOST'] ?? '');
    $password = $_ENV[$prefix . 'PASSWORD'] ?? '';
    $fromName = trim($_ENV[$prefix . 'FROM_NAME'] ?? ($_ENV['MAIL_FROM_NAME'] ?? 'JavaFit'));
    $fromAddress = trim(
        $_ENV[$prefix . 'FROM_ADDRESS']
        ?? $_ENV[$prefix . 'FROM_EMAIL']
        ?? ($prefix !== 'MAIL_' ? ($_ENV['MAIL_FROM_ADDRESS'] ?? $_ENV['MAIL_FROM_EMAIL'] ?? '') : '')
    );
    $port = (int)($_ENV[$prefix . 'PORT'] ?? 0);
    $label = trim($_ENV[$prefix . 'LABEL'] ?? '');

    if ($driver !== 'mail' && ($host === '' || $port <= 0 || $user === '')) {
        return null;
    }

    return [
        'label' => $label !== '' ? $label : rtrim($prefix, '_'),
        'driver' => $driver,
        'host' => $host,
        'port' => $port,
        'user' => $user,
        'password' => $password,
        'from_name' => $fromName,
        'from_address' => $fromAddress,
    ];
}

function mailTransports(): array {
    $transports = [];

    $primary = buildMailTransport('MAIL_');
    if ($primary !== null) {
        $transports[] = $primary;
    }

    $fallback = buildMailTransport('MAIL_FALLBACK_');
    if ($fallback !== null) {
        $transports[] = $fallback;
    }

    return $transports;
}

function configureMailerTransport(PHPMailer $mail, array $transport): void {
    if ($transport['driver'] === 'mail') {
        $mail->isMail();
    } else {
        $mail->isSMTP();
        $mail->Host = $transport['host'];
        $mail->Port = (int)$transport['port'];
        $mail->Timeout = 10;

        if ($mail->Port === 25) {
            $mail->SMTPAuth = false;
            $mail->SMTPSecure = '';
        } else {
            $mail->SMTPAuth = true;
            $mail->Username = $transport['user'];
            $mail->Password = $transport['password'];
            $mail->SMTPSecure = $mail->Port === 465
                ? PHPMailer::ENCRYPTION_SMTPS
                : PHPMailer::ENCRYPTION_STARTTLS;
        }
    }

    $fromAddress = $transport['from_address'] !== ''
        ? $transport['from_address']
        : ($transport['user'] !== '' ? $transport['user'] : ($_ENV['MAIL_USER'] ?? ''));
    $mail->setFrom($fromAddress, $transport['from_name']);

    if ($transport['user'] !== '' && strcasecmp($transport['user'], $fromAddress) !== 0) {
        $mail->Sender = $transport['user'];
    }
}

function sendMail(
    string $to,
    string $fromEmail,
    string $fromName,
    string $subject,
    string $body,
    bool $isHtml = true
) {
    $transports = mailTransports();
    if ($transports === []) {
        appLog('mail', 'No mail transports configured', [
            'to' => $to,
            'subject' => $subject,
        ]);
        return 'No mail transports configured';
    }

    $lastError = 'Unknown mail error';

    foreach ($transports as $index => $transport) {
        $mail = new PHPMailer(true);

        try {
            configureMailerTransport($mail, $transport);
            $mail->CharSet = 'UTF-8';
            $mail->addAddress($to);
            $mail->addReplyTo($fromEmail, $fromName);
            $mail->isHTML($isHtml);
            $mail->Subject = $subject;
            $mail->Body = $body;

            if ($mail->send()) {
                if ($index > 0) {
                    appLog('mail', 'Fallback transport succeeded', [
                        'transport' => $transport['label'],
                        'to' => $to,
                        'subject' => $subject,
                    ]);
                }
                return true;
            }
        } catch (Exception $e) {
            $lastError = $mail->ErrorInfo ?: $e->getMessage();
            appLog('mail', 'Mailer transport failed', [
                'transport' => $transport['label'],
                'host' => $transport['host'],
                'port' => $transport['port'],
                'error' => $lastError,
                'exception' => $e->getMessage(),
                'to' => $to,
                'subject' => $subject,
            ]);
        }
    }

    return $lastError;
}

function sendMailBatch(
    array $recipients,
    string $fromEmail,
    string $fromName,
    string $subject,
    string $body,
    bool $isHtml = true
): array {
    $transports = mailTransports();
    if ($transports === []) {
        appLog('mail', 'No mail transports configured for batch', [
            'subject' => $subject,
            'recipients' => count($recipients),
        ]);

        return [
            'sent' => 0,
            'failed' => count($recipients),
        ];
    }

    $mailers = [];
    foreach ($transports as $index => $transport) {
        $mail = new PHPMailer(true);
        configureMailerTransport($mail, $transport);
        $mail->CharSet = 'UTF-8';
        $mail->isHTML($isHtml);
        $mail->Subject = $subject;
        $mail->Body = $body;
        $mail->addReplyTo($fromEmail, $fromName);

        if ($transport['driver'] !== 'mail') {
            $mail->SMTPKeepAlive = true;
        }

        $mailers[$index] = $mail;
    }

    $sent = 0;
    $failed = 0;

    foreach ($recipients as $recipient) {
        $to = (string)($recipient['correo'] ?? '');
        $delivered = false;

        foreach ($transports as $index => $transport) {
            $mail = $mailers[$index];

            try {
                $mail->clearAddresses();
                $mail->clearCCs();
                $mail->clearBCCs();
                $mail->addAddress($to);

                if ($mail->send()) {
                    if ($index > 0) {
                        appLog('mail', 'Fallback transport succeeded', [
                            'transport' => $transport['label'],
                            'to' => $to,
                            'subject' => $subject,
                        ]);
                    }

                    $delivered = true;
                    break;
                }
            } catch (Exception $e) {
                $lastError = $mail->ErrorInfo ?: $e->getMessage();
                appLog('mail', 'Mailer transport failed', [
                    'transport' => $transport['label'],
                    'host' => $transport['host'],
                    'port' => $transport['port'],
                    'error' => $lastError,
                    'exception' => $e->getMessage(),
                    'to' => $to,
                    'subject' => $subject,
                ]);
            }
        }

        if ($delivered) {
            $sent++;
        } else {
            $failed++;
        }
    }

    foreach ($mailers as $mailer) {
        if ($mailer->Mailer === 'smtp') {
            $mailer->smtpClose();
        }
    }

    return [
        'sent' => $sent,
        'failed' => $failed,
    ];
}
?>
