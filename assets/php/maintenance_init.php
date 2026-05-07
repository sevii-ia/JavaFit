<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/bootstrap.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/lang.php';
init_lang();

if (!appIsMaintenanceEnabled()) {
    header('Location: ./');
    exit();
}

$maintenance = appReadMaintenanceConfig();
$message = trim((string) ($maintenance['message'] ?? ''));
