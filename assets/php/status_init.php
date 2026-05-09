<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/bootstrap.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/lang.php';
init_lang();

function statusLoadEnv(): array
{
    static $loaded = false;
    static $env = [];

    if ($loaded) {
        return $env;
    }

    $autoloadPath = __DIR__ . '/../../vendor/autoload.php';
    if (!is_file($autoloadPath)) {
        $loaded = true;
        return $env;
    }

    require_once $autoloadPath;

    try {
        $envFiles = ['.env.public'];
        if (appIsLocalEnvironment()) {
            $envFiles[] = '.env.local';
        }

        $dotenv = Dotenv\Dotenv::createMutable(__DIR__ . '/..', $envFiles, false);
        $dotenv->load();
        $env = $_ENV;
    } catch (Throwable $e) {
        $env = $_ENV;
    }

    $loaded = true;
    return $env;
}

function statusHeaderIdentity(): array
{
    $name = trim((string) ($_SESSION['user_name'] ?? ''));
    $photo = null;
    $initial = $name !== ''
        ? strtoupper(function_exists('mb_substr') ? mb_substr($name, 0, 1) : substr($name, 0, 1))
        : '';

    $userId = (int) ($_SESSION['user_id'] ?? 0);
    if ($userId <= 0) {
        return ['name' => $name, 'photo' => $photo, 'initial' => $initial];
    }

    try {
        $env = statusLoadEnv();
        $dbHost = $env['DB_HOST'] ?? '';
        $dbUser = $env['DB_USER'] ?? '';
        $dbPassword = $env['DB_PASSWORD'] ?? '';
        $dbName = $env['DB_NAME'] ?? '';

        if ($dbHost === '' || $dbUser === '' || $dbName === '') {
            return ['name' => $name, 'photo' => $photo, 'initial' => $initial];
        }

        mysqli_report(MYSQLI_REPORT_OFF);
        $db = @new mysqli($dbHost, $dbUser, $dbPassword, $dbName);
        if ($db->connect_errno) {
            return ['name' => $name, 'photo' => $photo, 'initial' => $initial];
        }

        $stmt = $db->prepare('SELECT foto_path, nombre FROM usuarios WHERE id_usuario = ? LIMIT 1');
        if ($stmt) {
            $stmt->bind_param('i', $userId);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result && $result->num_rows === 1) {
                $user = $result->fetch_assoc();
                $photo = !empty($user['foto_path']) ? (string) $user['foto_path'] : null;
                if (!empty($user['nombre'])) {
                    $initialSource = (string) $user['nombre'];
                    $initial = strtoupper(function_exists('mb_substr')
                        ? mb_substr($initialSource, 0, 1)
                        : substr($initialSource, 0, 1));
                }
            }
            $stmt->close();
        }

        $db->close();
    } catch (Throwable $e) {
        return ['name' => $name, 'photo' => $photo, 'initial' => $initial];
    }

    return ['name' => $name, 'photo' => $photo, 'initial' => $initial];
}

$currentPage = basename($_SERVER['PHP_SELF'] ?? 'status.php');
$statusIdentity = statusHeaderIdentity();
$headerFoto = $statusIdentity['photo'];
$headerInicial = $statusIdentity['initial'];

function statusTailFileLines(string $path, int $limit): array
{
    if (!is_file($path) || $limit <= 0) {
        return [];
    }

    $handle = fopen($path, 'rb');
    if ($handle === false) {
        return [];
    }

    $buffer = '';
    $chunkSize = 4096;
    $lineCount = 0;
    fseek($handle, 0, SEEK_END);
    $position = ftell($handle);

    while ($position > 0 && $lineCount <= $limit) {
        $readSize = min($chunkSize, $position);
        $position -= $readSize;
        fseek($handle, $position);
        $chunk = fread($handle, $readSize);
        if ($chunk === false) {
            break;
        }
        $buffer = $chunk . $buffer;
        $lineCount = substr_count($buffer, "\n");
    }

    fclose($handle);

    if (trim($buffer) === '') {
        return [];
    }

    $lines = preg_split("/\r\n|\n|\r/", trim($buffer));
    return is_array($lines) ? array_slice($lines, -$limit) : [];
}

