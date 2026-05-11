<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/connection.php';
$conn = appDbConnection();

$pendingOrigin = ($_SESSION['google_oauth_state']['origin'] ?? '') === 'register' ? 'register' : 'login';
$pendingReturn = ($_SESSION['google_oauth_state']['return'] ?? '') === 'rutina' ? 'rutina' : '';

if (!googleAuthAvailable($conn)) {
    header('Location: ' . googleRedirectTarget($pendingOrigin, $pendingReturn, 'google_unavailable'));
    exit();
}

if (isset($_GET['error'])) {
    unset($_SESSION['google_oauth_state']);
    header('Location: ' . googleRedirectTarget($pendingOrigin, $pendingReturn, 'google_auth'));
    exit();
}

$stateToken = (string) ($_GET['state'] ?? '');
$authState = googleConsumeOauthState($stateToken);
if (!$authState) {
    header('Location: ' . googleRedirectTarget($pendingOrigin, $pendingReturn, 'google_auth'));
    exit();
}

$origin = $authState['origin'] ?? 'login';
$returnTo = $authState['return'] ?? '';
$code = trim((string) ($_GET['code'] ?? ''));

if ($code === '') {
    header('Location: ' . googleRedirectTarget($origin, $returnTo, 'google_auth'));
    exit();
}

try {
    $profile = googleFetchUserProfile($code);
    $user = googleFindOrCreateUser($conn, $profile);
    googleSendWelcomeEmail($user);

    $_SESSION['user_id'] = $user['id_usuario'];
    $_SESSION['role'] = $user['role'];
    session_regenerate_id(true);

    if (!empty($user['needs_profile_completion'])) {
        $_SESSION['google_profile_notice'] = true;
        header('Location: ' . appUrl('perfil.php?google_onboarding=1'));
        exit();
    }

    $target = $returnTo === 'rutina' ? 'rutina.php' : 'perfil.php';
    header('Location: ' . appUrl($target));
    exit();
} catch (Throwable $e) {
    appLog('auth', 'Google auth failed', ['error' => $e->getMessage()]);
    header('Location: ' . googleRedirectTarget($origin, $returnTo, 'google_auth'));
    exit();
}
