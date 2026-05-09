<?php
/* Author: Vsevolod Zyabkin */
if (!defined('JAVAFIT_HEADER_LIGHT')) {
    require_once __DIR__ . '/connection.php';
}

if (!isset($conn) && function_exists('appDbConnection')) {
    $conn = appDbConnection();
}

$currentPage = $currentPage ?? basename($_SERVER['PHP_SELF']);
$headerFoto = $headerFoto ?? null;
$headerInicial = $headerInicial ?? '';

if ($headerInicial === '' && !empty($_SESSION['user_name'])) {
    $headerInicial = strtoupper(function_exists('mb_substr')
        ? mb_substr((string) $_SESSION['user_name'], 0, 1)
        : substr((string) $_SESSION['user_name'], 0, 1));
}

if ($headerFoto === null && !empty($_SESSION['user_id']) && isset($conn) && $conn instanceof mysqli) {
    $userId = (int) $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT foto_path, nombre FROM usuarios WHERE id_usuario = ?");
    if ($stmt) {
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $result->num_rows === 1) {
            $headerUser = $result->fetch_assoc();
            $headerFoto = $headerUser['foto_path'] ?: null;
            $headerInicial = strtoupper(function_exists('mb_substr')
                ? mb_substr((string) $headerUser['nombre'], 0, 1)
                : substr((string) $headerUser['nombre'], 0, 1));
        }
        $stmt->close();
    }
}

$currentUrl = strtok($_SERVER['REQUEST_URI'], '?');
$otherParams = $_GET;
unset($otherParams['lang']);
$extra = $otherParams ? '&' . http_build_query($otherParams) : '';
$langEs = $currentUrl . '?lang=es' . $extra;
$langEn = $currentUrl . '?lang=en' . $extra;
$activeLang = current_lang();
