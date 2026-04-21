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

function getAudienceRecipients(mysqli $conn, string $audience): array {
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
                $planMap = ['basico' => 'Básico', 'pro' => 'Pro', 'elite' => 'Élite'];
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

            default:
                return [];
        }
    } catch (Throwable $e) {
        error_log('getAudienceRecipients error: ' . $e->getMessage());
        return [];
    }
}

function audienceCount(mysqli $conn, string $key): int {
    return count(getAudienceRecipients($conn, $key));
}

$audienceKeys = ['newsletter', 'todos', 'activos', 'basico', 'pro', 'elite'];
$audienceLabelKeys = [
    'newsletter' => 'ec.aud_newsletter',
    'todos'      => 'ec.aud_todos',
    'activos'    => 'ec.aud_activos',
    'basico'     => 'ec.aud_basico',
    'pro'        => 'ec.aud_pro',
    'elite'      => 'ec.aud_elite',
];

$audienceCounts = [];
foreach ($audienceKeys as $k) {
    $audienceCounts[$k] = audienceCount($conn, $k);
}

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
        $recipients = getAudienceRecipients($conn, $audience);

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
            if ($failed) $msg .= " · " . t('ec.recipients', ['count' => $failed]) . " failed";
            $sendResult = [
                'type'   => $failed === 0 ? 'success' : 'warn',
                'msg'    => "Enviados: {$sent}" . ($failed ? " · Fallidos: {$failed}" : ''),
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

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('ec.title') ?>">
    <meta property="og:description" content="<?= t('ec.meta_desc') ?>">
    <meta property="og:image" content="assets/img/favicon.ico">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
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
                    <button type="button" id="ec-preview-close" class="ec-modal-close">✕</button>
                </div>
                <div class="ec-modal-body">
                    <iframe id="ec-preview-frame" title="<?= t('ec.preview_title') ?>"></iframe>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
    <script src="assets/js/enviarcorreos.js"></script>
</body>

</html>
