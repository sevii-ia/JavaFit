<?php
/* Author: Vsevolod Zyabkin */
require_once 'connection.php';
$conn = appDbConnection();

function loginThrottleFilePath(): string
{
    return __DIR__ . '/../logs/login_attempts.json';
}

function withLoginThrottleStore(callable $callback)
{
    $path = loginThrottleFilePath();
    $dir = dirname($path);
    if (!is_dir($dir)) {
        if (!mkdir($dir, 0755, true) && !is_dir($dir)) {
            appLog('auth', 'Login throttle directory creation failed', ['path' => $dir]);
            $data = [];
            return $callback($data);
        }
    }

    $handle = fopen($path, 'c+');
    if ($handle === false) {
        appLog('auth', 'Login throttle store open failed', ['path' => $path]);
        $data = [];
        return $callback($data);
    }

    if (!flock($handle, LOCK_EX)) {
        fclose($handle);
        appLog('auth', 'Login throttle store lock failed', ['path' => $path]);
        $data = [];
        return $callback($data);
    }
    rewind($handle);
    $raw = stream_get_contents($handle);
    $data = json_decode($raw ?: '{}', true);
    if (!is_array($data)) {
        appLog('auth', 'Login throttle store corrupted', ['path' => $path]);
        $data = [];
    }

    $result = $callback($data);
    $encoded = json_encode($data);

    rewind($handle);
    ftruncate($handle, 0);
    if ($encoded === false || fwrite($handle, $encoded) === false) {
        appLog('auth', 'Login throttle store write failed', ['path' => $path]);
    }
    fflush($handle);
    flock($handle, LOCK_UN);
    fclose($handle);

    return $result;
}

function pruneLoginAttempts(array $attempts, int $now, int $window): array
{
    return array_values(array_filter($attempts, static fn($timestamp): bool => ($now - (int) $timestamp) < $window));
}

function isLoginRateLimited(string $ip, string $email): bool
{
    $now = time();
    $window = 900;

    return withLoginThrottleStore(static function (array &$data) use ($ip, $email, $now, $window): bool {
        $ipKey = sha1($ip);
        $emailKey = sha1(mb_strtolower($email));

        $data['ip'] ??= [];
        $data['email'] ??= [];

        $data['ip'][$ipKey] = pruneLoginAttempts($data['ip'][$ipKey] ?? [], $now, $window);
        $data['email'][$emailKey] = pruneLoginAttempts($data['email'][$emailKey] ?? [], $now, $window);

        return count($data['ip'][$ipKey]) >= 25 || count($data['email'][$emailKey]) >= 10;
    });
}

function recordLoginFailure(string $ip, string $email): void
{
    $now = time();
    $window = 900;

    withLoginThrottleStore(static function (array &$data) use ($ip, $email, $now, $window): void {
        $ipKey = sha1($ip);
        $emailKey = sha1(mb_strtolower($email));

        $data['ip'] ??= [];
        $data['email'] ??= [];

        $data['ip'][$ipKey] = pruneLoginAttempts($data['ip'][$ipKey] ?? [], $now, $window);
        $data['email'][$emailKey] = pruneLoginAttempts($data['email'][$emailKey] ?? [], $now, $window);

        $data['ip'][$ipKey][] = $now;
        $data['email'][$emailKey][] = $now;
    });
}

function clearLoginFailures(string $ip, string $email): void
{
    withLoginThrottleStore(static function (array &$data) use ($ip, $email): void {
        $ipKey = sha1($ip);
        $emailKey = sha1(mb_strtolower($email));

        unset($data['ip'][$ipKey], $data['email'][$emailKey]);
    });
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';
    $clientIp = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    if (isLoginRateLimited($clientIp, $correo)) {
        header('Location: ../../login.php?error=too_many_attempts');
        exit();
    }

    $sql = "SELECT id_usuario, password_hash, role FROM usuarios WHERE correo = ?";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param('s', $correo);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password_hash'])) {
                clearLoginFailures($clientIp, $correo);
                $_SESSION['user_id'] = $user['id_usuario'];
                $_SESSION['role'] = $user['role'];
                session_regenerate_id(true);
                $returnTo = isset($_POST['return']) && $_POST['return'] === 'rutina' ? 'rutina.php' : 'perfil.php';
                header('Location: ../../' . $returnTo);
                exit();
            }

            recordLoginFailure($clientIp, $correo);
            header('Location: ../../login.php?error=invalid_credentials');
            exit();
        }

        recordLoginFailure($clientIp, $correo);
        header('Location: ../../login.php?error=invalid_credentials');
        exit();
    }

    appLog('auth', 'Login prepare failed', ['error' => $conn->error]);
    header('Location: ../../login.php?error=server_error');
    exit();
}
?>
