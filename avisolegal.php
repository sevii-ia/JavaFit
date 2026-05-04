<?php
require_once 'assets/php/connection.php';
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('legal.title') ?></title>

    <meta name="description" content="<?= t('legal.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('legal.title') ?>">
    <meta property="og:description" content="<?= t('legal.meta_desc') ?>">
    <meta property="og:image" content="assets/img/favicon/web-app-manifest-512x512.png">

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/politicas.css">
</head>

<body>
    <?php include 'header.php'; ?>
    <main>
        <section>
            <h1><?= t('legal.h1') ?></h1>
            <p><strong><?= t('legal.updated') ?></strong></p>
        </section>
        <section>
            <h2><?= t('legal.s1.h') ?></h2>
            <p><?= t('legal.s1.p') ?></p>
            <ul>
                <li><strong><?= t('legal.s1.owner') ?></strong></li>
                <li><strong><?= t('legal.s1.email') ?>:</strong> <a href="mailto:contacto.javafit@gmail.com">contacto.javafit@gmail.com</a></li>
                <li><strong><?= t('legal.s1.address') ?></strong></li>
            </ul>
        </section>
        <section>
            <h2><?= t('legal.s2.h') ?></h2>
            <p><?= t('legal.s2.p') ?></p>
        </section>
        <section>
            <h2><?= t('legal.s3.h') ?></h2>
            <p><?= t('legal.s3.p') ?></p>
        </section>
        <section>
            <h2><?= t('legal.s4.h') ?></h2>
            <p><?= t('legal.s4.p') ?></p>
        </section>
        <section>
            <h2><?= t('legal.s5.h') ?></h2>
            <p><?= t('legal.s5.p') ?></p>
        </section>
        <section>
            <h2><?= t('legal.s6.h') ?></h2>
            <p><?= t('legal.s6.p') ?></p>
        </section>
        <section>
            <h2><?= t('legal.s7.h') ?></h2>
            <p><?= t('legal.s7.p') ?></p>
        </section>
        <section>
            <h2><?= t('legal.s8.h') ?></h2>
            <p><?= t('legal.s8.p') ?> <a href="mailto:contacto.javafit@gmail.com">contacto.javafit@gmail.com</a>.</p>
        </section>
    </main>
    <?php include 'footer.php'; ?>
</body>

</html>
