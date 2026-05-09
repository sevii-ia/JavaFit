<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/enviarcorreos.php';
$conn = appDbConnection();

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metodo no permitido']);
    exit;
}

verifyCsrf();

$firstName = trim($_POST['first-name'] ?? '');
$lastName = trim($_POST['last-name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($firstName === '' || $lastName === '' || $email === '' || $message === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Campos incompletos']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Email invalido']);
    exit;
}

$subject = 'Nuevo mensaje de contacto - JavaFit';
$body = emailLayout('
  <h1 style="margin:0 0 8px;font-size:1.4rem;font-weight:800;color:#1e293b;">
    Nuevo mensaje de contacto
  </h1>
  <p style="margin:0 0 28px;color:#64748b;font-size:0.9rem;">
    Alguien ha enviado un mensaje desde el formulario de contacto de la web.
  </p>

  <table cellpadding="0" cellspacing="0" role="presentation"
         style="width:100%;border-collapse:collapse;margin:0 0 24px;">
    <tr>
      <td style="padding:12px 16px;background:#f8fafc;border-bottom:1px solid #e2e8f0;
                 font-size:0.8rem;font-weight:700;color:#94a3b8;
                 text-transform:uppercase;letter-spacing:1px;width:30%;">Nombre</td>
      <td style="padding:12px 16px;background:#f8fafc;border-bottom:1px solid #e2e8f0;
                 font-size:0.95rem;color:#1e293b;font-weight:600;">
        ' . htmlspecialchars($firstName . ' ' . $lastName) . '
      </td>
    </tr>
    <tr>
      <td style="padding:12px 16px;border-bottom:1px solid #e2e8f0;
                 font-size:0.8rem;font-weight:700;color:#94a3b8;
                 text-transform:uppercase;letter-spacing:1px;">Email</td>
      <td style="padding:12px 16px;border-bottom:1px solid #e2e8f0;
                 font-size:0.95rem;color:#6366f1;">
        <a href="mailto:' . htmlspecialchars($email) . '"
           style="color:#6366f1;text-decoration:none;">' . htmlspecialchars($email) . '</a>
      </td>
    </tr>
  </table>

  <p style="margin:0 0 10px;font-size:0.8rem;font-weight:700;color:#94a3b8;
             text-transform:uppercase;letter-spacing:1px;">Mensaje</p>
  <table cellpadding="0" cellspacing="0" role="presentation" style="width:100%;">
    <tr>
      <td style="background:#f1f5f9;border-left:4px solid #6366f1;border-radius:0 8px 8px 0;
                 padding:16px 20px;">
        <p style="margin:0;font-size:0.9rem;color:#334155;line-height:1.7;">
          ' . nl2br(htmlspecialchars($message)) . '
        </p>
      </td>
    </tr>
  </table>
');

$sent = sendMail(
    $_ENV['MAIL_USER'],
    $email,
    "{$firstName} {$lastName}",
    $subject,
    $body,
    true
);

if ($sent === true) {
    echo json_encode(['success' => true, 'message' => 'Mensaje enviado con exito']);
    exit;
}

appLog('mail', 'Contact form mail failed', [
    'email' => $email,
    'error' => is_string($sent) ? $sent : 'unknown',
]);
http_response_code(502);
echo json_encode(['success' => false, 'message' => 'No se pudo enviar el mensaje']);
