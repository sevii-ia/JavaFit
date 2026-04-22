<?php
require_once 'assets/php/connection.php';
require_once 'assets/php/enviarcorreos.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$stmt = $conn->prepare("SELECT role FROM usuarios WHERE id_usuario = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$adminUser = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$adminUser || $adminUser['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

function getAudienceRecipients(mysqli $conn, string $audience, array $userIds = []): array {
    try {
        switch ($audience) {
            case 'newsletter':
                $res = $conn->query(
                    "SELECT correo, nombre FROM usuarios
                     WHERE quiere_newsletter = 1 AND bloqueado = 0"
                );
                return ($res) ? $res->fetch_all(MYSQLI_ASSOC) : [];

            case 'todos':
                $res = $conn->query(
                    "SELECT correo, nombre FROM usuarios WHERE bloqueado = 0"
                );
                return ($res) ? $res->fetch_all(MYSQLI_ASSOC) : [];

            case 'activos':
                $res = $conn->query(
                    "SELECT DISTINCT u.correo, u.nombre FROM usuarios u
                     INNER JOIN suscripciones s ON s.id_usuario = u.id_usuario
                     WHERE s.estado = 'activo' AND u.bloqueado = 0"
                );
                return ($res) ? $res->fetch_all(MYSQLI_ASSOC) : [];

            case 'basico':
            case 'pro':
            case 'elite':
                $planMap = ['basico' => 'Basico', 'pro' => 'Pro', 'elite' => 'Elite'];
                $nombre  = $planMap[$audience];
                $stmt    = $conn->prepare(
                    "SELECT DISTINCT u.correo, u.nombre FROM usuarios u
                     INNER JOIN suscripciones s ON s.id_usuario = u.id_usuario
                     INNER JOIN planes p ON p.id_plan = s.id_plan
                     WHERE p.nombre = ? AND s.estado = 'activo' AND u.bloqueado = 0"
                );
                if (!$stmt) return [];
                $stmt->bind_param('s', $nombre);
                $stmt->execute();
                $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                $stmt->close();
                return $rows;

            case 'seleccionados':
                if (empty($userIds)) return [];
                $placeholders = implode(',', array_fill(0, count($userIds), '?'));
                $types = str_repeat('i', count($userIds));
                $stmt = $conn->prepare(
                    "SELECT correo, nombre FROM usuarios
                     WHERE id_usuario IN ($placeholders) AND bloqueado = 0"
                );
                if (!$stmt) return [];
                $stmt->bind_param($types, ...$userIds);
                $stmt->execute();
                $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                $stmt->close();
                return $rows;

            default:
                return [];
        }
    } catch (Throwable $e) {
        appLog('mail', 'getAudienceRecipients error', ['error' => $e->getMessage()]);
        return [];
    }
}

function audienceCount(mysqli $conn, string $key): int {
    return count(getAudienceRecipients($conn, $key));
}

function buildCampaignHtml(string $subject, string $bodyText): string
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

function enviarcorreosJsonResponse(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit();
}

$audienceKeys = ['newsletter', 'todos', 'activos', 'basico', 'pro', 'elite', 'seleccionados'];
$audienceLabelKeys = [
    'newsletter'    => 'ec.aud_newsletter',
    'todos'         => 'ec.aud_todos',
    'activos'       => 'ec.aud_activos',
    'basico'        => 'ec.aud_basico',
    'pro'           => 'ec.aud_pro',
    'elite'         => 'ec.aud_elite',
    'seleccionados' => 'ec.aud_seleccionados',
];

$audienceCounts = [];
foreach ($audienceKeys as $k) {
    $audienceCounts[$k] = ($k === 'seleccionados') ? 0 : audienceCount($conn, $k);
}

$allUsers = [];
$res = $conn->query(
    "SELECT id_usuario, nombre, apellido, correo FROM usuarios
     WHERE bloqueado = 0 ORDER BY nombre, apellido"
);
if ($res) $allUsers = $res->fetch_all(MYSQLI_ASSOC);

