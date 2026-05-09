<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/connection.php';
$conn = appDbConnection();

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

$logFile = $_ENV['APP_LOG_FILE'] ?? (__DIR__ . '/../logs/app.log');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_logs'])) {
    verifyCsrf();

    $cleared = false;
    if (!is_file($logFile)) {
        $cleared = touch($logFile);
    } else {
        $cleared = file_put_contents($logFile, '', LOCK_EX) !== false;
    }

    $redirectStatus = $cleared ? 'cleared' : 'error';
    header('Location: adminlogs.php?status=' . $redirectStatus);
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
        return ['display' => '', 'compact' => '', 'raw' => '', 'iso' => ''];
    }

    try {
        $utcTime = new DateTimeImmutable($timestamp, new DateTimeZone('UTC'));
        $localTime = $utcTime->setTimezone(getLogDisplayTimezone());

        return [
            'display' => $localTime->format('d M Y, H:i'),
            'compact' => $localTime->format('d M, H:i'),
            'raw' => $utcTime->format('Y-m-d H:i:s') . ' UTC',
            'iso' => $localTime->format(DateTimeInterface::ATOM),
        ];
    } catch (Throwable $e) {
        return ['display' => $timestamp, 'compact' => $timestamp, 'raw' => $timestamp, 'iso' => ''];
    }
}

$limit = (int) ($_GET['limit'] ?? 200);
$limit = max(50, min($limit, 500));
$levelFilter = strtoupper(trim($_GET['level'] ?? ''));
$search = trim($_GET['q'] ?? '');
$status = trim($_GET['status'] ?? '');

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
