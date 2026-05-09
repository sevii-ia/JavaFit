<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/stripe_utils.php';

$conn = appDbConnection();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../planes.php');
    exit();
}

verifyCsrf();

$userId = (int) $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT stripe_subscription_id
     FROM suscripciones
     WHERE id_usuario = ? AND estado = 'activo'"
);
$stmt->bind_param('i', $userId);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($row && !empty($row['stripe_subscription_id'])) {
    try {
        $subscriptionId = (string) $row['stripe_subscription_id'];
        stripeClient()->subscriptions->cancel($subscriptionId, []);
    } catch (Throwable $e) {
        appLog('stripe', 'No se pudo cancelar la suscripcion en Stripe', [
            'user_id' => $userId,
            'stripe_subscription_id' => $subscriptionId,
            'error' => $e->getMessage(),
        ]);
        header('Location: ../../planes.php?error=stripe_cancel');
        exit();
    }
}

try {
    $conn->begin_transaction();
    $stmt = $conn->prepare(
        "UPDATE suscripciones
         SET estado = 'cancelado'
         WHERE id_usuario = ? AND estado = 'activo'"
    );
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $stmt->close();
    $conn->commit();
} catch (Throwable $e) {
    $conn->rollback();
    appLog('stripe', 'No se pudo cancelar la suscripcion en BD', [
        'user_id' => $userId,
        'error' => $e->getMessage(),
    ]);
    header('Location: ../../planes.php?error=cancel_local');
    exit();
}

header('Location: ../../planes.php?cancelled=1');
exit();
