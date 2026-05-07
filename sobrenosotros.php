<?php
require_once 'assets/php/connection.php';
?>

<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('about.title') ?></title>

    <meta name="description" content="<?= t('about.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa, Hector Giner">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('about.og_title') ?>">
    <meta property="og:description" content="<?= t('about.og_desc') ?>">
    <meta property="og:image" content="assets/img/foto_empresa.avif">
    <meta property="og:locale" content="<?= t('html.lang') === 'en' ? 'en_GB' : 'es_ES' ?>">

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/sobrenosotros.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>

        <article class="ab-block">
            <aside class="ab-img-col">
                <figure>
                    <img src="assets/img/foto_empresa.avif" alt="<?= t('about.company.img_alt') ?>" loading="eager"
                        decoding="async">
                </figure>
            </aside>
            <section class="ab-text ab-odd">
                <h2><?= t('about.company.title') ?></h2>
                <p><?= t('about.company.sub') ?></p>
                <p><?= t('about.company.body') ?></p>
            </section>
        </article>

        <article class="ab-block">
            <section class="ab-text ab-even">
                <h2><?= t('about.hector.title') ?></h2>
                <p><?= t('about.hector.sub') ?></p>
                <p><?= t('about.hector.body1') ?></p>
                <p><?= t('about.hector.body2') ?></p>
            </section>
            <aside class="ab-img-col">
                <figure>
                    <img src="assets/img/hector.avif" alt="<?= t('about.hector.img_alt') ?>" loading="lazy"
                        decoding="async" style="object-position: top;">
                </figure>
            </aside>
        </article>

    </main>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>