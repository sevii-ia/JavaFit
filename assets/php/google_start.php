<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/connection.php';
$conn = appDbConnection();

$origin = ($_GET['origin'] ?? '') === 'register' ? 'register' : 'login';
$returnTo = ($_GET['return'] ?? '') === 'rutina' ? 'rutina' : '';

if (!googleAuthAvailable($conn)) {
    header('Location: ' . googleRedirectTarget($origin, $returnTo, 'google_unavailable'));
    exit();
}

$state = googleStoreOauthState($origin, $returnTo);
$params = [
    'client_id' => googleAuthClientId(),
    'redirect_uri' => googleAuthRedirectUri(),
    'response_type' => 'code',
    'scope' => 'openid email profile',
    'state' => $state,
    'prompt' => 'select_account',
];

header('Location: https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params));
exit();
