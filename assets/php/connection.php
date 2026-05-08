<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/bootstrap.php';

// ini_set para sesiones, obligatorio antes de session_start()
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    ini_set('session.use_strict_mode', '1');
    session_start();
}

require_once __DIR__ . '/lang.php';
init_lang();
require_once __DIR__ . '/google_auth.php';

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

function appUrl(string $path = ''): string
{
    $basePath = appBasePath();
    $trimmedPath = ltrim($path, '/');

    if ($trimmedPath === '') {
        return $basePath !== '' ? $basePath : '/';
    }

    return ($basePath !== '' ? $basePath : '') . '/' . $trimmedPath;
}

if (appIsMaintenanceEnabled() && !appAllowsMaintenanceBypass()) {
    if (
        (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) ||
        (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    ) {
        http_response_code(503);
        header('Retry-After: 3600');
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode([
            'error' => 'Servicio temporalmente en mantenimiento.',
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit();
    }

    $maintenanceUrl = appUrl('maintenance.php');

    http_response_code(503);
    header('Retry-After: 3600');
    header('Location: ' . $maintenanceUrl, true, 302);
    exit();
}

// Detectar si la petición es una llamada AJAX/API (no navegador)
function isApiRequest(): bool
{
    return (
        (isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') ||
        (isset($_SERVER['HTTP_ACCEPT']) &&
            strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) ||
        in_array(basename($_SERVER['PHP_SELF']), ['chatbot.php'])
    );
}

// Seguridad: solo para páginas HTML, no para respuestas JSON/API
if (!isApiRequest()) {
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data:; connect-src 'self'; frame-src 'none';");
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

// Token CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Valida el token CSRF del cuerpo POST o del encabezado X-CSRF-Token.
function verifyCsrf(): void
{
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Token de seguridad inválido. Recarga la página.']);
        exit();
    }
}

// Cargar variables de entorno
use Dotenv\Dotenv;

// Autocarga de Composer
require_once __DIR__ . '/../../vendor/autoload.php';

// En produccion se usa solo .env.public; .env.local solo sobreescribe en local.
$envFiles = ['.env.public'];
if (appIsLocalEnvironment()) {
    $envFiles[] = '.env.local';
}

$dotenv = Dotenv::createMutable(__DIR__ . '/..', $envFiles, false);
$dotenv->load();

$servidor = $_ENV['DB_HOST'];
$usuario = $_ENV['DB_USER'];
$contrasena = $_ENV['DB_PASSWORD'];
$basedatos = $_ENV['DB_NAME'];

// Crear la conexión
$conn = new mysqli($servidor, $usuario, $contrasena, $basedatos);

// Verificar la conexión
if ($conn->connect_error) {
    appLog('db', 'Connection failed', ['error' => $conn->connect_error]);
    if (isApiRequest()) {
        http_response_code(503);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Error de conexión con la base de datos.']);
        exit();
    }
    die("Error de conexión. Por favor, inténtalo más tarde.");
}

// Verificar el estado de bloqueo y rol del usuario en cada carga de página
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT nombre, apellido, role, bloqueado, genero FROM usuarios WHERE id_usuario = ?");
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if ($user) {
        $_SESSION['user_name'] = "{$user['nombre']} {$user['apellido']}";
        $_SESSION['role'] = $user['role'];
        $_SESSION['bloqueado'] = $user['bloqueado'];
        $_SESSION['genero'] = $user['genero'];

        if ($user['bloqueado'] && basename($_SERVER['PHP_SELF']) !== 'bloqueado.php') {
            if (isApiRequest()) {
                http_response_code(403);
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Tu cuenta está bloqueada.']);
                exit();
            }
            header('Location: ' . appUrl('bloqueado.php'));
            exit();
        }

        // Actualizar suscripciones expiradas
        $conn->query("UPDATE suscripciones SET estado = 'cancelado'
            WHERE estado = 'activo' AND fecha_fin IS NOT NULL AND fecha_fin < CURDATE()");

        // Obtener plan activo
        $ps = $conn->prepare("SELECT p.id_plan, p.nombre, p.max_rutinas, p.acceso_ejercicios, s.fecha_fin
            FROM suscripciones s
            JOIN planes p ON p.id_plan = s.id_plan
            WHERE s.id_usuario = ? AND s.estado = 'activo'
            ORDER BY s.creado_en DESC, s.id_suscripcion DESC LIMIT 1");
        $ps->bind_param('i', $_SESSION['user_id']);
        $ps->execute();
        $plan = $ps->get_result()->fetch_assoc();
        $ps->close();

        $_SESSION['id_plan'] = $plan ? (int) $plan['id_plan'] : null;
        $_SESSION['plan_nombre'] = $plan ? $plan['nombre'] : null;
        $_SESSION['plan_max_rutinas'] = ($plan && $plan['max_rutinas'] !== null) ? (int) $plan['max_rutinas'] : null;
        $_SESSION['plan_ejercicios'] = $plan ? $plan['acceso_ejercicios'] : 'ninguno';
        $_SESSION['plan_fecha_fin'] = $plan ? $plan['fecha_fin'] : null;
    } else {
        session_unset();
        session_destroy();
        if (isApiRequest()) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Sesión expirada. Recarga la página.']);
            exit();
        }
        header('Location: ' . appUrl('login.php'));
        exit();
    }
} else {
    $_SESSION['user_name'] = null;
    $_SESSION['role'] = null;
    $_SESSION['bloqueado'] = null;
    $_SESSION['genero'] = null;
    $_SESSION['id_plan'] = null;
    $_SESSION['plan_nombre'] = null;
    $_SESSION['plan_max_rutinas'] = null;
    $_SESSION['plan_ejercicios'] = 'ninguno';
    $_SESSION['plan_fecha_fin'] = null;
}
