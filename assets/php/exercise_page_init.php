<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/ejercicios_init.php';

function requireExerciseAccess(string $nivelRequerido): void
{
    global $conn;

    if (tieneAcceso($nivelRequerido, $_SESSION['plan_ejercicios'] ?? 'ninguno')) {
        return;
    }

    if (isApiRequest()) {
        http_response_code(403);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode([
            'error' => 'Tu suscripcion no incluye esta categoria de ejercicios.',
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit();
    }

    if ($conn instanceof mysqli) {
        $conn->close();
    }

    $destino = isset($_SESSION['user_id']) ? appUrl('planes.php') : appUrl('login.php');
    header('Location: ' . $destino);
    exit();
}
