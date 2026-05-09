<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/connection.php';
$conn = appDbConnection();

if (isset($_SESSION['user_id'])) {
    header('Location: perfil.php');
    exit();
}

$error = '';
$success = '';
$returnTo = isset($_GET['return']) && $_GET['return'] === 'rutina' ? 'rutina' : '';
$googleAuthAvailable = googleAuthAvailable($conn);

if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'invalid_credentials':
        case 'incorrect_password':
        case 'user_not_found':
            $error = 'invalid_credentials';
            break;
        case 'user_deleted':
            $error = 'user_deleted';
            break;
        case 'too_many_attempts':
            $error = 'too_many_attempts';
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

if (isset($_GET['success']) && $_GET['success'] === 'password_changed') {
    $success = 'pw_changed';
}
