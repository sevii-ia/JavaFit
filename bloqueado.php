<?php
require_once 'assets/php/connection.php';

// Redirigir si el usuario no está bloqueado
if (empty($_SESSION['bloqueado']) || $_SESSION['bloqueado'] == 0) {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('blocked.title') ?></title>

    <meta name="description" content="<?= t('blocked.meta_desc') ?>">
    <meta name="robots" content="noindex, nofollow">
    <meta name="author" content="Vsevolod Zyabkin">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('blocked.title') ?>">
    <meta property="og:description" content="<?= t('blocked.meta_desc') ?>">
    <meta property="og:image" content="assets/img/favicon.ico">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/bloqueado.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="blocked-card">
            <div class="blocked-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
            </div>
            <h1><?= t('blocked.heading') ?></h1>
            <p><?= t('blocked.body') ?></p>
            <a href="assets/php/logout.php"><?= t('blocked.logout') ?></a>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>
