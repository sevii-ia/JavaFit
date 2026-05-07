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

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="<?= htmlspecialchars(appUrl('assets/css/reset.css')) ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars(appUrl('assets/css/404.css')) ?>">
</head>

<body>
    <?php include 'header.php'; ?>

    <main class="error-page">
        <section class="error-card">
            <h1><?= t('404.heading') ?></h1>
            <h2><?= t('404.subheading') ?></h2>
            <p><?= t('404.body') ?></p>

            <section class="error-actions">
                <a href="<?= htmlspecialchars(appUrl()) ?>"><?= t('404.btn_home') ?></a>
                <a href="<?= htmlspecialchars(appUrl('rutina.php')) ?>"><?= t('404.btn_routines') ?></a>
            </section>
        </section>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>