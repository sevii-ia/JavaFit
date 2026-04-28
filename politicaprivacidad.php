<?php
require_once 'assets/php/connection.php';
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('privacy.title') ?></title>

    <meta name="description" content="<?= t('privacy.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('privacy.title') ?>">
    <meta property="og:description" content="<?= t('privacy.meta_desc') ?>">
    <meta property="og:image" content="assets/img/favicon/web-app-manifest-512x512.png">

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/politicaprivacidad.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main class="policy-main">
        <section class="mb-5 pb-4 border-bottom policy-sectionider">
            <section class="d-flex align-items-center gap-3 mb-2">
                <span class="policy-heading-accent d-inline-block"></span>
                <h1 class="h2 fw-bold mb-0"><?= t('privacy.h1') ?></h1>
            </section>
            <p class="text-secondary small mb-0"><strong><?= t('privacy.updated') ?></strong></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('privacy.s1.h') ?></h2>
            </section>
            <p class="text-secondary mb-2"><?= t('privacy.s1.p') ?></p>
            <ul class="policy-list mb-0">
                <li><?= t_raw('privacy.s1.li1') ?></li>
                <li><?= t_raw('privacy.s1.li2') ?></li>
                <li><?= t_raw('privacy.s1.li3') ?></li>
            </ul>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('privacy.s2.h') ?></h2>
            </section>
            <p class="text-secondary mb-2"><?= t('privacy.s2.intro') ?></p>
            <ul class="policy-list mb-0">
                <li><?= t_raw('privacy.s2.li1') ?></li>
                <li><?= t_raw('privacy.s2.li2') ?></li>
                <li><?= t_raw('privacy.s2.li3') ?></li>
                <li><?= t_raw('privacy.s2.li4') ?></li>
                <li><?= t_raw('privacy.s2.li5') ?></li>
            </ul>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('privacy.s3.h') ?></h2>
            </section>
            <p class="text-secondary mb-2"><?= t('privacy.s3.intro') ?></p>
            <ul class="policy-list mb-0">
                <li><?= t_raw('privacy.s3.li1') ?></li>
                <li><?= t_raw('privacy.s3.li2') ?></li>
                <li><?= t_raw('privacy.s3.li3') ?></li>
                <li><?= t_raw('privacy.s3.li4') ?></li>
            </ul>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('privacy.s4.h') ?></h2>
            </section>
            <p class="text-secondary mb-2"><?= t('privacy.s4.p') ?></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('privacy.s5.h') ?></h2>
            </section>
            <p class="text-secondary mb-2"><?= t('privacy.s5.p') ?></p>
            <ul class="policy-list mb-0">
                <li><?= t_raw('privacy.s5.li1') ?></li>
                <li><?= t_raw('privacy.s5.li2') ?></li>
                <li><?= t_raw('privacy.s5.li3') ?></li>
            </ul>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('privacy.s6.h') ?></h2>
            </section>
            <p class="text-secondary mb-2"><?= t('privacy.s6.intro') ?></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('privacy.s7.h') ?></h2>
            </section>
            <p class="text-secondary mb-2"><?= t('privacy.s7.p') ?></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('privacy.s8.h') ?></h2>
            </section>
            <p class="text-secondary mb-2"><?= t('privacy.s8.intro') ?></p>
            <ul class="policy-list mb-0">
                <li><?= t_raw('privacy.s8.li1') ?></li>
                <li><?= t_raw('privacy.s8.li2') ?></li>
                <li><?= t_raw('privacy.s8.li3') ?></li>
                <li><?= t_raw('privacy.s8.li4') ?></li>
                <li><?= t_raw('privacy.s8.li5') ?></li>
                <li><?= t_raw('privacy.s8.li6') ?></li>
                <li><?= t_raw('privacy.s8.li7') ?></li>
                <li><?= t_raw('privacy.s8.li8') ?></li>
            </ul>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('privacy.s9.h') ?></h2>
            </section>
            <p class="text-secondary mb-2"><?= t('privacy.s9.p') ?></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('privacy.s10.h') ?></h2>
            </section>
            <p class="text-secondary mb-2"><?= t('privacy.s10.p') ?> <a href="politicacookies"
                    class="text-decoration-none text-accent"><?= t('footer.nav.cookies') ?></a>.</p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('privacy.s11.h') ?></h2>
            </section>
            <p class="text-secondary mb-2"><?= t('privacy.s11.p') ?></p>
        </section>

        <section class="mb-5">
            <section class="d-flex align-items-center gap-3 mb-3">
                <span class="policy-section-line d-inline-block"></span>
                <h2 class="policy-heading fw-bold mb-0"><?= t('privacy.s12.h') ?></h2>
            </section>
            <p class="text-secondary mb-2"><?= t('privacy.s12.intro') ?></p>
            <address class="policy-contact">
                <strong><?= t('privacy.s12.email') ?>:</strong> <a href="mailto:contacto.javafit@gmail.com"
                    class="text-decoration-none text-accent">contacto.javafit@gmail.com</a>
                <?= t('privacy.s12.address') ?>
            </address>
        </section>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>