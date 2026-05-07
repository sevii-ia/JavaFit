<!-- Author: Vsevolod Zyabkin -->
<?php
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($basePath === '/' || $basePath === '.') {
    $basePath = '';
}

$faviconBase = $basePath . '/assets/img/favicon';
$rootFavicon = $basePath . '/favicon.ico';
$rootAppleTouch = $basePath . '/apple-touch-icon.png';
$rootManifest = $basePath . '/site.webmanifest';
?>
<link rel="icon" type="image/png" href="<?= htmlspecialchars($faviconBase) ?>/favicon-96x96.png" sizes="96x96">
<link rel="icon" type="image/png" href="<?= htmlspecialchars($faviconBase) ?>/web-app-manifest-192x192.png"
    sizes="192x192">
<link rel="icon" type="image/png" href="<?= htmlspecialchars($faviconBase) ?>/web-app-manifest-512x512.png"
    sizes="512x512">
<link rel="icon" type="image/png" href="<?= htmlspecialchars($faviconBase) ?>/apple-touch-icon.png" sizes="180x180">
<link rel="icon" type="image/svg+xml" href="<?= htmlspecialchars($faviconBase) ?>/favicon.svg">
<link rel="icon" href="<?= htmlspecialchars($rootFavicon) ?>" sizes="any">
<link rel="shortcut icon" href="<?= htmlspecialchars($rootFavicon) ?>">
<link rel="apple-touch-icon" sizes="180x180" href="<?= htmlspecialchars($rootAppleTouch) ?>">
<meta name="apple-mobile-web-app-title" content="JavaFit">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">
<meta name="theme-color" content="#6366f1">
<meta name="theme-color" content="#020617" media="(prefers-color-scheme: dark)">
<meta name="theme-color" content="#f8fafc" media="(prefers-color-scheme: light)">
<meta name="application-name" content="JavaFit">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<link rel="manifest" href="<?= htmlspecialchars($rootManifest) ?>">