$sendResult = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $subject   = trim($_POST['subject']   ?? '');
    $bodyText  = trim($_POST['body']      ?? '');
    $audience  = $_POST['audience']       ?? 'newsletter';

    if (!$subject || !$bodyText) {
        $sendResult = ['type' => 'error', 'msg' => t('ec.err_required')];
    } elseif (!in_array($audience, $audienceKeys, true)) {
        $sendResult = ['type' => 'error', 'msg' => t('ec.err_audience')];
    } else {
        $userIds = [];
        if ($audience === 'seleccionados') {
            $rawIds  = (array)($_POST['user_ids'] ?? []);
            $userIds = array_values(array_unique(array_filter(
                array_map('intval', $rawIds),
                fn($id) => $id > 0
            )));
        }
        $recipients = getAudienceRecipients($conn, $audience, $userIds);

        if (empty($recipients)) {
            $sendResult = ['type' => 'error', 'msg' => t('ec.err_no_recip')];
        } else {
            $htmlBody = emailLayout('
                <h1 style="margin:0 0 20px;font-size:1.4rem;font-weight:800;color:#1e293b;">
                    ' . htmlspecialchars($subject) . '
                </h1>
                <div style="color:#334155;font-size:0.95rem;line-height:1.75;white-space:pre-wrap;">'
                    . htmlspecialchars($bodyText)
                . '</div>
            ');

            $sent   = 0;
            $failed = 0;
            foreach ($recipients as $u) {
                $ok = sendMail(
                    $u['correo'],
                    $_ENV['MAIL_USER'],
                    $_ENV['MAIL_FROM_NAME'],
                    $subject,
                    $htmlBody
                );
                $ok ? $sent++ : $failed++;
            }

            $msg = t('ec.recipients', ['count' => $sent]);
            if ($failed) $msg .= " В· " . t('ec.recipients', ['count' => $failed]) . " failed";
            $sendResult = [
                'type'   => $failed === 0 ? 'success' : 'warn',
                'msg'    => "Enviados: {$sent}" . ($failed ? " В· Fallidos: {$failed}" : ''),
                'sent'   => $sent,
                'failed' => $failed,
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('ec.title') ?></title>

    <meta name="description" content="<?= t('ec.meta_desc') ?>">
    <meta name="robots" content="noindex, nofollow">
    <meta name="author" content="Vsevolod Zyabkin">

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/enviarcorreos.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="ec-header">
            <h1><?= t('ec.h1') ?></h1>
            <a href="adminpanel.php" class="ec-back-btn"><?= t('ec.back') ?></a>
        </div>

        <?php if ($sendResult): ?>
        <div class="ec-msg ec-msg--<?= $sendResult['type'] ?>">
            <?= htmlspecialchars($sendResult['msg']) ?>
        </div>
        <?php endif; ?>

        <form method="POST" class="ec-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

            <div class="ec-field">
                <label for="audience"><?= t('ec.audience_label') ?></label>
                <div class="ec-audience-wrap">
                    <select id="audience" name="audience" class="ec-select">
                        <?php foreach ($audienceKeys as $key): ?>
                        <option value="<?= $key ?>"
                            data-count="<?= $audienceCounts[$key] ?>"
                            <?= (($_POST['audience'] ?? 'newsletter') === $key) ? 'selected' : '' ?>>
                            <?= t($audienceLabelKeys[$key]) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <span id="ec-count-badge" class="ec-count-badge">
                        <?= t('ec.recipients', ['count' => $audienceCounts[$_POST['audience'] ?? 'newsletter'] ?? 0]) ?>
                    </span>
                </div>

                <div id="ec-user-picker" class="ec-user-picker"
                     data-selected-label="<?= t('ec.picker_selected') ?>"
                     data-empty-label="<?= t('ec.picker_empty') ?>"
                     hidden>
                    <input type="text" id="ec-picker-search" class="ec-picker-search"
                           placeholder="<?= t('ec.picker_search_ph') ?>"
                           autocomplete="off">
                    <div id="ec-picker-list" class="ec-picker-list"></div>
                    <div class="ec-picker-footer">
                        <label class="ec-picker-all-label">
                            <input type="checkbox" id="ec-picker-all">
                            <span><?= t('ec.picker_select_all') ?></span>
                        </label>
                        <span id="ec-picker-count" class="ec-picker-count">
                            0 <?= t('ec.picker_selected') ?>
                        </span>
                    </div>
                </div>
            </div>

            <div class="ec-field">
                <label for="subject"><?= t('ec.subject_label') ?></label>
                <input type="text" id="subject" name="subject"
                       placeholder="<?= t('ec.subject_ph') ?>"
                       value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>"
                       required>
            </div>

            <div class="ec-field">
                <label for="body"><?= t('ec.body_label') ?></label>
                <textarea id="body" name="body" required
                          placeholder="<?= t('ec.body_ph') ?>"><?= htmlspecialchars($_POST['body'] ?? '') ?></textarea>
                <p class="ec-hint"><?= t('ec.hint') ?></p>
            </div>

            <div class="ec-actions">
                <button type="button" id="ec-preview-btn" class="ec-btn ec-btn--secondary">
                    <?= t('ec.preview') ?>
                </button>
                <button type="submit" class="ec-btn ec-btn--primary">
                    <?= t('ec.send') ?>
                </button>
            </div>
        </form>

        <div id="ec-preview-modal" class="ec-modal" hidden>
            <div class="ec-modal-box">
                <div class="ec-modal-header">
                    <span><?= t('ec.preview_title') ?></span>
                    <button type="button" id="ec-preview-close" class="ec-modal-close">вњ•</button>
                </div>
                <div class="ec-modal-body">
                    <iframe id="ec-preview-frame" title="<?= t('ec.preview_title') ?>"></iframe>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
    <script>const EC_USERS = <?= json_encode($allUsers, JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
    <script src="assets/js/enviarcorreos.js"></script>
</body>

</html>
