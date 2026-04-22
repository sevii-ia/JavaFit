<?php
require_once 'assets/php/connection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$stmt = $conn->prepare("SELECT role FROM usuarios WHERE id_usuario = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$adminUser = $result->fetch_assoc();
$stmt->close();

if (!$adminUser || $adminUser['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

function tailFileLines(string $path, int $limit): array
{
    if (!is_file($path) || $limit <= 0) {
        return [];
    }

    $handle = fopen($path, 'rb');
    if ($handle === false) {
        return [];
    }

    $buffer = '';
    $chunkSize = 4096;
    $lineCount = 0;
    fseek($handle, 0, SEEK_END);
    $position = ftell($handle);

    while ($position > 0 && $lineCount <= $limit) {
        $readSize = min($chunkSize, $position);
        $position -= $readSize;
        fseek($handle, $position);
        $chunk = fread($handle, $readSize);
        if ($chunk === false) {
            break;
        }
        $buffer = $chunk . $buffer;
        $lineCount = substr_count($buffer, "\n");
    }

    fclose($handle);

    $lines = preg_split("/\r\n|\n|\r/", trim($buffer));
    if (!is_array($lines)) {
        return [];
    }

    return array_slice($lines, -$limit);
}

function parseLogLine(string $line): array
{
    $parsed = [
        'timestamp' => '',
        'level' => 'INFO',
        'message' => $line,
        'context' => '',
        'raw' => $line,
    ];

    if (preg_match('/^\[(.*?)\]\s+\[(.*?)\]\s+(.*?)(?:\s+\|\s+(.*))?$/', $line, $matches)) {
        $parsed['timestamp'] = $matches[1] ?? '';
        $parsed['level'] = strtoupper($matches[2] ?? 'INFO');
        $parsed['message'] = $matches[3] ?? $line;
        $parsed['context'] = $matches[4] ?? '';
    }

    return $parsed;
}

$logFile = $_ENV['APP_LOG_FILE'] ?? (__DIR__ . '/assets/logs/app.log');
$limit = (int)($_GET['limit'] ?? 200);
$limit = max(50, min($limit, 500));
$levelFilter = strtoupper(trim($_GET['level'] ?? ''));
$search = trim($_GET['q'] ?? '');

$rawLines = tailFileLines($logFile, $limit);
$entries = array_reverse(array_map('parseLogLine', $rawLines));

if ($levelFilter !== '') {
    $entries = array_values(array_filter($entries, static function (array $entry) use ($levelFilter): bool {
        return $entry['level'] === $levelFilter;
    }));
}

if ($search !== '') {
    $entries = array_values(array_filter($entries, static function (array $entry) use ($search): bool {
        return mb_stripos($entry['raw'], $search) !== false;
    }));
}

$counts = [];
foreach ($entries as $entry) {
    $counts[$entry['level']] = ($counts[$entry['level']] ?? 0) + 1;
}
ksort($counts);
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('admin.logs_title') ?></title>

    <meta name="description" content="<?= t('admin.logs_meta_desc') ?>">
    <meta name="robots" content="noindex, nofollow">
    <meta name="author" content="Vsevolod Zyabkin">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/adminpanel.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <h1><?= t('admin.logs_h1') ?></h1>

        <div class="admin-log-toolbar">
            <form method="GET" class="admin-log-form">
                <div class="admin-search-wrap">
                    <svg class="admin-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8" />
                        <path d="M21 21l-4.35-4.35" />
                    </svg>
                    <input type="search" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="<?= t('admin.logs_search_ph') ?>" class="admin-search-input" autocomplete="off">
                </div>

                <select name="level" class="admin-filter-select">
                    <option value=""><?= t('admin.logs_all_levels') ?></option>
                    <?php foreach (['AUTH', 'CHATBOT', 'DB', 'ERROR', 'EXCEPTION', 'FATAL', 'MAIL', 'PHP', 'RUTINA'] as $level): ?>
                        <option value="<?= $level ?>" <?= $levelFilter === $level ? 'selected' : '' ?>><?= $level ?></option>
                    <?php endforeach; ?>
                </select>

                <select name="limit" class="admin-filter-select">
                    <?php foreach ([100, 200, 300, 500] as $option): ?>
                        <option value="<?= $option ?>" <?= $limit === $option ? 'selected' : '' ?>><?= t('admin.logs_last') ?> <?= $option ?></option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="admin-log-submit"><?= t('admin.logs_apply') ?></button>
                <a href="adminlogs.php" class="admin-log-reset"><?= t('admin.clear_filters') ?></a>
            </form>

            <div class="admin-log-meta">
                <p><strong><?= t('admin.logs_file') ?></strong> <code><?= htmlspecialchars($logFile) ?></code></p>
                <p><strong><?= t('admin.logs_results') ?></strong> <?= count($entries) ?></p>
            </div>
        </div>

        <?php if ($counts): ?>
            <div class="admin-log-summary">
                <?php foreach ($counts as $level => $count): ?>
                    <span class="admin-log-pill admin-log-pill-<?= strtolower($level) ?>"><?= htmlspecialchars($level) ?>: <?= $count ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <section class="admin-log-list">
            <?php if (!is_file($logFile)): ?>
                <div class="admin-log-empty">
                    <h2><?= t('admin.logs_empty_title') ?></h2>
                    <p><?= t('admin.logs_empty_missing') ?></p>
                </div>
            <?php elseif (!$entries): ?>
                <div class="admin-log-empty">
                    <h2><?= t('admin.logs_empty_title') ?></h2>
                    <p><?= t('admin.logs_empty_filtered') ?></p>
                </div>
            <?php else: ?>
                <?php foreach ($entries as $entry): ?>
                    <article class="admin-log-card">
                        <div class="admin-log-head">
                            <span class="admin-log-pill admin-log-pill-<?= strtolower($entry['level']) ?>"><?= htmlspecialchars($entry['level']) ?></span>
                            <time class="admin-log-time"><?= htmlspecialchars($entry['timestamp'] ?: t('admin.logs_no_time')) ?></time>
                        </div>
                        <h2 class="admin-log-message"><?= htmlspecialchars($entry['message']) ?></h2>
                        <?php if ($entry['context'] !== ''): ?>
                            <pre class="admin-log-context"><?= htmlspecialchars($entry['context']) ?></pre>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <div class="admin-log-footer-actions">
            <a href="adminpanel.php" class="admin-action-link admin-action-link-secondary"><?= t('admin.logs_back') ?></a>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>
