<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/connection.php';
$conn = appDbConnection();

$error = '';
$returnTo = isset($_GET['return']) && $_GET['return'] === 'rutina' ? 'rutina' : '';
$googleAuthAvailable = googleAuthAvailable($conn);
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'user_exists':
            $error = 'exists';
            break;
        case 'password_mismatch':
            $error = 'mismatch';
            break;
        case 'google_auth':
            $error = 'google_auth';
            break;
        case 'google_unavailable':
            $error = 'google_unavailable';
            break;
        default:
            $error = 'unknown';
    }
}
