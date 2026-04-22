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

    if (trim($buffer) === '') {
        return [];
    }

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
        'context_pairs' => [],
    ];

    if (preg_match('/^\[(.*?)\]\s+\[(.*?)\]\s+(.*?)(?:\s+\|\s+(.*))?$/', $line, $matches)) {
        $parsed['timestamp'] = $matches[1] ?? '';
        $parsed['level'] = strtoupper($matches[2] ?? 'INFO');
        $parsed['message'] = $matches[3] ?? $line;
        $parsed['context'] = $matches[4] ?? '';
    }

    if ($parsed['context'] !== '') {
        preg_match_all('/(\w+)=(".*?"|\{.*?\}|\[.*?\]|.*?)(?=\s+\w+=|$)/', $parsed['context'], $pairs, PREG_SET_ORDER);
        foreach ($pairs as $pair) {
            $parsed['context_pairs'][] = [
                'key' => $pair[1],
                'value' => trim($pair[2], " \t\n\r\0\x0B\""),
            ];
        }
    }

    return $parsed;
}

function getLogDisplayTimezone(): DateTimeZone
{
    $timezone = getenv('APP_TIMEZONE') ?: ($_ENV['APP_TIMEZONE'] ?? 'Europe/Madrid');

    try {
        return new DateTimeZone($timezone);
    } catch (Throwable $e) {
        return new DateTimeZone('Europe/Madrid');
    }
}

function formatLogTimestamp(string $timestamp): array
{
    if ($timestamp === '') {
        return [
            'display' => '',
            'raw' => '',
            'iso' => '',
        ];
    }

    try {
        $utcTime = new DateTimeImmutable($timestamp, new DateTimeZone('UTC'));
        $localTime = $utcTime->setTimezone(getLogDisplayTimezone());

        return [
            'display' => $localTime->format('Y-m-d H:i:s'),
            'raw' => $utcTime->format('Y-m-d H:i:s') . ' UTC',
            'iso' => $localTime->format(DateTimeInterface::ATOM),
        ];
    } catch (Throwable $e) {
        return [
            'display' => $timestamp,
            'raw' => $timestamp,
            'iso' => '',
        ];
    }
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

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/adminpanel.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <section class="admin-log-hero">
            <div>
                <h1><?= t('admin.logs_h1') ?></h1>
                <p class="admin-log-subtitle"><?= t('admin.logs_subtitle') ?></p>
            </div>
            <div class="admin-log-hero-stats">
                <div class="admin-log-stat-card">
                    <span class="admin-log-stat-label"><?= t('admin.logs_results') ?></span>
                    <strong class="admin-log-stat-value"><?= count($entries) ?></strong>
                </div>
                <div class="admin-log-stat-card">
                    <span class="admin-log-stat-label"><?= t('admin.logs_file') ?></span>
                    <code class="admin-log-stat-code"><?= htmlspecialchars(basename($logFile)) ?></code>
                </div>
            </div>
        </section>

        <div class="admin-log-toolbar admin-log-toolbar-surface">
            <form method="GET" class="admin-log-form js-admin-log-form" role="search">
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

                <button type="button" class="admin-log-submit js-admin-log-apply"><?= t('admin.logs_apply') ?></button>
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
                    <?php $formattedTime = formatLogTimestamp($entry['timestamp']); ?>
                    <article class="admin-log-card">
                        <div class="admin-log-head">
                            <div class="admin-log-head-primary">
                                <span class="admin-log-pill admin-log-pill-<?= strtolower($entry['level']) ?>"><?= htmlspecialchars($entry['level']) ?></span>
                                <span class="admin-log-time" title="<?= htmlspecialchars($formattedTime['raw']) ?>">
                                    <?= htmlspecialchars($formattedTime['display'] ?: t('admin.logs_no_time')) ?>
                                </span>
                            </div>
                            <?php if ($entry['context_pairs']): ?>
                                <div class="admin-log-chip-row">
                                    <?php foreach (array_slice($entry['context_pairs'], 0, 4) as $pair): ?>
                                        <span class="admin-log-chip">
                                            <strong><?= htmlspecialchars($pair['key']) ?></strong>
                                            <span><?= htmlspecialchars(mb_strimwidth($pair['value'], 0, 44, '...')) ?></span>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <h2 class="admin-log-message"><?= htmlspecialchars($entry['message']) ?></h2>
                        <?php if ($entry['context'] !== ''): ?>
                            <details class="admin-log-details">
                                <summary class="admin-log-details-summary"><?= t('admin.logs_view_context') ?></summary>
                                <pre class="admin-log-context"><?= htmlspecialchars($entry['context']) ?></pre>
                            </details>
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
    <script>
        (function () {
            const form = document.querySelector('.js-admin-log-form');
            const applyBtn = document.querySelector('.js-admin-log-apply');
            if (!form || !applyBtn) return;

            form.addEventListener('submit', function (event) {
                event.preventDefault();
            });

            applyBtn.addEventListener('click', function () {
                const formData = new FormData(form);
                const params = new URLSearchParams();

                for (const [key, value] of formData.entries()) {
                    const trimmed = String(value).trim();
                    if (trimmed !== '') {
                        params.set(key, trimmed);
                    }
                }

                const query = params.toString();
                window.location.href = query ? ('adminlogs.php?' + query) : 'adminlogs.php';
            });
        })();
    </script>
</body>
</html>
