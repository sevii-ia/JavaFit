<?php
require_once 'assets/php/connection.php';
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('cc.title') ?></title>

    <meta name="description" content="<?= t('cc.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('cc.title') ?>">
    <meta property="og:description" content="<?= t('cc.meta_desc') ?>">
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
            <h1><?= t('cc.h1') ?></h1>
            <p><strong><?= t('cc.updated') ?></strong></p>
        </section>

        <section>
            <h2><?= t('cc.s1.h') ?></h2>
            <p><?= t('cc.s1.p') ?></p>
            <ul>
                <li><?= t_raw('cc.s1.li1') ?></li>
                <li><?= t_raw('cc.s1.li2') ?></li>
                <li><?= t_raw('cc.s1.li3') ?></li>
                <li><?= t_raw('cc.s1.li4') ?></li>
            </ul>
            <p><?= t('cc.s1.note') ?></p>
        </section>

        <section>
            <h2><?= t('cc.s2.h') ?></h2>
            <p><?= t('cc.s2.p') ?></p>
            <ul>
                <li><?= t('cc.s2.li1') ?></li>
                <li><?= t('cc.s2.li2') ?></li>
                <li><?= t('cc.s2.li3') ?></li>
                <li><?= t('cc.s2.li4') ?></li>
            </ul>
        </section>

        <section>
            <h2><?= t('cc.s3.h') ?></h2>
            <p><?= t('cc.s3.p') ?></p>
        </section>

        <section>
            <h2><?= t('cc.s4.h') ?></h2>
            <p><?= t('cc.s4.p') ?></p>
        </section>

        <section>
            <h2><?= t('cc.s5.h') ?></h2>
            <p><?= t('cc.s5.p') ?></p>
        </section>

        <section>
            <h2><?= t('cc.s6.h') ?></h2>
            <p><?= t('cc.s6.p') ?></p>
        </section>

        <section>
            <h2><?= t('cc.s7.h') ?></h2>
            <p><?= t('cc.s7.p') ?></p>
        </section>

        <section>
            <h2><?= t('cc.s8.h') ?></h2>
            <p><?= t('cc.s8.p') ?></p>
        </section>

        <section>
            <h2><?= t('cc.s9.h') ?></h2>
            <p><?= t('cc.s9.p') ?></p>
        </section>

        <section>
            <h2><?= t('cc.s10.h') ?></h2>
            <p><?= t('cc.s10.p') ?> <a href="mailto:contacto.javafit@gmail.com">contacto.javafit@gmail.com</a>.</p>
        </section>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>
