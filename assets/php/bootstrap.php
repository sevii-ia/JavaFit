<?php
/* Author: Vsevolod Zyabkin */
if (!function_exists('str_contains')) {
    function str_contains(string $haystack, string $needle): bool
    {
        return $needle === '' || strpos($haystack, $needle) !== false;
    }
}

if (!function_exists('getAppLogContext')) {
    function getAppLogContext(): array
    {
        return [
            'method' => $_SERVER['REQUEST_METHOD'] ?? 'CLI',
            'uri' => $_SERVER['REQUEST_URI'] ?? ($_SERVER['PHP_SELF'] ?? 'cli'),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'local',
        ];
    }
}

if (!function_exists('appLog')) {
    function appLog(string $level, string $message, array $context = []): void
    {
        $baseContext = getAppLogContext();
        $fullContext = array_merge($baseContext, $context);

        $pairs = [];
        foreach ($fullContext as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            if (is_bool($value)) {
                $value = $value ? 'true' : 'false';
            } elseif (is_array($value) || is_object($value)) {
                $value = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }

            $pairs[] = $key . '=' . str_replace(["\r", "\n"], [' ', ' '], (string) $value);
        }

        $line = sprintf(
            "[%s] [%s] %s%s",
            date('Y-m-d H:i:s'),
            strtoupper($level),
            str_replace(["\r", "\n"], [' ', ' '], $message),
            $pairs ? ' | ' . implode(' ', $pairs) : ''
        );

        error_log($line);
    }
}

