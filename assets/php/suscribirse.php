<?php
/* Author: Vsevolod Zyabkin */
require __DIR__ . '/connection.php';
require_once __DIR__ . '/../../vendor/autoload.php';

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

// Verificar que el plan existe y tiene un price_id válido
$stmt = $conn->prepare("SELECT id_plan, nombre, stripe_price_id FROM planes WHERE id_plan = ?");
$stmt->bind_param('i', $idPlan);
$stmt->execute();
$plan = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$plan || !$plan['stripe_price_id']) {
    header('Location: ../../planes.php?error=plan_invalido');
    exit();
}

\Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);

try {
    $base = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] .
        rtrim(dirname(dirname(dirname($_SERVER['SCRIPT_NAME']))), '/');

    $session = \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card'],
        'mode' => 'subscription',
        'line_items' => [
            [
                'price' => $plan['stripe_price_id'],
                'quantity' => 1,
            ]
        ],
        'metadata' => [
            'user_id' => $userId,
            'id_plan' => $idPlan,
        ],
        'success_url' => $base . '/assets/php/stripe_success.php?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url' => $base . '/planes.php?error=cancelado',
    ]);

    header('Location: ' . $session->url);
    exit();

} catch (\Exception $e) {
    header('Location: ../../planes.php?error=stripe');
    exit();
}