<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/enviarcorreos.php';

function googleAuthClientId(): string
{
    return trim((string) ($_ENV['GOOGLE_CLIENT_ID'] ?? getenv('GOOGLE_CLIENT_ID') ?: ''));
}

function googleAuthClientSecret(): string
{
    return trim((string) ($_ENV['GOOGLE_CLIENT_SECRET'] ?? getenv('GOOGLE_CLIENT_SECRET') ?: ''));
}

function googleAuthRedirectUri(): string
{
    $configured = trim((string) ($_ENV['GOOGLE_REDIRECT_URI'] ?? getenv('GOOGLE_REDIRECT_URI') ?: ''));
    if ($configured !== '') {
        return $configured;
    }

    return appAbsoluteUrl('assets/php/google_callback.php');
}

function googleAuthEnabled(): bool
{
    return googleAuthClientId() !== '' && googleAuthClientSecret() !== '';
}

function appAbsoluteUrl(string $path = ''): string
{
    $forwardedProto = strtolower(trim(explode(',', (string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''))[0] ?? ''));
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $forwardedProto === 'https';
    $scheme = $isHttps ? 'https' : 'http';

    $host = trim((string) ($_SERVER['HTTP_X_FORWARDED_HOST'] ?? $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost'));
    return $scheme . '://' . $host . appUrl($path);
}

function googleAuthSchemaReady(?mysqli $conn = null): bool
{
    static $ready = null;

    if ($ready !== null) {
        return $ready;
    }

    if (!$conn instanceof mysqli) {
        return false;
    }

    $result = $conn->query("SHOW COLUMNS FROM usuarios LIKE 'google_id'");
    $ready = $result instanceof mysqli_result && $result->num_rows === 1;
    if ($result instanceof mysqli_result) {
        $result->close();
    }

    return $ready;
}

function googleAuthAvailable(?mysqli $conn = null): bool
{
    return googleAuthEnabled() && googleAuthSchemaReady($conn);
}

function googleBuildReturnQuery(string $origin, string $returnTo = '', string $error = ''): string
{
    $params = ['origin' => $origin];
    if ($returnTo === 'rutina') {
        $params['return'] = 'rutina';
    }
    if ($error !== '') {
        $params['error'] = $error;
    }

    return http_build_query($params);
}

function googleRedirectTarget(string $origin, string $returnTo = '', string $error = ''): string
{
    $page = $origin === 'register' ? 'registrar.php' : 'login.php';
    $query = googleBuildReturnQuery($origin, $returnTo, $error);

    return appUrl($page) . ($query !== '' ? '?' . $query : '');
}

function googleStoreOauthState(string $origin, string $returnTo = ''): string
{
    $token = bin2hex(random_bytes(32));
    $_SESSION['google_oauth_state'] = [
        'token' => $token,
        'origin' => $origin === 'register' ? 'register' : 'login',
        'return' => $returnTo === 'rutina' ? 'rutina' : '',
        'created_at' => time(),
    ];

    return $token;
}

function googleConsumeOauthState(string $token): ?array
{
    $state = $_SESSION['google_oauth_state'] ?? null;
    unset($_SESSION['google_oauth_state']);

    if (!is_array($state) || empty($state['token']) || !hash_equals((string) $state['token'], $token)) {
        return null;
    }

    if (($state['created_at'] ?? 0) < (time() - 600)) {
        return null;
    }

    return $state;
}

function googleHttpRequest(string $url, ?array $postFields = null, array $headers = []): array
{
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        if ($postFields !== null) {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postFields));
            if (!$headers) {
                curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
            }
        }

        $body = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($body === false || $error !== '') {
            throw new RuntimeException('google_http_failed');
        }

        return [
            'status' => $status,
            'body' => $body,
            'json' => json_decode($body, true),
        ];
    }

    $http = [
        'method' => $postFields !== null ? 'POST' : 'GET',
        'timeout' => 20,
        'header' => implode("\r\n", $headers),
    ];

    if ($postFields !== null) {
        $http['header'] = trim(($http['header'] !== '' ? $http['header'] . "\r\n" : '') . 'Content-Type: application/x-www-form-urlencoded');
        $http['content'] = http_build_query($postFields);
    }

    $context = stream_context_create(['http' => $http]);
    $body = @file_get_contents($url, false, $context);
    $statusLine = $http_response_header[0] ?? '';
    preg_match('/\s(\d{3})\s/', $statusLine, $matches);
    $status = isset($matches[1]) ? (int) $matches[1] : 0;

    if ($body === false) {
        throw new RuntimeException('google_http_failed');
    }

    return [
        'status' => $status,
        'body' => $body,
        'json' => json_decode($body, true),
    ];
}