function statusParseLogLine(string $line): array
{
    $parsed = [
        'timestamp' => '',
        'level' => 'INFO',
        'message' => $line,
        'context' => '',
        'raw' => $line,
    ];

    if (preg_match('/^\[(.*?)\]\s+\[(.*?)\]\s+(.*?)(?:\s+\|\s+(.*))?$/', $line, $matches)) {
        $parsed['timestamp'] = $matches[1] ?? '';
        $parsed['level'] = strtoupper($matches[2] ?? 'INFO');
        $parsed['message'] = $matches[3] ?? $line;
        $parsed['context'] = $matches[4] ?? '';
    }

    return $parsed;
}

function statusTimezone(): DateTimeZone
{
    try {
        return new DateTimeZone('Europe/Madrid');
    } catch (Throwable $e) {
        return new DateTimeZone('Europe/Madrid');
    }
}

function statusEntryTime(array $entry): ?DateTimeImmutable
{
    if (($entry['timestamp'] ?? '') === '') {
        return null;
    }

    try {
        return (new DateTimeImmutable($entry['timestamp'], new DateTimeZone('UTC')))->setTimezone(statusTimezone());
    } catch (Throwable $e) {
        return null;
    }
}

function statusFormatTime(?DateTimeImmutable $time): string
{
    return $time ? $time->format('d M, H:i') : t('admin.logs_no_time');
}

function statusShortenText(string $text, int $width): string
{
    if ($width <= 0) {
        return '';
    }

    if (function_exists('mb_strimwidth')) {
        return mb_strimwidth($text, 0, $width, '...');
    }

    return strlen($text) > $width ? substr($text, 0, max(0, $width - 3)) . '...' : $text;
}

function statusSeverityRank(string $status): int
{
    switch ($status) {
        case 'major':
            return 3;
        case 'partial':
            return 2;
        case 'degraded':
            return 1;
        default:
            return 0;
    }
}

function statusLabel(string $status): string
{
    switch ($status) {
        case 'major':
            return t('admin.status_major');
        case 'partial':
            return t('admin.status_partial');
        case 'degraded':
            return t('admin.status_degraded');
        case 'operational':
            return t('admin.status_operational');
        default:
            return t('admin.status_unknown');
    }
}

function statusSummaryText(string $status): string
{
    switch ($status) {
        case 'major':
            return t('admin.status_summary_bad');
        case 'partial':
        case 'degraded':
            return t('admin.status_summary_warn');
        case 'operational':
            return t('admin.status_summary_ok');
        default:
            return t('admin.status_unknown');
    }
}

function statusForEntries(array $entries): string
{
    if (!$entries) {
        return 'operational';
    }

    $levels = array_column($entries, 'level');
    if (in_array('FATAL', $levels, true)) {
        return 'major';
    }
    if (in_array('EXCEPTION', $levels, true) || in_array('DB', $levels, true) || count($entries) >= 3) {
        return 'partial';
    }
    return 'degraded';
}

function statusMatchesComponent(array $entry, string $component): bool
{
    $raw = strtolower(($entry['raw'] ?? '') . ' ' . ($entry['context'] ?? ''));
    $level = strtoupper($entry['level'] ?? 'INFO');

    switch ($component) {
        case 'site':
            return in_array($level, ['AUTH', 'PHP', 'ERROR', 'EXCEPTION', 'FATAL'], true)
                || str_contains($raw, 'uri=/javafit/')
                || str_contains($raw, 'login')
                || str_contains($raw, 'session');
        case 'db':
            return in_array($level, ['DB', 'EXCEPTION', 'FATAL'], true)
                || str_contains($raw, 'mysqli')
                || str_contains($raw, 'database')
                || str_contains($raw, 'connection failed')
                || str_contains($raw, 'access denied');
        case 'mail':
            return $level === 'MAIL'
                || str_contains($raw, 'smtp')
                || str_contains($raw, 'phpmailer')
                || str_contains($raw, 'mail');
        case 'chat':
            return $level === 'CHATBOT'
                || str_contains($raw, 'chatbot')
                || str_contains($raw, 'groq');
        case 'payments':
            return str_contains($raw, 'stripe')
                || str_contains($raw, 'payment')
                || str_contains($raw, 'suscrip')
                || str_contains($raw, 'checkout');
        default:
            return false;
    }
}

