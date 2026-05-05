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

    <main class="policy-main">
        <section class="mb-5 pb-4 border-bottom policy-divider">
            <section class="d-flex align-items-center gap-3 mb-2">
                <span class="policy-heading-accent d-inline-block"></span>
                <h1 class="h2 fw-bold mb-0 text-white"><?= t('legal.h1') ?></h1>
            </section>
            <p class="text-secondary small mb-0"><strong><?= t('legal.updated') ?></strong></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('legal.s1.h') ?></h2>
            </section>
            <p class="text-secondary mb-2"><?= t('legal.s1.p') ?></p>
            <address class="policy-contact">
                <span><?= t('legal.s1.owner') ?></span>
                <span>
                    <strong><?= t('legal.s1.email') ?>:</strong>
                    <a href="mailto:contacto.javafit@gmail.com">contacto.javafit@gmail.com</a>
                </span>
                <span><?= t('legal.s1.address') ?></span>
            </address>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('legal.s2.h') ?></h2>
            </section>
            <p class="text-secondary mb-0"><?= t('legal.s2.p') ?></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('legal.s3.h') ?></h2>
            </section>
            <p class="text-secondary mb-0"><?= t('legal.s3.p') ?></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('legal.s4.h') ?></h2>
            </section>
            <p class="text-secondary mb-0"><?= t('legal.s4.p') ?></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('legal.s5.h') ?></h2>
            </section>
            <p class="text-secondary mb-0"><?= t('legal.s5.p') ?></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('legal.s6.h') ?></h2>
            </section>
            <p class="text-secondary mb-0"><?= t('legal.s6.p') ?></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('legal.s7.h') ?></h2>
            </section>
            <p class="text-secondary mb-0"><?= t('legal.s7.p') ?></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('legal.s8.h') ?></h2>
            </section>
            <p class="text-secondary mb-2"><?= t('legal.s8.p') ?></p>
            <address class="policy-contact">
                <span>
                    <strong><?= t('privacy.s12.email') ?>:</strong>
                    <a href="mailto:contacto.javafit@gmail.com">contacto.javafit@gmail.com</a>
                </span>
            </address>
        </section>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>