<?php require_once 'assets/php/maintenance_init.php'; ?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('maint.title') ?></title>
    <meta name="description" content="<?= t('maint.meta_desc') ?>">
    <meta name="robots" content="noindex, nofollow">
    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/maintenance.css">
</head>

<body>
    <main class="maintenance-page">
        <section class="maintenance-card">
            <span class="maintenance-kicker"><?= t('maint.kicker') ?></span>
            <h1><?= t('maint.h1') ?></h1>
            <p class="maintenance-copy">
                <?= $message !== '' ? htmlspecialchars($message) : t('maint.body') ?>
            </p>
            <p class="maintenance-note"><?= t('maint.note') ?></p>
            <menu class="maintenance-actions">
                <a href="login.php" class="maintenance-link"><?= t('maint.admin_login') ?></a>
                <a href="./" class="maintenance-link maintenance-link-secondary"><?= t('maint.retry') ?></a>
            </menu>
        </section>
    </main>
</body>

</html>