function statusCurlRequest(string $url, array $options = []): array
{
    if (!function_exists('curl_init')) {
        return ['ok' => false, 'http_code' => 0, 'body' => '', 'error' => 'cURL no disponible'];
    }

    $ch = curl_init($url);
    if (!$ch) {
        return ['ok' => false, 'http_code' => 0, 'body' => '', 'error' => 'No se pudo iniciar cURL'];
    }

    $defaults = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 3,
        CURLOPT_TIMEOUT => 6,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_HTTPHEADER => [],
    ];

    curl_setopt_array($ch, $options + $defaults);
    $body = curl_exec($ch);
    $error = curl_error($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $errno = curl_errno($ch);
    curl_close($ch);

    return [
        'ok' => $errno === 0 && $httpCode >= 200 && $httpCode < 300,
        'http_code' => $httpCode,
        'body' => is_string($body) ? $body : '',
        'error' => $errno !== 0 ? $error : '',
    ];
}

function statusSocketCheck(string $host, int $port): array
{
    if ($host === '' || $port <= 0) {
        return ['ok' => false, 'error' => 'Host o puerto no configurado'];
    }

    $transport = $port === 465 ? 'ssl://' : '';
    $errno = 0;
    $errstr = '';
    $socket = @stream_socket_client(
        $transport . $host . ':' . $port,
        $errno,
        $errstr,
        5,
        STREAM_CLIENT_CONNECT
    );

    if (!is_resource($socket)) {
        return ['ok' => false, 'error' => $errstr !== '' ? $errstr : ('Error SMTP ' . $errno)];
    }

    fclose($socket);
    return ['ok' => true, 'error' => ''];
}

function statusDirectCheckSite(): array
{
    if (appIsMaintenanceEnabled()) {
        return ['status' => 'partial', 'message' => 'Mantenimiento activo.'];
    }

    return ['status' => 'operational', 'message' => 'Sitio publico disponible.'];
}

function statusDirectCheckDatabase(): array
{
    $env = statusLoadEnv();
    $host = trim((string) ($env['DB_HOST'] ?? ''));
    $user = trim((string) ($env['DB_USER'] ?? ''));
    $password = (string) ($env['DB_PASSWORD'] ?? '');
    $database = trim((string) ($env['DB_NAME'] ?? ''));

    if ($host === '' || $user === '' || $database === '') {
        return ['status' => 'unknown', 'message' => 'Base de datos no configurada.'];
    }

    mysqli_report(MYSQLI_REPORT_OFF);
    $db = @new mysqli($host, $user, $password, $database);
    if ($db->connect_errno) {
        return ['status' => 'major', 'message' => 'DB offline: ' . $db->connect_error];
    }

    $ok = $db->query('SELECT 1');
    $db->close();

    if ($ok === false) {
        return ['status' => 'major', 'message' => 'DB sin respuesta valida.'];
    }

    return ['status' => 'operational', 'message' => 'Conexion con base de datos verificada.'];
}

function statusDirectCheckMail(): array
{
    $env = statusLoadEnv();
    $driver = trim((string) ($env['MAIL_DRIVER'] ?? 'smtp'));
    $host = trim((string) ($env['MAIL_HOST'] ?? ''));
    $port = (int) ($env['MAIL_PORT'] ?? 0);
    $user = trim((string) ($env['MAIL_USER'] ?? ''));

    if ($driver === 'mail') {
        return [
            'status' => function_exists('mail') ? 'operational' : 'unknown',
            'message' => function_exists('mail') ? 'Transporte mail() disponible.' : 'mail() no disponible.',
        ];
    }

    if ($host === '' || $port <= 0 || $user === '') {
        return ['status' => 'unknown', 'message' => 'SMTP no configurado.'];
    }

    $socket = statusSocketCheck($host, $port);
    if (!$socket['ok']) {
        return ['status' => 'major', 'message' => 'SMTP inaccesible: ' . $socket['error']];
    }

    return ['status' => 'operational', 'message' => 'Conexion SMTP verificada.'];
}

