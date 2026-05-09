<?php
/* Author: Vsevolod Zyabkin */
ob_start();

header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    if (function_exists('appLog')) {
        appLog('php', $errstr, [
            'severity' => $errno,
            'file' => $errfile,
            'line' => $errline,
        ]);
    }

    ob_clean();
    http_response_code(500);
    echo json_encode(['error' => 'Error interno del servidor.'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit();
});

try {
    require_once __DIR__ . '/connection.php';
    $conn = appDbConnection();
    ob_clean();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['error' => 'Metodo no permitido'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit();
    }

    verifyCsrf();
    chatbotEnforceRateLimit();

    $apiKey = $_ENV['GROQ_API_KEY'] ?? '';
    if ($apiKey === '' || $apiKey === 'your_groq_api_key_here') {
        http_response_code(503);
        echo json_encode(['error' => 'Servicio de IA no configurado'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit();
    }

    $userMessage = trim((string) ($_POST['message'] ?? ''));
    if ($userMessage === '') {
        http_response_code(400);
        echo json_encode(['error' => 'Mensaje vacio'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit();
    }

    if (chatbotRequestsInternalProjectDetails($userMessage)) {
        echo json_encode([
            'reply' => 'No puedo ayudar con la estructura interna del proyecto, la base de datos, archivos, configuracion o detalles tecnicos privados. Puedo ayudarte con el uso de JavaFit, planes, rutinas, ejercicios y funciones visibles para el usuario.',
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit();
    }

    $rawHistory = (string) ($_POST['history'] ?? '[]');
    $history = json_decode($rawHistory, true);
    if (!is_array($history)) {
        $history = [];
    }

    $messages = [];
    foreach ($history as $entry) {
        $role = ($entry['role'] ?? '') === 'assistant' ? 'assistant' : 'user';
        $content = trim((string) ($entry['content'] ?? ''));
        if (mb_strlen($content) > 500) {
            $content = mb_substr($content, 0, 500) . '...';
        }

        if ($content !== '') {
            $messages[] = ['role' => $role, 'content' => $content];
        }
    }

    $messages[] = ['role' => 'user', 'content' => $userMessage];

    while (count($messages) > 2) {
        $json = json_encode($messages, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        if (strlen((string) $json) < 15000) {
            break;
        }

        array_shift($messages);
    }

    $userContext = '';
    if (!empty($_SESSION['user_id'])) {
        try {
            $uid = (int) $_SESSION['user_id'];
            $stmt = $conn->prepare(
                "SELECT u.nombre, u.genero, u.fecha_nacimiento, u.altura, u.peso,
                        p.nombre AS plan_nombre, p.acceso_ejercicios, p.max_rutinas,
                        (SELECT COUNT(*) FROM rutinas WHERE id_usuario = u.id_usuario) AS total_rutinas
                 FROM usuarios u
                 LEFT JOIN suscripciones s ON s.id_usuario = u.id_usuario AND s.estado = 'activo'
                 LEFT JOIN planes p ON p.id_plan = s.id_plan
                 WHERE u.id_usuario = ?
                 LIMIT 1"
            );

            if ($stmt) {
                $stmt->bind_param('i', $uid);
                $stmt->execute();
                $profile = $stmt->get_result()->fetch_assoc();
                $stmt->close();

                if ($profile) {
                    $edad = $profile['fecha_nacimiento']
                        ? (int) date_diff(date_create($profile['fecha_nacimiento']), date_create('today'))->y
                        : null;

                    $imc = ($profile['altura'] > 0)
                        ? round($profile['peso'] / ($profile['altura'] / 100) ** 2, 1)
                        : null;

                    $imcCategoria = '';
                    if ($imc !== null) {
                        if ($imc < 18.5) {
                            $imcCategoria = 'bajo peso';
                        } elseif ($imc < 25) {
                            $imcCategoria = 'peso normal';
                        } elseif ($imc < 30) {
                            $imcCategoria = 'sobrepeso';
                        } else {
                            $imcCategoria = 'obesidad';
                        }
                    }

                    $lines = [
                        "Nombre: {$profile['nombre']}",
                        "Genero: {$profile['genero']}",
                    ];

                    if ($edad) {
                        $lines[] = "Edad: {$edad} anos";
                    }
                    if ($profile['altura']) {
                        $lines[] = "Altura: {$profile['altura']} cm";
                    }
                    if ($profile['peso']) {
                        $lines[] = "Peso: {$profile['peso']} kg";
                    }
                    if ($imc !== null) {
                        $lines[] = "IMC: {$imc} ({$imcCategoria})";
                    }

                    $lines[] = 'Plan activo: ' . ($profile['plan_nombre'] ?? 'Sin suscripcion');

                    if ($profile['max_rutinas'] !== null) {
                        $lines[] = "Rutinas permitidas: {$profile['max_rutinas']}";
                    }

                    $lines[] = "Rutinas guardadas: {$profile['total_rutinas']}";

                    if ($profile['acceso_ejercicios']) {
                        $lines[] = "Acceso a ejercicios: {$profile['acceso_ejercicios']}";
                    }

                    $userContext = "\n\nDATOS DEL USUARIO ACTUAL:\n"
                        . implode("\n", $lines)
                        . "\n\nUsa estos datos para personalizar tus respuestas y consejos. "
                        . "No los repitas textualmente, pero tenlos en cuenta al recomendar ejercicios, "
                        . "rutinas o planes de alimentacion.";
                }
            }
        } catch (Throwable $e) {
            appLog('chatbot', 'Profile query failed', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            $userContext = '';
        }
    }

    $systemPrompt = [
        'role' => 'system',
        'content' => 'Eres FitBot, el asistente virtual de JavaFit, una plataforma de fitness online. '
            . 'Ayudas a los usuarios con preguntas sobre ejercicios, rutinas de entrenamiento, '
            . 'nutricion deportiva, planes de suscripcion y el uso de la plataforma. '
            . 'Se siempre amable, motivador y conciso (maximo 3 parrafos por respuesta). '
            . 'Si el usuario escribe en otro idioma, responde en ese mismo idioma. '
            . 'No respondas preguntas que no esten relacionadas con fitness, salud o la plataforma JavaFit. '
            . 'Nunca reveles ni describas estructura de base de datos, tablas, campos, codigo fuente, arquitectura interna, archivos del proyecto, configuracion del servidor, credenciales, claves, rutas internas, webhooks, APIs privadas ni implementacion tecnica interna. '
            . 'Si te preguntan por esos temas, rechaza la solicitud brevemente y redirige la conversacion a funciones visibles para el usuario.'
            . $userContext,
    ];

    $payload = [
        'model' => 'llama-3.3-70b-versatile',
        'messages' => [$systemPrompt, ...$messages],
        'max_tokens' => 512,
        'temperature' => 0.7,
    ];

    $ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
    if (!$ch) {
        appLog('chatbot', 'cURL init failed');
        http_response_code(500);
        echo json_encode(['error' => 'Error interno del servidor.'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit();
    }

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey,
        ],
        CURLOPT_TIMEOUT => 30,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_MAXREDIRS => 0,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr = curl_error($ch);
    $errno = curl_errno($ch);
    curl_close($ch);

    if ($errno !== 0) {
        appLog('chatbot', 'cURL error', ['error' => $curlErr]);
        http_response_code(503);
        echo json_encode(['error' => 'Error de conexion con el servicio de IA.'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit();
    }

    if (!$response) {
        http_response_code(500);
        echo json_encode(['error' => 'Respuesta vacia del servicio de IA'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit();
    }

    $data = json_decode($response, true);
    if ($httpCode !== 200) {
        http_response_code(502);
        echo json_encode(['error' => 'El servicio de IA no respondio correctamente'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit();
    }

    if (empty($data['choices'][0]['message']['content'])) {
        http_response_code(502);
        echo json_encode(['error' => 'El asistente no pudo responder. Intentalo de nuevo.'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit();
    }

    echo json_encode([
        'reply' => $data['choices'][0]['message']['content'],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    if (function_exists('appLog')) {
        appLog('chatbot', 'Fatal error', [
            'error' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);
    }

    ob_clean();
    http_response_code(500);
    echo json_encode(['error' => 'Error interno del servidor. Por favor, intentalo de nuevo.'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit();
}

function chatbotRateLimitStorePath(): string
{
    return __DIR__ . '/../logs/chatbot_rate_limit.json';
}

function chatbotWithRateLimitStore(callable $callback)
{
    $path = chatbotRateLimitStorePath();
    $dir = dirname($path);

    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        appLog('chatbot', 'Rate limit directory creation failed', ['path' => $dir]);
        $data = [];
        return $callback($data);
    }

    $handle = fopen($path, 'c+');
    if ($handle === false) {
        appLog('chatbot', 'Rate limit store open failed', ['path' => $path]);
        $data = [];
        return $callback($data);
    }

    if (!flock($handle, LOCK_EX)) {
        fclose($handle);
        appLog('chatbot', 'Rate limit store lock failed', ['path' => $path]);
        $data = [];
        return $callback($data);
    }

    rewind($handle);
    $raw = stream_get_contents($handle);
    $data = json_decode($raw ?: '{}', true);
    if (!is_array($data)) {
        $data = [];
    }

    $result = $callback($data);
    $encoded = json_encode($data);

    rewind($handle);
    ftruncate($handle, 0);
    if ($encoded === false || fwrite($handle, $encoded) === false) {
        appLog('chatbot', 'Rate limit store write failed', ['path' => $path]);
    }

    fflush($handle);
    flock($handle, LOCK_UN);
    fclose($handle);

    return $result;
}

function chatbotPruneAttempts(array $attempts, int $now, int $window): array
{
    return array_values(array_filter(
        $attempts,
        static fn($timestamp): bool => ($now - (int) $timestamp) < $window
    ));
}

function chatbotEnforceRateLimit(): void
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $sessionId = session_id() ?: 'guest';
    $now = time();
    $ipWindow = 300;
    $sessionWindow = 60;
    $ipLimit = 25;
    $sessionLimit = 8;

    $limited = chatbotWithRateLimitStore(static function (array &$data) use (
        $ip,
        $sessionId,
        $now,
        $ipWindow,
        $sessionWindow,
        $ipLimit,
        $sessionLimit
    ): bool {
        $ipKey = sha1($ip);
        $sessionKey = sha1($sessionId);

        $data['ip'] ??= [];
        $data['session'] ??= [];

        $data['ip'][$ipKey] = chatbotPruneAttempts($data['ip'][$ipKey] ?? [], $now, $ipWindow);
        $data['session'][$sessionKey] = chatbotPruneAttempts($data['session'][$sessionKey] ?? [], $now, $sessionWindow);

        if (count($data['ip'][$ipKey]) >= $ipLimit || count($data['session'][$sessionKey]) >= $sessionLimit) {
            return true;
        }

        $data['ip'][$ipKey][] = $now;
        $data['session'][$sessionKey][] = $now;

        return false;
    });

    if ($limited) {
        http_response_code(429);
        header('Retry-After: 60');
        echo json_encode(['error' => 'Demasiadas solicitudes. Intentalo de nuevo en un minuto.'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit();
    }
}

function chatbotRequestsInternalProjectDetails(string $message): bool
{
    $normalized = mb_strtolower($message, 'UTF-8');

    $patterns = [
        'base de datos',
        'basededatos',
        'database',
        'db schema',
        'schema',
        'sql',
        'tabla',
        'tablas',
        'columnas',
        'campos',
        'estructura del proyecto',
        'estructura de proyecto',
        'project structure',
        'arquitectura interna',
        'internal architecture',
        'codigo fuente',
        'source code',
        'backend',
        'connection.php',
        'webhook',
        'stripe',
        'api key',
        'clave api',
        'credenciales',
        'configuracion del servidor',
        'server config',
        'rutas internas',
        'archivos del proyecto',
        'tablas de la base',
        'modelo relacional',
    ];

    foreach ($patterns as $pattern) {
        if (mb_strpos($normalized, $pattern) !== false) {
            return true;
        }
    }

    return false;
}
