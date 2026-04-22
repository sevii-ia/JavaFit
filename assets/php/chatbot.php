<?php
/* Author: Vsevolod Zyabkin */
ob_start();

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    appLog('php', $errstr, [
        'severity' => $errno,
        'file' => $errfile,
        'line' => $errline,
    ]);
    ob_clean();
    http_response_code(500);
    echo json_encode(['error' => 'Error interno del servidor.']);
    exit();
});

try {
    require_once __DIR__ . '/connection.php';
    ob_clean();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['error' => 'MГ©todo no permitido']);
        exit();
    }

    $apiKey = $_ENV['GROQ_API_KEY'] ?? '';
    if (!$apiKey || $apiKey === 'your_groq_api_key_here') {
        http_response_code(503);
        echo json_encode(['error' => 'Servicio de IA no configurado']);
        exit();
    }

    $userMessage = trim($_POST['message'] ?? '');
    if ($userMessage === '') {
        http_response_code(400);
        echo json_encode(['error' => 'Mensaje vacГ­o']);
        exit();
    }

    $rawHistory = $_POST['history'] ?? '[]';
    $history    = json_decode($rawHistory, true);
    if (!is_array($history)) {
        $history = [];
    }

    $messages = [];
    foreach ($history as $entry) {
        $role    = ($entry['role'] ?? '') === 'assistant' ? 'assistant' : 'user';
        $content = trim($entry['content'] ?? '');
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
        if (strlen($json) < 15000) {
            break;
        }
        array_shift($messages);
    }

    $userContext = '';
    if (!empty($_SESSION['user_id'])) {
        try {
            $uid  = (int)$_SESSION['user_id'];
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
                        ? (int)date_diff(date_create($profile['fecha_nacimiento']), date_create('today'))->y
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
                        "GГ©nero: {$profile['genero']}",
                    ];
                    if ($edad) {
                        $lines[] = "Edad: {$edad} aГ±os";
                    }
                    if ($profile['altura']) {
                        $lines[] = "Altura: {$profile['altura']} cm";
                    }
                    if ($profile['peso']) {
                        $lines[] = "Peso: {$profile['peso']} kg";
                    }
                    if ($imc) {
                        $lines[] = "IMC: {$imc} ({$imcCategoria})";
                    }
                    $lines[] = "Plan activo: " . ($profile['plan_nombre'] ?? 'Sin suscripciГіn');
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
                        . "rutinas o planes de alimentaciГіn.";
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
        'role'    => 'system',
        'content' => 'Eres FitBot, el asistente virtual de JavaFit, una plataforma de fitness online. '
                   . 'Ayudas a los usuarios con preguntas sobre ejercicios, rutinas de entrenamiento, '
                   . 'nutriciГіn deportiva, planes de suscripciГіn y el uso de la plataforma. '
                   . 'SГ© siempre amable, motivador y conciso (mГЎximo 3 pГЎrrafos por respuesta). '
                   . 'Si el usuario escribe en otro idioma, responde en ese mismo idioma. '
                   . 'No respondas preguntas que no estГ©n relacionadas con fitness, salud o la plataforma JavaFit.'
                   . $userContext,
    ];

    $payload = [
        'model'       => 'llama-3.3-70b-versatile',
        'messages'    => [$systemPrompt, ...$messages],
        'max_tokens'  => 512,
        'temperature' => 0.7,
    ];

    $ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
    if (!$ch) {
        appLog('chatbot', 'cURL init failed');
        http_response_code(500);
        echo json_encode(['error' => 'Error interno del servidor.']);
        exit();
    }

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE),
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey,
        ],
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS      => 5,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    $errno    = curl_errno($ch);
    curl_close($ch);

    if ($errno !== 0) {
        appLog('chatbot', 'cURL error', ['error' => $curlErr]);
        http_response_code(503);
        echo json_encode(['error' => 'Error de conexión con el servicio de IA.']);
        exit();
    }

    if (!$response) {
        http_response_code(500);
        echo json_encode(['error' => 'Respuesta vacГ­a del servicio de IA']);
        exit();
    }

    $data = json_decode($response, true);

    if ($httpCode !== 200) {
        http_response_code(502);
        echo json_encode(['error' => 'El servicio de IA no respondiГі correctamente']);
        exit();
    }

    if (empty($data['choices'][0]['message']['content'])) {
        http_response_code(502);
        echo json_encode(['error' => 'El asistente no pudo responder. IntГ©ntalo de nuevo.']);
        exit();
    }

    echo json_encode([
        'reply' => $data['choices'][0]['message']['content'],
    ]);
} catch (Exception $e) {
    appLog('chatbot', 'Fatal error', [
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
    ]);
    ob_clean();
    http_response_code(500);
    echo json_encode(['error' => 'Error interno del servidor. Por favor, intГ©ntalo de nuevo.']);
    exit();
}
