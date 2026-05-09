<?php
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/enviarcorreos.php';
$conn = appDbConnection();

header('Content-Type: application/json; charset=UTF-8');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'msg' => 'Sesion expirada.'], JSON_UNESCAPED_UNICODE);
    exit();
}

$stmt = $conn->prepare("SELECT role FROM usuarios WHERE id_usuario = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$adminUser = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$adminUser || $adminUser['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['ok' => false, 'msg' => 'Acceso denegado.'], JSON_UNESCAPED_UNICODE);
    exit();
}

verifyCsrf();

function ecJson(array $payload, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit();
}

function ecGetAudienceRecipients(mysqli $conn, string $audience, array $userIds = []): array
{
    try {
        switch ($audience) {
            case 'newsletter':
                $res = $conn->query(
                    "SELECT correo, nombre FROM usuarios
                     WHERE quiere_newsletter = 1 AND bloqueado = 0"
                );
                return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];

            case 'todos':
                $res = $conn->query(
                    "SELECT correo, nombre FROM usuarios WHERE bloqueado = 0"
                );
                return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];

            case 'activos':
                $res = $conn->query(
                    "SELECT DISTINCT u.correo, u.nombre FROM usuarios u
                     INNER JOIN suscripciones s ON s.id_usuario = u.id_usuario
                     WHERE s.estado = 'activo' AND u.bloqueado = 0"
                );
                return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];

            case 'basico':
            case 'pro':
            case 'elite':
                $planMap = ['basico' => 'Basico', 'pro' => 'Pro', 'elite' => 'Elite'];
                $nombre = $planMap[$audience];
                $stmt = $conn->prepare(
                    "SELECT DISTINCT u.correo, u.nombre FROM usuarios u
                     INNER JOIN suscripciones s ON s.id_usuario = u.id_usuario
                     INNER JOIN planes p ON p.id_plan = s.id_plan
                     WHERE p.nombre = ? AND s.estado = 'activo' AND u.bloqueado = 0"
                );
                if (!$stmt)
                    return [];
                $stmt->bind_param('s', $nombre);
                $stmt->execute();
                $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                $stmt->close();
                return $rows;

            case 'seleccionados':
                if (empty($userIds))
                    return [];
                $placeholders = implode(',', array_fill(0, count($userIds), '?'));
                $types = str_repeat('i', count($userIds));
                $stmt = $conn->prepare(
                    "SELECT correo, nombre FROM usuarios
                     WHERE id_usuario IN ($placeholders) AND bloqueado = 0"
                );
                if (!$stmt)
                    return [];
                $stmt->bind_param($types, ...$userIds);
                $stmt->execute();
                $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                $stmt->close();
                return $rows;

            default:
                return [];
        }
    } catch (Throwable $e) {
        appLog('mail', 'ecGetAudienceRecipients error', ['error' => $e->getMessage()]);
        return [];
    }
}

function ecBuildCampaignHtml(string $subject, string $bodyText): string
{
    return emailLayout('
        <h1 style="margin:0 0 20px;font-size:1.4rem;font-weight:800;color:#1e293b;">
            ' . htmlspecialchars($subject) . '
        </h1>
        <div style="color:#334155;font-size:0.95rem;line-height:1.75;white-space:pre-wrap;">'
        . htmlspecialchars($bodyText)
        . '</div>
    ');
}

$subject = trim($_POST['subject'] ?? '');
$bodyText = trim($_POST['body'] ?? '');
$audience = $_POST['audience'] ?? 'newsletter';
$batchAction = trim($_POST['batch_action'] ?? '');
$allowedAudiences = ['newsletter', 'todos', 'activos', 'basico', 'pro', 'elite', 'seleccionados'];

$userIds = [];
if ($audience === 'seleccionados') {
    $rawIds = (array) ($_POST['user_ids'] ?? []);
    $userIds = array_values(array_unique(array_filter(
        array_map('intval', $rawIds),
        fn($id) => $id > 0
    )));
}

if ($subject === '' || $bodyText === '') {
    ecJson(['ok' => false, 'msg' => t('ec.err_required')], 422);
}

if (!in_array($audience, $allowedAudiences, true)) {
    ecJson(['ok' => false, 'msg' => t('ec.err_audience')], 422);
}

if ($batchAction === 'start') {
    $recipients = ecGetAudienceRecipients($conn, $audience, $userIds);
    if (empty($recipients)) {
        ecJson(['ok' => false, 'msg' => t('ec.err_no_recip')], 422);
    }

    $jobId = bin2hex(random_bytes(16));
    $_SESSION['mail_jobs'][$jobId] = [
        'subject' => $subject,
        'htmlBody' => ecBuildCampaignHtml($subject, $bodyText),
        'recipients' => array_values($recipients),
        'sent' => 0,
        'failed' => 0,
        'offset' => 0,
        'fromEmail' => $_ENV['MAIL_USER'] ?? '',
        'fromName' => $_ENV['MAIL_FROM_NAME'] ?? 'JavaFit',
    ];

    ecJson([
        'ok' => true,
        'job_id' => $jobId,
        'total' => count($recipients),
    ]);
}

if ($batchAction === 'step') {
    $jobId = trim($_POST['job_id'] ?? '');
    $batchSize = (int) ($_POST['batch_size'] ?? 10);
    $batchSize = max(1, min($batchSize, 25));
    $job = $_SESSION['mail_jobs'][$jobId] ?? null;

    if (!$job || !is_array($job)) {
        ecJson(['ok' => false, 'msg' => 'Mail job not found.'], 404);
    }

    $slice = array_slice($job['recipients'], (int) $job['offset'], $batchSize);
    if ($slice === []) {
        unset($_SESSION['mail_jobs'][$jobId]);
        ecJson([
            'ok' => true,
            'done' => true,
            'processed' => (int) $job['offset'],
            'total' => count($job['recipients']),
            'sent' => (int) $job['sent'],
            'failed' => (int) $job['failed'],
        ]);
    }

    $batchResult = sendMailBatch(
        $slice,
        (string) $job['fromEmail'],
        (string) $job['fromName'],
        (string) $job['subject'],
        (string) $job['htmlBody']
    );

    $job['offset'] += count($slice);
    $job['sent'] += (int) $batchResult['sent'];
    $job['failed'] += (int) $batchResult['failed'];

    $total = count($job['recipients']);
    $done = $job['offset'] >= $total;

    if ($done) {
        unset($_SESSION['mail_jobs'][$jobId]);
    } else {
        $_SESSION['mail_jobs'][$jobId] = $job;
    }

    ecJson([
        'ok' => true,
        'done' => $done,
        'processed' => (int) $job['offset'],
        'total' => $total,
        'sent' => (int) $job['sent'],
        'failed' => (int) $job['failed'],
    ]);
}

ecJson(['ok' => false, 'msg' => 'Unsupported batch action.'], 400);
