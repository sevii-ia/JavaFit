<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/stripe_utils.php';
$conn = appDbConnection();

$payload = file_get_contents('php://input');
$sig = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

try {
    $event = \Stripe\Webhook::constructEvent($payload, $sig, $_ENV['STRIPE_WEBHOOK_SECRET']);
} catch (\Exception $e) {
    stripeLogWebhookIssue('Invalid webhook payload', [
        'error' => $e->getMessage(),
        'signature_present' => $sig !== '',
        'payload_length' => strlen($payload),
        'payload' => $payload,
    ]);
    http_response_code(400);
    exit();
}

if ($event->type === 'checkout.session.completed') {
    $session = $event->data->object;
    $context = stripeResolveCheckoutContext($conn, $session);
    $userId = (int) $context['user_id'];
    $idPlan = (int) $context['id_plan'];
    $stripeSubId = (string) $context['stripe_subscription_id'];

    if ($userId <= 0 || $idPlan <= 0 || $stripeSubId === '') {
        stripeLogWebhookIssue('Incomplete checkout.session.completed context', [
            'user_id' => $userId,
            'id_plan' => $idPlan,
            'stripe_subscription_id' => $stripeSubId,
            'event_id' => stripeStringField($event, 'id'),
            'payload' => $payload,
        ]);
        http_response_code(400);
        exit();
    }

    if (!stripeActivateSubscription($conn, $userId, $idPlan, $stripeSubId)) {
        stripeLogWebhookIssue('Subscription activation failed from webhook', [
            'user_id' => $userId,
            'id_plan' => $idPlan,
            'stripe_subscription_id' => $stripeSubId,
            'event_id' => stripeStringField($event, 'id'),
        ]);
        http_response_code(500);
        exit();
    }
}

if ($event->type === 'customer.subscription.deleted') {
    $sub = $event->data->object;
    $stripeSubId = stripeStringField($sub, 'id');

    if ($stripeSubId === '') {
        stripeLogWebhookIssue('Missing subscription id in customer.subscription.deleted', [
            'event_id' => stripeStringField($event, 'id'),
            'payload' => $payload,
        ]);
        http_response_code(400);
        exit();
    }

    $stmt = $conn->prepare("UPDATE suscripciones SET estado = 'cancelado' WHERE stripe_subscription_id = ?");
    $stmt->bind_param('s', $stripeSubId);
    $stmt->execute();
    $stmt->close();
}

http_response_code(200);