function googleFetchUserProfile(string $code): array
{
    $tokenResponse = googleHttpRequest(
        'https://oauth2.googleapis.com/token',
        [
            'code' => $code,
            'client_id' => googleAuthClientId(),
            'client_secret' => googleAuthClientSecret(),
            'redirect_uri' => googleAuthRedirectUri(),
            'grant_type' => 'authorization_code',
        ]
    );

    $accessToken = (string) ($tokenResponse['json']['access_token'] ?? '');
    if ($tokenResponse['status'] !== 200 || $accessToken === '') {
        throw new RuntimeException('google_token_failed');
    }

    $userResponse = googleHttpRequest(
        'https://www.googleapis.com/oauth2/v3/userinfo',
        null,
        ['Authorization: Bearer ' . $accessToken]
    );

    if ($userResponse['status'] !== 200 || !is_array($userResponse['json'])) {
        throw new RuntimeException('google_user_failed');
    }

    $profile = $userResponse['json'];
    $email = mb_strtolower(trim((string) ($profile['email'] ?? '')));
    if ($email === '' || empty($profile['email_verified'])) {
        throw new RuntimeException('google_email_missing');
    }

    $fullName = trim((string) ($profile['name'] ?? ''));
    $firstName = trim((string) ($profile['given_name'] ?? ''));
    $lastName = trim((string) ($profile['family_name'] ?? ''));

    if ($firstName === '' && $fullName !== '') {
        $parts = preg_split('/\s+/', $fullName) ?: [];
        $firstName = trim((string) ($parts[0] ?? ''));
        $lastName = trim(implode(' ', array_slice($parts, 1)));
    }

    if ($firstName === '') {
        $firstName = ucfirst((string) preg_replace('/[^a-z0-9]+/i', ' ', strtok($email, '@')));
    }

    return [
        'google_id' => (string) ($profile['sub'] ?? ''),
        'email' => $email,
        'first_name' => $firstName,
        'last_name' => $lastName,
    ];
}

function googleCreatePlaceholderPasswordHash(): string
{
    return password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT);
}

function googleFindOrCreateUser(mysqli $conn, array $profile): array
{
    $stmt = $conn->prepare("SELECT id_usuario, role FROM usuarios WHERE google_id = ? LIMIT 1");
    $stmt->bind_param('s', $profile['google_id']);
    $stmt->execute();
    $existingGoogle = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($existingGoogle) {
        return [
            'id_usuario' => (int) $existingGoogle['id_usuario'],
            'role' => (string) $existingGoogle['role'],
            'needs_profile_completion' => false,
            'created' => false,
            'email' => $profile['email'],
            'first_name' => $profile['first_name'],
        ];
    }

    $stmt = $conn->prepare("SELECT id_usuario, role, google_id FROM usuarios WHERE correo = ? LIMIT 1");
    $stmt->bind_param('s', $profile['email']);
    $stmt->execute();
    $existingEmail = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($existingEmail) {
        $currentGoogleId = (string) ($existingEmail['google_id'] ?? '');
        if ($currentGoogleId !== '' && $currentGoogleId !== $profile['google_id']) {
            throw new RuntimeException('google_email_in_use');
        }

        if ($currentGoogleId === '') {
            $stmt = $conn->prepare("UPDATE usuarios SET google_id = ? WHERE id_usuario = ?");
            $stmt->bind_param('si', $profile['google_id'], $existingEmail['id_usuario']);
            if (!$stmt->execute()) {
                $stmt->close();
                throw new RuntimeException('google_link_failed');
            }
            $stmt->close();
        }

        return [
            'id_usuario' => (int) $existingEmail['id_usuario'],
            'role' => (string) $existingEmail['role'],
            'needs_profile_completion' => false,
            'created' => false,
            'email' => $profile['email'],
            'first_name' => $profile['first_name'],
        ];
    }

    $telefono = '';
    $apellido = $profile['last_name'];
    $genero = 'Otro';
    $fechaNacimiento = '2000-01-01';
    $altura = 170.0;
    $peso = 70.0;
    $passwordHash = googleCreatePlaceholderPasswordHash();

    $stmt = $conn->prepare(
        "INSERT INTO usuarios
            (google_id, correo, password_hash, telefono, nombre, apellido, genero, fecha_nacimiento,
             altura, peso, role, quiere_newsletter, foto_path, bloqueado)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'user', 0, NULL, 0)"
    );
    $stmt->bind_param(
        'ssssssssdd',
        $profile['google_id'],
        $profile['email'],
        $passwordHash,
        $telefono,
        $profile['first_name'],
        $apellido,
        $genero,
        $fechaNacimiento,
        $altura,
        $peso
    );

    if (!$stmt->execute()) {
        $stmt->close();
        throw new RuntimeException('google_create_failed');
    }

    $userId = (int) $stmt->insert_id;
    $stmt->close();

    return [
        'id_usuario' => $userId,
        'role' => 'user',
        'needs_profile_completion' => true,
        'created' => true,
        'email' => $profile['email'],
        'first_name' => $profile['first_name'],
    ];
}

function googleSendWelcomeEmail(array $user): void
{
    if (empty($user['created']) || empty($user['email'])) {
        return;
    }

    $firstName = trim((string) ($user['first_name'] ?? ''));
    $safeName = htmlspecialchars($firstName !== '' ? $firstName : '');
    $welcomeBody = emailLayout('
      <h1 style="margin:0 0 8px;font-size:1.6rem;font-weight:800;color:#1e293b;">
        Hola' . ($safeName !== '' ? ', ' . $safeName : '') . '!
      </h1>
      <p style="margin:0 0 24px;color:#64748b;font-size:0.9rem;font-weight:600;
                 text-transform:uppercase;letter-spacing:1px;">Bienvenido a JavaFit</p>
      <p style="margin:0 0 20px;color:#334155;">
        Tu cuenta se ha creado correctamente con Google.
        Ya puedes completar tu perfil y empezar a disenar tu rutina personalizada.
      </p>
    ');

    $sent = sendMail(
        (string) $user['email'],
        $_ENV['MAIL_USER'],
        $_ENV['MAIL_FROM_NAME'],
        'Bienvenido a JavaFit',
        $welcomeBody
    );

    if ($sent !== true) {
        appLog('mail', 'Google welcome email failed', [
            'to' => (string) $user['email'],
            'error' => $sent,
        ]);
    }
}
