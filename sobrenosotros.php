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

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/sobrenosotros.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <article>
            <aside>
                <figure>
                    <img src="assets/img/foto_empresa.avif" alt="<?= t('about.company.img_alt') ?>">
                </figure>
            </aside>
            <section>
                <h2><?= t('about.company.title') ?></h2>
                <p><?= t('about.company.sub') ?></p>
                <p><?= t('about.company.body') ?></p>
            </section>
        </article>
        <article>
            <section>
                <h2><?= t('about.hector.title') ?></h2>
                <p><?= t('about.hector.sub') ?></p>
                <p><?= t('about.hector.body1') ?></p>
                <p><?= t('about.hector.body2') ?></p>
            </section>
            <aside>
                <figure>
                    <img src="assets/img/hector.avif" alt="<?= t('about.hector.img_alt') ?>">
                </figure>
            </aside>
        </article>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>
