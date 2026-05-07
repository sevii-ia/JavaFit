<?php
/* Author: Vsevolod Zyabkin */

$root = dirname(__DIR__);
$targets = [
    [
        'source_dir' => $root . '/assets/css',
        'output_dir' => $root . '/assets/min/css',
        'type' => 'css',
    ],
    [
        'source_dir' => $root . '/assets/js',
        'output_dir' => $root . '/assets/min/js',
        'type' => 'js',
    ],
];

function minifyCss(string $css): string
{
    $css = preg_replace('~/\*[^*]*\*+(?:[^/*][^*]*\*+)*/~', '', $css);
    $css = preg_replace('/\s+/', ' ', $css);
    $css = preg_replace('/\s*([{}:;,>+~])\s*/', '$1', $css);
    $css = preg_replace('/;}/', '}', $css);
    return trim((string) $css);
}

function minifyJs(string $js): string
{
    $js = preg_replace('~/\*[^*]*\*+(?:[^/*][^*]*\*+)*/~', '', $js);
    $lines = preg_split("/\r\n|\n|\r/", (string) $js);
    $cleanLines = [];

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || strpos($trimmed, '//') === 0) {
            continue;
        }

        $cleanLines[] = $line;
    }

    $js = implode("\n", $cleanLines);
    $js = preg_replace('/\s+/', ' ', $js);
    $js = preg_replace('/\s*([{}();,:=+\-*\/<>[\]])\s*/', '$1', $js);
    return trim((string) $js);
}

function formatBytes(int $bytes): string
{
    if ($bytes >= 1024 * 1024) {
        return round($bytes / 1024 / 1024, 2) . ' MB';
    }

    if ($bytes >= 1024) {
        return round($bytes / 1024, 2) . ' KB';
    }

    return $bytes . ' B';
}

$totalOriginal = 0;
$totalMinified = 0;
$filesWritten = 0;

foreach ($targets as $target) {
    $dir = $target['source_dir'];
    $outputDir = $target['output_dir'];
    $type = $target['type'];

    if (!is_dir($dir)) {
        continue;
    }

    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0755, true);
    }

    $iterator = new DirectoryIterator($dir);
    foreach ($iterator as $fileInfo) {
        if (!$fileInfo->isFile()) {
            continue;
        }

        $filename = $fileInfo->getFilename();
        if (!preg_match('/\.' . preg_quote($type, '/') . '$/i', $filename) || preg_match('/\.min\.' . preg_quote($type, '/') . '$/i', $filename)) {
            continue;
        }

        $sourcePath = $fileInfo->getPathname();
        $targetFilename = preg_replace('/\.' . preg_quote($type, '/') . '$/i', '.min.' . $type, $filename);
        if ($targetFilename === null) {
            continue;
        }
        $targetPath = $outputDir . '/' . $targetFilename;

        $source = file_get_contents($sourcePath);
        if ($source === false) {
            fwrite(STDERR, "Cannot read {$sourcePath}\n");
            continue;
        }

        $minified = $type === 'css' ? minifyCss($source) : minifyJs($source);
        if ($minified === '') {
            fwrite(STDERR, "Skipped empty output for {$sourcePath}\n");
            continue;
        }

        file_put_contents($targetPath, $minified . PHP_EOL);

        $originalSize = strlen($source);
        $minifiedSize = strlen($minified);
        $totalOriginal += $originalSize;
        $totalMinified += $minifiedSize;
        $filesWritten++;

        $relative = str_replace('\\', '/', substr($targetPath, strlen($root) + 1));
        $saved = $originalSize > 0 ? round((1 - ($minifiedSize / $originalSize)) * 100, 1) : 0;
        echo "{$relative}: " . formatBytes($originalSize) . ' -> ' . formatBytes($minifiedSize) . " ({$saved}% saved)\n";
    }
}

$totalSaved = $totalOriginal > 0 ? round((1 - ($totalMinified / $totalOriginal)) * 100, 1) : 0;
echo "\n{$filesWritten} files minified. Total: " . formatBytes($totalOriginal) . ' -> ' . formatBytes($totalMinified) . " ({$totalSaved}% saved)\n";
