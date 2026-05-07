<?php
/* Author: Vsevolod Zyabkin */
require 'connection.php';
require_once '../../vendor/autoload.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../planes.php');
    exit();
}

verifyCsrf();

\Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);

$userId = (int) $_SESSION['user_id'];

// Obtener stripe_subscription_id activo
$stmt = $conn->prepare("SELECT stripe_subscription_id FROM suscripciones WHERE id_usuario = ? AND estado = 'activo'");
$stmt->bind_param('i', $userId);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Cancelar en Stripe
if ($row && $row['stripe_subscription_id']) {
    try {
        \Stripe\Subscription::cancel($row['stripe_subscription_id']);
    } catch (\Exception $e) {
        // Si falla Stripe, igual cancelamos en BD
    }
}

// Cancelar en BD
$stmt = $conn->prepare("UPDATE suscripciones SET estado = 'cancelado' WHERE id_usuario = ? AND estado = 'activo'");
$stmt->bind_param('i', $userId);
$stmt->execute();
$stmt->close();

header('Location: ../../planes.php?cancelled=1');
exit();