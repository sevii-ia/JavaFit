<?php
// Incluimos la conexión
require_once __DIR__ . '/enviarcorreos.php';

// Verificamos que la solicitud sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

// Obtener y validar los datos del formulario
$firstName = trim($_POST['first-name'] ?? '');
$lastName  = trim($_POST['last-name'] ?? '');
$email     = trim($_POST['email'] ?? '');
$message   = trim($_POST['message'] ?? '');

if (!$firstName || !$lastName || !$email || !$message) {
    exit('Campos incompletos');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit('Email inválido');
}

// Preparar el contenido del correo
$subject = 'Nuevo mensaje desde la web';

$body = "
<h3>Nuevo mensaje</h3>
<p><strong>Nombre:</strong> {$firstName} {$lastName}</p>
<p><strong>Email:</strong> {$email}</p>
<p><strong>Mensaje:</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>
";

// Enviamos el correo
$sent = sendMail(
    'contacto.javafit@gmail.com',
    $email,
    "$firstName $lastName",
    $subject,
    $body,
    true
);

if ($sent) {
    $msg = "Mensaje enviado con éxito";
} else {
    $msg = "Error al enviar";
}

echo $msg;
exit;
?>