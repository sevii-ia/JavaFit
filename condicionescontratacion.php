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

    <main class="policy-main">
        <section class="mb-5 pb-4 border-bottom policy-divider">
            <section class="d-flex align-items-center gap-3 mb-2">
                <span class="policy-heading-accent d-inline-block"></span>
                <h1 class="h2 fw-bold mb-0"><?= t('cc.h1') ?></h1>
            </section>
            <p class="text-secondary small mb-0"><strong><?= t('cc.updated') ?></strong></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('cc.s1.h') ?></h2>
            </section>
            <p class="text-secondary mb-2"><?= t('cc.s1.p') ?></p>
            <ul class="policy-list mb-2">
                <li><?= t_raw('cc.s1.li1') ?></li>
                <li><?= t_raw('cc.s1.li2') ?></li>
                <li><?= t_raw('cc.s1.li3') ?></li>
                <li><?= t_raw('cc.s1.li4') ?></li>
            </ul>
            <p class="text-secondary mb-0"><?= t('cc.s1.note') ?></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('cc.s2.h') ?></h2>
            </section>
            <p class="text-secondary mb-2"><?= t('cc.s2.p') ?></p>
            <ul class="policy-list mb-0">
                <li><?= t_raw('cc.s2.li1') ?></li>
                <li><?= t_raw('cc.s2.li2') ?></li>
                <li><?= t_raw('cc.s2.li3') ?></li>
                <li><?= t_raw('cc.s2.li4') ?></li>
            </ul>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('cc.s3.h') ?></h2>
            </section>
            <p class="text-secondary mb-0"><?= t('cc.s3.p') ?></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('cc.s4.h') ?></h2>
            </section>
            <p class="text-secondary mb-0"><?= t('cc.s4.p') ?></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('cc.s5.h') ?></h2>
            </section>
            <p class="text-secondary mb-0"><?= t('cc.s5.p') ?></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('cc.s6.h') ?></h2>
            </section>
            <p class="text-secondary mb-0"><?= t('cc.s6.p') ?></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('cc.s7.h') ?></h2>
            </section>
            <p class="text-secondary mb-0"><?= t('cc.s7.p') ?></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('cc.s8.h') ?></h2>
            </section>
            <p class="text-secondary mb-0"><?= t('cc.s8.p') ?></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('cc.s9.h') ?></h2>
            </section>
            <p class="text-secondary mb-0"><?= t('cc.s9.p') ?></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('cc.s10.h') ?></h2>
            </section>
            <p class="text-secondary mb-0"><?= t('cc.s10.p') ?></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('cc.s11.h') ?></h2>
            </section>
            <p class="text-secondary mb-2"><?= t('cc.s11.p') ?></p>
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
