<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/connection.php';
$conn = appDbConnection();

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$stmt = $conn->prepare("SELECT role FROM usuarios WHERE id_usuario = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user || !in_array($user['role'], ['admin', 'manager'], true)) {
    header('Location: index.php');
    exit();
}

$isAdmin = $user['role'] === 'admin';
$maintenanceConfig = appReadMaintenanceConfig();
$maintenanceEnabled = !empty($maintenanceConfig['enabled']);

$stmt = $conn->prepare("
    SELECT u.id_usuario, u.correo, u.telefono, u.nombre, u.apellido, u.genero,
           u.fecha_nacimiento, u.altura, u.peso, u.role, u.quiere_newsletter,
           u.foto_path, u.bloqueado, u.creado_en, u.actualizado_en,
           p.nombre AS plan_nombre, s.fecha_inicio AS plan_inicio, s.fecha_fin AS plan_fin
    FROM usuarios u
    LEFT JOIN suscripciones s ON s.id_usuario = u.id_usuario AND s.estado = 'activo'
    LEFT JOIN planes p ON p.id_plan = s.id_plan
    ORDER BY u.id_usuario ASC
");
$stmt->execute();
$result = $stmt->get_result();
$users = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_maintenance'])) {
    verifyCsrf();
    if (!$isAdmin) {
        header("Location: adminpanel.php");
        exit();
    }
    appWriteMaintenanceConfig(!$maintenanceEnabled);
    header("Location: adminpanel.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['user_id'])) {
    verifyCsrf();

    $userId = intval($_POST['user_id']);
    $action = $_POST['action'];

    $conn->begin_transaction();

    try {
        $lockStmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE id_usuario = ? FOR UPDATE");
        if (!$lockStmt) {
            throw new RuntimeException('No se pudo bloquear el usuario.');
        }

        $lockStmt->bind_param('i', $userId);
        $lockStmt->execute();
        $targetUser = $lockStmt->get_result()->fetch_assoc();
        $lockStmt->close();

        if (!$targetUser) {
            throw new RuntimeException('El usuario no existe.');
        }

        if ($action === 'block') {
            $stmt = $conn->prepare("UPDATE usuarios SET bloqueado = 1 WHERE id_usuario = ?");
            if (!$stmt) {
                throw new RuntimeException('No se pudo bloquear el usuario.');
            }
            $stmt->bind_param('i', $userId);
            $stmt->execute();
            $stmt->close();
        } elseif ($action === 'unblock') {
            $stmt = $conn->prepare("UPDATE usuarios SET bloqueado = 0 WHERE id_usuario = ?");
            if (!$stmt) {
                throw new RuntimeException('No se pudo desbloquear el usuario.');
            }
            $stmt->bind_param('i', $userId);
            $stmt->execute();
            $stmt->close();
        } elseif ($action === 'delete') {
            $stmt = $conn->prepare("UPDATE suscripciones SET estado = 'cancelado' WHERE id_usuario = ? AND estado = 'activo'");
            if (!$stmt) {
                throw new RuntimeException('No se pudieron cancelar las suscripciones activas.');
            }
            $stmt->bind_param('i', $userId);
            $stmt->execute();
            $stmt->close();

            $stmt = $conn->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
            if (!$stmt) {
                throw new RuntimeException('No se pudo eliminar el usuario.');
            }
            $stmt->bind_param('i', $userId);
            $stmt->execute();
            $stmt->close();
        } elseif ($action === 'set_plan') {
            $idPlan = (int) ($_POST['id_plan'] ?? 0);
            $stmt = $conn->prepare("UPDATE suscripciones SET estado = 'cancelado' WHERE id_usuario = ? AND estado = 'activo'");
            if (!$stmt) {
                throw new RuntimeException('No se pudieron cancelar las suscripciones anteriores.');
            }
            $stmt->bind_param('i', $userId);
            $stmt->execute();
            $stmt->close();
            if ($idPlan > 0) {
                $hoy = date('Y-m-d');
                $fechaFin = date('Y-m-d', strtotime('+30 days'));
                $stmt = $conn->prepare("INSERT INTO suscripciones (id_usuario, id_plan, estado, fecha_inicio, fecha_fin) VALUES (?, ?, 'activo', ?, ?)");
                if (!$stmt) {
                    throw new RuntimeException('No se pudo asignar el nuevo plan.');
                }
                $stmt->bind_param('iiss', $userId, $idPlan, $hoy, $fechaFin);
                $stmt->execute();
                $stmt->close();
            }
        }

        $conn->commit();
    } catch (Throwable $e) {
        $conn->rollback();
        appLog('adminpanel', 'Admin action failed', [
            'action' => $action,
            'target_user_id' => $userId,
            'error' => $e->getMessage(),
        ]);
    }

    header("Location: adminpanel.php");
    exit();
}
