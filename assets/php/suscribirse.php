<?php
/* Author: Vsevolod Zyabkin */
require __DIR__ . '/connection.php';
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/stripe_utils.php';

$conn = appDbConnection();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../planes.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../planes.php');
    exit();
}

verifyCsrf();

$idPlan = (int) ($_POST['id_plan'] ?? 0);
$userId = (int) $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT id_plan, nombre, stripe_price_id FROM planes WHERE id_plan = ?");
$stmt->bind_param('i', $idPlan);
$stmt->execute();
$plan = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$plan || empty($plan['stripe_price_id'])) {
    header('Location: ../../planes.php?error=plan_invalido');
    exit();
}

try {
    $session = stripeClient()->checkout->sessions->create([
        'payment_method_types' => ['card'],
        'mode' => 'subscription',
        'line_items' => [
            [
                'price' => $plan['stripe_price_id'],
                'quantity' => 1,
            ],
        ],
        'client_reference_id' => (string) $userId,
        'metadata' => [
            'user_id' => (string) $userId,
            'id_plan' => (string) $idPlan,
        ],
        'success_url' => appAbsoluteUrl('assets/php/stripe_success.php') . '?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url' => appAbsoluteUrl('planes.php') . '?error=cancelado',
    ]);

    $checkoutUrl = stripeStringField($session, 'url');
    if ($checkoutUrl === '') {
        header('Location: ../../planes.php?error=stripe');
        exit();
    }

    header('Location: ' . $checkoutUrl);
    exit();
} catch (Throwable $e) {
    appLog('stripe', 'Stripe checkout session creation failed', [
        'user_id' => $userId,
        'id_plan' => $idPlan,
        'error' => $e->getMessage(),
    ]);
    header('Location: ../../planes.php?error=stripe');
    exit();
}