if (!function_exists('configureAppLogging')) {
    function appRotateLogFile(string $logFile, int $maxBytes = 5242880, int $maxFiles = 5): void
    {
        if ($logFile === '' || $maxBytes <= 0 || $maxFiles < 1 || !is_file($logFile)) {
            return;
        }

        clearstatcache(true, $logFile);
        $size = @filesize($logFile);
        if (!is_int($size) || $size < $maxBytes) {
            return;
        }

        for ($index = $maxFiles - 1; $index >= 1; $index--) {
            $source = $logFile . '.' . $index;
            $target = $logFile . '.' . ($index + 1);

            if (is_file($source)) {
                @rename($source, $target);
            }
        }

        @rename($logFile, $logFile . '.1');
        @touch($logFile);
    }

    function appMaintenanceFilePath(): string
    {
        return __DIR__ . '/../config/maintenance.json';
    }

    function appReadMaintenanceConfig(): array
    {
        $path = appMaintenanceFilePath();
        if (!is_file($path)) {
            return [
                'enabled' => false,
                'message' => '',
                'updated_at' => null,
            ];
        }

        $raw = file_get_contents($path);
        $data = json_decode($raw ?: '{}', true);
        if (!is_array($data)) {
            $data = [];
        }

        return [
            'enabled' => !empty($data['enabled']),
            'message' => (string) ($data['message'] ?? ''),
            'updated_at' => $data['updated_at'] ?? null,
        ];
    }

    function appWriteMaintenanceConfig(bool $enabled, string $message = ''): bool
    {
        $path = appMaintenanceFilePath();
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $payload = json_encode([
            'enabled' => $enabled,
            'message' => trim($message),
            'updated_at' => gmdate('c'),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return file_put_contents($path, $payload . PHP_EOL, LOCK_EX) !== false;
    }

    function appIsMaintenanceEnabled(): bool
    {
        return !empty(appReadMaintenanceConfig()['enabled']);
    }

    function appAllowsMaintenanceBypass(): bool
    {
        if (($_SESSION['role'] ?? '') === 'admin') {
            return true;
        }

        $script = basename($_SERVER['PHP_SELF'] ?? '');
        return in_array($script, ['login.php', 'status.php'], true);
    }

    function appIsLocalEnvironment(): bool
    {
        $host = strtolower($_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? '');
        if ($host !== '') {
            $host = preg_replace('/:\d+$/', '', $host);
        }

        if (in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
            return true;
        }

        if ($host !== '' && filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            if (preg_match('/^(10\.|127\.|192\.168\.|172\.(1[6-9]|2\d|3[0-1])\.)/', $host)) {
                return true;
            }
        }

        $remoteAddr = $_SERVER['REMOTE_ADDR'] ?? '';
        if (in_array($remoteAddr, ['127.0.0.1', '::1'], true)) {
            return true;
        }

        if (filter_var($remoteAddr, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            return (bool) preg_match('/^(10\.|127\.|192\.168\.|172\.(1[6-9]|2\d|3[0-1])\.)/', $remoteAddr);
        }

        return false;
    }

    function appIsJsonRequest(): bool
    {
        $requestedWith = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '');
        if ($requestedWith === 'xmlhttprequest') {
            return true;
        }

        $accept = strtolower($_SERVER['HTTP_ACCEPT'] ?? '');
        if (str_contains($accept, 'application/json')) {
            return true;
        }

        $uri = strtolower($_SERVER['REQUEST_URI'] ?? ($_SERVER['PHP_SELF'] ?? ''));
        return str_contains($uri, '/assets/php/');
    }

    function appClearOutputBuffers(): void
    {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
    }

    function appRenderServerErrorResponse(): void
    {
        if (PHP_SAPI === 'cli') {
            return;
        }

        appClearOutputBuffers();

        if (!headers_sent()) {
            http_response_code(500);
            header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
            header('Pragma: no-cache');
        }

        if (appIsJsonRequest()) {
            if (!headers_sent()) {
                header('Content-Type: application/json; charset=UTF-8');
            }

            echo json_encode([
                'success' => false,
                'message' => 'Error interno del servidor.',
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            exit;
        }

        if (!headers_sent()) {
            header('Content-Type: text/plain; charset=UTF-8');
        }

        echo 'Error interno del servidor.';
        exit;
    }

    function configureAppLogging(): void
    {
        static $configured = false;

        if ($configured) {
            return;
        }

        $configured = true;

        $logsDir = realpath(__DIR__ . '/..');
        if ($logsDir === false) {
            $logsDir = __DIR__ . '/..';
        }
        $logsDir .= DIRECTORY_SEPARATOR . 'logs';

        if (!is_dir($logsDir)) {
            mkdir($logsDir, 0755, true);
        }

        $defaultLogFile = $logsDir . DIRECTORY_SEPARATOR . 'app.log';
        $envLogFile = getenv('APP_LOG_FILE') ?: ($_ENV['APP_LOG_FILE'] ?? '');
        $logFile = $envLogFile !== '' ? $envLogFile : $defaultLogFile;
        $maxLogBytes = (int) (getenv('APP_LOG_MAX_BYTES') ?: ($_ENV['APP_LOG_MAX_BYTES'] ?? 5242880));
        $maxLogFiles = (int) (getenv('APP_LOG_MAX_FILES') ?: ($_ENV['APP_LOG_MAX_FILES'] ?? 5));

        appRotateLogFile($logFile, $maxLogBytes, $maxLogFiles);

        ini_set('log_errors', '1');
        ini_set('error_log', $logFile);

        if (PHP_SAPI !== 'cli') {
            ini_set('display_errors', '0');
            ini_set('display_startup_errors', '0');
        }

        set_exception_handler(function (Throwable $e): void {
            appLog('exception', $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            appRenderServerErrorResponse();
        });

        set_error_handler(function (int $severity, string $message, string $file, int $line): bool {
            if (!(error_reporting() & $severity)) {
                return false;
            }

            appLog('php', $message, [
                'severity' => $severity,
                'file' => $file,
                'line' => $line,
            ]);

            return true;
        });

        register_shutdown_function(function (): void {
            $error = error_get_last();
            if ($error === null) {
                return;
            }

            $fatalTypes = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR];
            if (!in_array($error['type'], $fatalTypes, true)) {
                return;
            }

            appLog('fatal', $error['message'], [
                'severity' => $error['type'],
                'file' => $error['file'],
                'line' => $error['line'],
            ]);

            appRenderServerErrorResponse();
        });
    }
}

if (!function_exists('appBasePath')) {
    function appBasePath(): string
    {
        static $basePath = null;

        if ($basePath !== null) {
            return $basePath;
        }

        $appRoot = realpath(__DIR__ . '/../../');
        $documentRoot = realpath((string) ($_SERVER['DOCUMENT_ROOT'] ?? ''));

        if ($appRoot !== false && $documentRoot !== false) {
            $normalizedAppRoot = str_replace('\\', '/', $appRoot);
            $normalizedDocumentRoot = rtrim(str_replace('\\', '/', $documentRoot), '/');

            if (
                $normalizedAppRoot === $normalizedDocumentRoot ||
                strpos($normalizedAppRoot, $normalizedDocumentRoot . '/') === 0
            ) {
                $relativePath = substr($normalizedAppRoot, strlen($normalizedDocumentRoot));
                $basePath = $relativePath === false ? '' : rtrim($relativePath, '/');

                return $basePath;
            }
        }

        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/');
        $dir = rtrim(dirname($scriptName), '/');
        if (substr($dir, -11) === '/assets/php') {
            $dir = substr($dir, 0, -11);
        }

        $basePath = ($dir === '/' || $dir === '\\' || $dir === '.') ? '' : $dir;

        return $basePath;
    }
}

if (!function_exists('appUrl')) {
    function appUrl(string $path = ''): string
    {
        $basePath = appBasePath();
        $trimmedPath = ltrim($path, '/');

        if ($trimmedPath === '') {
            return $basePath !== '' ? $basePath : '/';
        }

        return ($basePath !== '' ? $basePath : '') . '/' . $trimmedPath;
    }
}

configureAppLogging();
