<?php
/* Author: Vsevolod Zyabkin */
require __DIR__ . '/connection.php';
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/stripe_utils.php';

$conn = appDbConnection();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

$sessionId = $_GET['session_id'] ?? '';
if ($sessionId === '') {
    header('Location: ../../planes.php?error=1');
    exit();
}

try {
    $session = stripeClient()->checkout->sessions->retrieve($sessionId);
    $paymentStatus = stripeStringField($session, 'payment_status');
    $context = stripeResolveCheckoutContext($conn, $session);
    $userId = (int) $context['user_id'];
    $idPlan = (int) $context['id_plan'];
    $stripeSubId = (string) $context['stripe_subscription_id'];

    if ($paymentStatus !== 'paid' || $userId <= 0 || $idPlan <= 0 || $stripeSubId === '') {
        header('Location: ../../planes.php?error=1');
        exit();
    }

    if ($userId !== (int) $_SESSION['user_id']) {
        header('Location: ../../planes.php?error=1');
        exit();
    }

    if (!stripeActivateSubscription($conn, $userId, $idPlan, $stripeSubId)) {
        header('Location: ../../planes.php?error=1');
        exit();
    }

    $stmt = $conn->prepare("SELECT nombre, max_rutinas, acceso_ejercicios FROM planes WHERE id_plan = ?");
    $stmt->bind_param('i', $idPlan);
    $stmt->execute();
    $plan = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $_SESSION['id_plan'] = $idPlan;
    $_SESSION['plan_nombre'] = $plan['nombre'] ?? '';
    $_SESSION['plan_max_rutinas'] = isset($plan['max_rutinas']) && $plan['max_rutinas'] !== null
        ? (int) $plan['max_rutinas']
        : null;
    $_SESSION['plan_ejercicios'] = $plan['acceso_ejercicios'] ?? 'ninguno';
} catch (Throwable $e) {
    appLog('stripe', 'Stripe success handler failed', [
        'session_id' => $sessionId,
        'error' => $e->getMessage(),
    ]);
    header('Location: ../../planes.php?error=1');
    exit();
}

header('Location: ../../planes.php?success=1');
exit();
