<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/connection.php';

$error = '';
$success = '';
$returnTo = isset($_GET['return']) && $_GET['return'] === 'rutina' ? 'rutina' : '';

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
        default:
            $error = 'unknown';
    }
}

if (isset($_GET['success']) && $_GET['success'] === 'password_changed') {
    $success = 'pw_changed';
}
