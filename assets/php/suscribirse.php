<?php
require 'connection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../planes.php');
    exit();
}

verifyCsrf();

$idPlan = (int)($_POST['id_plan'] ?? 0);
$userId = (int)$_SESSION['user_id'];

// Verficar que el plan existe
$stmt = $conn->prepare("SELECT id_plan, nombre FROM planes WHERE id_plan = ?");
$stmt->bind_param('i', $idPlan);
$stmt->execute();
$plan = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$plan) {
    header('Location: ../../planes.php?error=plan_invalido');
    exit();
}

// Esto asegura que el usuario solo tenga una suscripción activa a la vez
$stmt = $conn->prepare("UPDATE suscripciones SET estado = 'cancelado' WHERE id_usuario = ? AND estado = 'activo'");
$stmt->bind_param('i', $userId);
$stmt->execute();
$stmt->close();

// Crear nueva suscripción (ciclo de facturación de 30 días)
$hoy     = date('Y-m-d');
$fechaFin = date('Y-m-d', strtotime('+30 days'));
$stmt = $conn->prepare("INSERT INTO suscripciones (id_usuario, id_plan, estado, fecha_inicio, fecha_fin) VALUES (?, ?, 'activo', ?, ?)");
$stmt->bind_param('iiss', $userId, $idPlan, $hoy, $fechaFin);
$stmt->execute();
$stmt->close();

$conn->close();

header('Location: ../../planes.php?success=1');
exit();
?>
