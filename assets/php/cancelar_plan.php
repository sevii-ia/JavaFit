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

$userId = (int)$_SESSION['user_id'];

// Cancelar la suscripción activa del usuario
$stmt = $conn->prepare("UPDATE suscripciones SET estado = 'cancelado' WHERE id_usuario = ? AND estado = 'activo'");
$stmt->bind_param('i', $userId);
$stmt->execute();
$stmt->close();
$conn->close();

header('Location: ../../planes.php?cancelled=1');
exit();
?>
