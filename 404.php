<?php
require_once 'assets/php/connection.php';
http_response_code(404);
?>

<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('404.title') ?></title>

    <meta name="description" content="<?= t('404.meta_desc') ?>">
    <meta name="robots" content="noindex, follow">
    <meta name="author" content="Vsevolod Zyabkin">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('404.title') ?>">
    <meta property="og:description" content="<?= t('404.meta_desc') ?>">
    <meta property="og:image" content="assets/img/favicon.ico">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/404.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="error-page">
        <section class="error-card">
            <h1><?= t('404.heading') ?></h1>
            <h2><?= t('404.subheading') ?></h2>
            <p><?= t('404.body') ?></p>

            <div class="error-actions">
                <a href="index.php"><?= t('404.btn_home') ?></a>
                <a href="rutina.php"><?= t('404.btn_routines') ?></a>
            </div>
        </section>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>
