<?php
// Iniciamos la sesión
session_start();

// Cargar variables de entorno
use Dotenv\Dotenv;

// Autocarga de Composer
require_once __DIR__ . '/../../vendor/autoload.php';

// Cargar .env
$dotenv = Dotenv::createImmutable(
    realpath(__DIR__ . '/../')
);
$dotenv->load();

$servidor = $_ENV['DB_HOST'];
$usuario = $_ENV['DB_USER'];
$contrasena = $_ENV['DB_PASSWORD'];
$basedatos = $_ENV['DB_NAME'];

// Crear la conexión
$conn = new mysqli($servidor, $usuario, $contrasena, $basedatos);

// Verificar la conexión
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// Verificar el estado de bloqueo y rol del usuario en cada carga de página
if (isset($_SESSION['user_id'])) {

    $stmt = $conn->prepare("SELECT nombre, apellido, role, bloqueado FROM usuarios WHERE id_usuario = ?");
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if ($user) {
        $_SESSION['user_name'] = $user['nombre'] . ' ' . $user['apellido'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['bloqueado'] = $user['bloqueado'];

        // Redirigir si el usuario está bloqueado
        if ($user['bloqueado'] && basename($_SERVER['PHP_SELF']) !== 'bloqueado.php') {
            header('Location: bloqueado.php');
            exit();
        }
    } else {
        // Usuario no encontrado, cerrar sesión
        session_unset();
        session_destroy();
        header('Location: login.php');
        exit();
    }

} else {
    $_SESSION['user_name'] = null;
    $_SESSION['role'] = null;
    $_SESSION['bloqueado'] = null;
}
?>