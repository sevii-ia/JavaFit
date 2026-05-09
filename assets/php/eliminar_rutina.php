<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/connection.php';
$conn = appDbConnection();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../perfil.php');
    exit();
}

verifyCsrf();

$userId = (int) $_SESSION['user_id'];
$routineId = (int) ($_POST['id_rutina'] ?? 0);

if ($routineId <= 0) {
    header('Location: ../../perfil.php?routine_deleted=0');
    exit();
}

$stmt = $conn->prepare("DELETE FROM rutinas WHERE id_rutina = ? AND id_usuario = ?");
$stmt->bind_param('ii', $routineId, $userId);
$stmt->execute();
$deleted = $stmt->affected_rows > 0;
$stmt->close();

header('Location: ../../perfil.php?routine_deleted=' . ($deleted ? '1' : '0'));
exit();
