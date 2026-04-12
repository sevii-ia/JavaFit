<?php
// Solo se envía por HTTPS si la conexión es segura
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.use_strict_mode', '1');

// Iniciamos la sesión
session_start();

// Seguridad: Mitigar ataques comunes
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data:; connect-src 'self' https://api.groq.com; frame-src 'none';");
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Valida el token CSRF del cuerpo POST o del encabezado X-CSRF-Token.
function verifyCsrf(): void {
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

// Cargar .env
$dotenv = Dotenv::createImmutable(realpath(__DIR__ . '/../'));
$dotenv->load();

$servidor  = $_ENV['DB_HOST'];
$usuario   = $_ENV['DB_USER'];
$contrasena = $_ENV['DB_PASSWORD'];
$basedatos = $_ENV['DB_NAME'];

// Crear la conexión
$conn = new mysqli($servidor, $usuario, $contrasena, $basedatos);

// Verificar la conexión
if ($conn->connect_error) {
    error_log("Connection failed: {$conn->connect_error}");
    die("Error de conexión. Por favor, inténtalo más tarde.");
}

// Verificar el estado de bloqueo y rol del usuario en cada carga de página
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT nombre, apellido, role, bloqueado, genero FROM usuarios WHERE id_usuario = ?");
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user   = $result->fetch_assoc();
    $stmt->close();

    if ($user) {
        $_SESSION['user_name'] = "{$user['nombre']} {$user['apellido']}";
        $_SESSION['role']      = $user['role'];
        $_SESSION['bloqueado'] = $user['bloqueado'];
        $_SESSION['genero']    = $user['genero'];

        if ($user['bloqueado'] && basename($_SERVER['PHP_SELF']) !== 'bloqueado.php') {
            header('Location: bloqueado.php');
            exit();
        }

        // Esto asegura que el estado de la suscripción se actualice automáticamente sin necesidad de un cron job
        $conn->query("UPDATE suscripciones SET estado = 'cancelado'
            WHERE estado = 'activo' AND fecha_fin IS NOT NULL AND fecha_fin < CURDATE()");

        // Solo obtenemos el plan más reciente para simplificar la lógica de acceso
        $ps = $conn->prepare("SELECT p.id_plan, p.nombre, p.max_rutinas, p.acceso_ejercicios, s.fecha_fin
            FROM suscripciones s
            JOIN planes p ON p.id_plan = s.id_plan
            WHERE s.id_usuario = ? AND s.estado = 'activo'
            ORDER BY s.creado_en DESC LIMIT 1");
        $ps->bind_param('i', $_SESSION['user_id']);
        $ps->execute();
        $plan = $ps->get_result()->fetch_assoc();
        $ps->close();

        $_SESSION['id_plan']          = $plan ? (int)$plan['id_plan'] : null;
        $_SESSION['plan_nombre']      = $plan ? $plan['nombre'] : null;
        $_SESSION['plan_max_rutinas'] = $plan ? $plan['max_rutinas'] : null; // null = no plan
        $_SESSION['plan_ejercicios']  = $plan ? $plan['acceso_ejercicios'] : 'ninguno';
        $_SESSION['plan_fecha_fin']   = $plan ? $plan['fecha_fin'] : null;
    } else {
        session_unset();
        session_destroy();
        header('Location: login.php');
        exit();
    }
} else {
    $_SESSION['user_name']        = null;
    $_SESSION['role']             = null;
    $_SESSION['bloqueado']        = null;
    $_SESSION['genero']           = null;
    $_SESSION['id_plan']          = null;
    $_SESSION['plan_nombre']      = null;
    $_SESSION['plan_max_rutinas'] = null;
    $_SESSION['plan_ejercicios']  = 'ninguno';
    $_SESSION['plan_fecha_fin']   = null;
}
