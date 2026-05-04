<?php
require_once 'assets/php/connection.php';
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('terms.title') ?></title>

    <meta name="description" content="<?= t('terms.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('terms.title') ?>">
    <meta property="og:description" content="<?= t('terms.meta_desc') ?>">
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
            <h1><?= t('terms.h1') ?></h1>
            <p><strong><?= t('terms.updated') ?></strong></p>
        </section>

        <section>
            <h2><?= t('terms.s1.h') ?></h2>
            <p><?= t('terms.s1.p') ?></p>
        </section>

        <section>
            <h2><?= t('terms.s2.h') ?></h2>
            <p><?= t('terms.s2.p') ?></p>
            <ul>
                <li><?= t('terms.s2.li1') ?></li>
                <li><?= t('terms.s2.li2') ?></li>
                <li><?= t('terms.s2.li3') ?></li>
                <li><?= t('terms.s2.li4') ?></li>
                <li><?= t('terms.s2.li5') ?></li>
            </ul>
        </section>

        <section>
            <h2><?= t('terms.s3.h') ?></h2>
            <p><?= t('terms.s3.p') ?></p>
            <ul>
                <li><?= t('terms.s3.li1') ?></li>
                <li><?= t('terms.s3.li2') ?></li>
                <li><?= t('terms.s3.li3') ?></li>
                <li><?= t('terms.s3.li4') ?></li>
                <li><?= t('terms.s3.li5') ?></li>
            </ul>
        </section>

        <section>
            <h2><?= t('terms.s4.h') ?></h2>
            <p><?= t('terms.s4.p') ?></p>
        </section>

        <section>
            <h2><?= t('terms.s5.h') ?></h2>
            <p><?= t('terms.s5.p') ?></p>
        </section>

        <section>
            <h2><?= t('terms.s6.h') ?></h2>
            <p><?= t('terms.s6.p') ?></p>
        </section>

        <section>
            <h2><?= t('terms.s7.h') ?></h2>
            <p><?= t('terms.s7.p') ?></p>
        </section>

        <section>
            <h2><?= t('terms.s8.h') ?></h2>
            <p><?= t('terms.s8.p') ?></p>
        </section>

        <section>
            <h2><?= t('terms.s9.h') ?></h2>
            <p><?= t('terms.s9.p') ?> <a href="mailto:contacto.javafit@gmail.com">contacto.javafit@gmail.com</a>.</p>
        </section>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>
