<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/connection.php';

$error = '';
$returnTo = isset($_GET['return']) && $_GET['return'] === 'rutina' ? 'rutina' : '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'user_exists':
            $error = 'exists';
            break;
        case 'password_mismatch':
            $error = 'mismatch';
            break;
        default:
            $error = 'unknown';
    }
}
