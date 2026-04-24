<?php
/* Author: Vsevolod Zyabkin */
require __DIR__ . '/connection.php';
require_once __DIR__ . '/../../vendor/autoload.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

\Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);

$sessionId = $_GET['session_id'] ?? '';

if (!$sessionId) {
    header('Location: ../../planes.php?error=1');
    exit();
}

try {
    $session = \Stripe\Checkout\Session::retrieve($sessionId);

    if ($session->payment_status !== 'paid') {
        header('Location: ../../planes.php?error=1');
        exit();
    }

    $userId      = (int)$session->metadata->user_id;
    $idPlan      = (int)$session->metadata->id_plan;
    $stripeSubId = $session->subscription;

    // Verificar que el pago pertenece al usuario de la sesión actual
    if ($userId !== (int)$_SESSION['user_id']) {
        header('Location: ../../planes.php?error=1');
        exit();
    }

    // Verificar que no está ya procesado (por si el webhook llegó antes)
    $stmt = $conn->prepare("SELECT id_suscripcion FROM suscripciones WHERE stripe_subscription_id = ?");
    $stmt->bind_param('s', $stripeSubId);
    $stmt->execute();
    $existe = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$existe) {
        // Cancelar suscripción activa anterior
        $stmt = $conn->prepare("UPDATE suscripciones SET estado = 'cancelado' WHERE id_usuario = ? AND estado = 'activo'");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $stmt->close();

        // Insertar nueva suscripción
        $hoy      = date('Y-m-d');
        $fechaFin = date('Y-m-d', strtotime('+30 days'));
        $stmt = $conn->prepare("INSERT INTO suscripciones (id_usuario, id_plan, estado, fecha_inicio, fecha_fin, stripe_subscription_id) VALUES (?, ?, 'activo', ?, ?, ?)");
        $stmt->bind_param('iisss', $userId, $idPlan, $hoy, $fechaFin, $stripeSubId);
        $stmt->execute();
        $stmt->close();
    }

    // Actualizar sesión con el nuevo plan
    $stmt = $conn->prepare("SELECT nombre, max_rutinas, acceso_ejercicios FROM planes WHERE id_plan = ?");
    $stmt->bind_param('i', $idPlan);
    $stmt->execute();
    $plan = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $_SESSION['id_plan']          = $idPlan;
    $_SESSION['plan_nombre']      = $plan['nombre'] ?? '';
    $_SESSION['plan_max_rutinas'] = (isset($plan['max_rutinas']) && $plan['max_rutinas'] !== null) ? (int)$plan['max_rutinas'] : null;
    $_SESSION['plan_ejercicios']  = $plan['acceso_ejercicios'] ?? 'ninguno';

} catch (\Exception $e) {
    header('Location: ../../planes.php?error=1');
    exit();
}

header('Location: ../../planes.php?success=1');
exit();
