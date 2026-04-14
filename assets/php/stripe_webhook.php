<?php
/* Author: Vsevolod Zyabkin */
require_once 'assets/php/connection.php';
require_once 'vendor/autoload.php';

$payload = file_get_contents('php://input');
$sig     = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

try {
    $event = \Stripe\Webhook::constructEvent($payload, $sig, $_ENV['STRIPE_WEBHOOK_SECRET']);
} catch (\Exception $e) {
    http_response_code(400);
    exit();
}

// Pago exitoso
if ($event->type === 'checkout.session.completed') {
    $session     = $event->data->object;
    $userId      = (int)$session->metadata->user_id;
    $idPlan      = (int)$session->metadata->id_plan;
    $stripeSubId = $session->subscription;

    // Verificar que no está ya procesado (por si stripe_success.php llegó antes)
    $stmt = $conn->prepare("SELECT id_suscripcion FROM suscripciones WHERE stripe_subscription_id = ?");
    $stmt->bind_param('s', $stripeSubId);
    $stmt->execute();
    $existe = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$existe) {
        $stmt = $conn->prepare("UPDATE suscripciones SET estado = 'cancelado' WHERE id_usuario = ? AND estado = 'activo'");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $stmt->close();

        $hoy      = date('Y-m-d');
        $fechaFin = date('Y-m-d', strtotime('+30 days'));
        $stmt = $conn->prepare("INSERT INTO suscripciones (id_usuario, id_plan, estado, fecha_inicio, fecha_fin, stripe_subscription_id) VALUES (?, ?, 'activo', ?, ?, ?)");
        $stmt->bind_param('iisss', $userId, $idPlan, $hoy, $fechaFin, $stripeSubId);
        $stmt->execute();
        $stmt->close();
    }
}

// Suscripción cancelada desde Stripe (o expirada)
if ($event->type === 'customer.subscription.deleted') {
    $sub         = $event->data->object;
    $stripeSubId = $sub->id;

    $stmt = $conn->prepare("UPDATE suscripciones SET estado = 'cancelado' WHERE stripe_subscription_id = ?");
    $stmt->bind_param('s', $stripeSubId);
    $stmt->execute();
    $stmt->close();
}

http_response_code(200);