function statusDirectCheckChatbot(): array
{
    $env = statusLoadEnv();
    $apiKey = trim((string) ($env['GROQ_API_KEY'] ?? ''));

    if ($apiKey === '' || $apiKey === 'your_groq_api_key_here') {
        return ['status' => 'unknown', 'message' => 'Groq no configurado.'];
    }

    $response = statusCurlRequest('https://groqstatus.com/api/v2/status.json');

    if (!$response['ok']) {
        return ['status' => 'unknown', 'message' => 'Groq status page inaccesible.'];
    }

    $data = json_decode($response['body'], true);
    $indicator = $data['status']['indicator'] ?? 'unknown';

    switch ($indicator) {
        case 'none':
            return ['status' => 'operational', 'message' => 'Groq operacional.'];
        case 'minor':
            return ['status' => 'degraded', 'message' => 'Groq: incidencia menor.'];
        case 'major':
        case 'critical':
            return ['status' => 'major', 'message' => 'Groq: incidencia mayor.'];
        default:
            return ['status' => 'unknown', 'message' => 'Groq: estado desconocido.'];
    }
}

function statusDirectCheckPayments(): array
{
    $env = statusLoadEnv();
    $secretKey = trim((string) ($env['STRIPE_SECRET_KEY'] ?? ''));

    if ($secretKey === '') {
        return ['status' => 'unknown', 'message' => 'Stripe no configurado.'];
    }

    // Unauthenticated ping — expects 401, meaning the API is reachable
    $response = statusCurlRequest('https://api.stripe.com/v1/charges');

    if ($response['http_code'] === 401) {
        return ['status' => 'operational', 'message' => 'Stripe API accesible.'];
    }

    if ($response['http_code'] >= 500) {
        return ['status' => 'major', 'message' => 'Stripe API con errores (' . $response['http_code'] . ').'];
    }

    if (!$response['ok'] && $response['http_code'] === 0) {
        return ['status' => 'major', 'message' => 'Stripe API inaccesible.'];
    }

    return ['status' => 'degraded', 'message' => 'Stripe API: respuesta inesperada (' . $response['http_code'] . ').'];
}

define('STATUS_CACHE_TTL', 300);

function statusCacheFile(): string
{
    return __DIR__ . '/../config/status_cache.json';
}

function statusReadCache(): ?array
{
    $path = statusCacheFile();
    if (!is_file($path)) {
        return null;
    }

    $raw = file_get_contents($path);
    $data = json_decode($raw ?: '{}', true);

    if (!is_array($data) || empty($data['checked_at']) || empty($data['checks'])) {
        appLog('status', 'Invalid status cache payload', ['path' => $path]);
        return null;
    }

    if ((time() - (int) $data['checked_at']) > STATUS_CACHE_TTL) {
        return null;
    }

    return $data;
}

