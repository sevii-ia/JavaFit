<?php
header('Content-Type: application/json');
require_once __DIR__ . '/connection.php';

$diagnostics = [
    'php_version' => phpversion(),
    'curl_enabled' => extension_loaded('curl'),
    'openssl_enabled' => extension_loaded('openssl'),
    'groq_api_key_set' => !empty($_ENV['GROQ_API_KEY']),
    'groq_api_key_length' => strlen($_ENV['GROQ_API_KEY'] ?? ''),
    'env_file_exists' => file_exists(realpath(__DIR__ . '/../') . '/.env'),
    'session_started' => session_status() === PHP_SESSION_ACTIVE,
    'user_logged_in' => !empty($_SESSION['user_id']),
];

// Test cURL connection
if (extension_loaded('curl')) {
    $ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_TIMEOUT => 5,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_POSTFIELDS => json_encode(['test' => true]),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr = curl_error($ch);
    $errno = curl_errno($ch);
    curl_close($ch);
    
    $diagnostics['curl_test'] = [
        'http_code' => $httpCode,
        'curl_error' => $curlErr ?: 'none',
        'curl_errno' => $errno,
        'can_reach_api' => $httpCode > 0 && $errno === 0,
    ];
}

echo json_encode($diagnostics, JSON_PRETTY_PRINT);