function statusWriteCache(array $checks): void
{
    $path = statusCacheFile();
    $dir = dirname($path);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $written = file_put_contents($path, json_encode([
        'checked_at' => time(),
        'checks' => $checks,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);

    if ($written === false) {
        appLog('status', 'Failed to write status cache', ['path' => $path]);
    }
}

function statusComponentFromDirectAndLogs(string $key, string $label, array $recentSevere, array $directChecks = []): array
{
    $matches = array_values(array_filter(
        $recentSevere,
        static function (array $entry) use ($key): bool {
            return statusMatchesComponent($entry, $key);
        }
    ));

    if (isset($directChecks[$key])) {
        $direct = $directChecks[$key];
    } else {
        switch ($key) {
            case 'site':
                $direct = statusDirectCheckSite();
                break;
            case 'db':
                $direct = statusDirectCheckDatabase();
                break;
            case 'mail':
                $direct = statusDirectCheckMail();
                break;
            case 'chat':
                $direct = statusDirectCheckChatbot();
                break;
            case 'payments':
                $direct = statusDirectCheckPayments();
                break;
            default:
                $direct = ['status' => 'unknown', 'message' => 'Componente desconocido.'];
                break;
        }
    }

    $status = $direct['status'];
    $message = $direct['message'];
    $lastTime = null;

    if ($matches) {
        $logStatus = statusForEntries($matches);
        $lastTime = statusFormatTime(statusEntryTime($matches[0]));
        $lastLogMessage = $matches[0]['message'] ?? '';

        if ($status === 'operational') {
            $status = 'degraded';
            if ($lastLogMessage !== '') {
                $message = $lastLogMessage;
            }
        } elseif (statusSeverityRank($logStatus) > statusSeverityRank($status)) {
            $status = $logStatus;
            if ($lastLogMessage !== '') {
                $message = $lastLogMessage;
            }
        }
    }

    return [
        'key' => $key,
        'label' => $label,
        'status' => $status,
        'affected' => count($matches),
        'last_time' => $lastTime,
        'last_message' => $message,
    ];
}

$logFile = __DIR__ . '/../logs/app.log';
$entries = array_reverse(array_map('statusParseLogLine', statusTailFileLines($logFile, 250)));
$now = new DateTimeImmutable('now', statusTimezone());
$cutoff24 = $now->sub(new DateInterval('PT24H'));
$cutoff30m = $now->sub(new DateInterval('PT30M'));

$recentEntries = array_values(array_filter($entries, static function (array $entry) use ($cutoff24): bool {
    $time = statusEntryTime($entry);
    return $time ? $time >= $cutoff24 : false;
}));

$recentSevere = array_values(array_filter($recentEntries, static function (array $entry): bool {
    return in_array($entry['level'], ['ERROR', 'EXCEPTION', 'FATAL', 'DB', 'MAIL', 'PHP', 'CHATBOT'], true);
}));

$recentCritical = array_values(array_filter($recentSevere, static function (array $entry) use ($cutoff30m): bool {
    $time = statusEntryTime($entry);
    return $time ? $time >= $cutoff30m : false;
}));

$components = [
    'site' => t('admin.status_component_site'),
    'db' => t('admin.status_component_db'),
    'mail' => t('admin.status_component_mail'),
    'chat' => t('admin.status_component_chat'),
    'payments' => t('admin.status_component_pay'),
];

$cacheData = statusReadCache();
$cacheFromAge = null;
if ($cacheData !== null) {
    $directChecks = $cacheData['checks'];
    $cacheFromAge = time() - (int) $cacheData['checked_at'];
} else {
    $directChecks = [
        'site' => statusDirectCheckSite(),
        'db' => statusDirectCheckDatabase(),
        'mail' => statusDirectCheckMail(),
        'chat' => statusDirectCheckChatbot(),
        'payments' => statusDirectCheckPayments(),
    ];
    statusWriteCache($directChecks);
}

$componentStates = [];
foreach ($components as $key => $label) {
    $componentStates[] = statusComponentFromDirectAndLogs($key, $label, $recentSevere, $directChecks);
}

$affectedComponents = array_values(array_filter(
    $componentStates,
    static function (array $component): bool {
        return statusSeverityRank($component['status']) > 0;
    }
));

$overallStatus = 'operational';
$hasUnknownComponent = false;
foreach ($componentStates as $component) {
    if (($component['status'] ?? '') === 'unknown') {
        $hasUnknownComponent = true;
        break;
    }
}

if (!is_file($logFile) && !$componentStates) {
    $overallStatus = 'unknown';
} elseif ($componentStates) {
    foreach ($componentStates as $component) {
        if (statusSeverityRank($component['status']) > statusSeverityRank($overallStatus)) {
            $overallStatus = $component['status'];
        }
    }

    if ($overallStatus === 'operational' && $hasUnknownComponent) {
        $overallStatus = 'unknown';
    }
}

$recentIncidents = array_slice($recentSevere, 0, 6);
$isAdminViewer = (($_SESSION['role'] ?? '') === 'admin');
