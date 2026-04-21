<?php
require_once 'assets/php/connection.php';
?>

<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('index.title') ?></title>

    <meta name="description" content="<?= t('index.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa, Hector Giner">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('index.og_title') ?>">
    <meta property="og:description" content="<?= t('index.og_desc') ?>">
    <meta property="og:image" content="assets/img/index/oficinas.avif">
    <meta property="og:locale" content="<?= t('html.lang') === 'en' ? 'en_GB' : 'es_ES' ?>">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/index.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <article class="d-flex align-items-center px-5 hero-section">
            <section class="text-center hero-content ">
                <h1><?= t('index.hero.title') ?></h1>
                <p><?= t('index.hero.sub') ?></p>
                <?php if (empty($_SESSION['user_id'])): ?>
                <a href="registrar" class="btn hero-btn"><?= t('index.hero.btn') ?></a>
                <?php endif; ?>
            </section>
        </article>

        <article class="d-flex flex-column flex-md-row about-section">
            <aside class=" about-img-wrap">
                <figure class="m-0 h-100">
                    <img src="assets/img/index/oficinas.avif" alt="<?= t('index.about.img_alt') ?>"
                        class="w-100 h-100 object-fit-cover d-block">
                </figure>
            </aside>
            <section class="d-flex flex-column justify-content-center align-items-center text-center about-text p-5">
                <h2><?= t('index.about.title') ?></h2>
                <p><?= t('index.about.body') ?></p>
                <a href="sobrenosotros" class="btn about-btn"><?= t('index.about.btn') ?></a>
            </section>
        </article>

        <article class="d-flex justify-content-center align-items-center text-center quote-section py-5">
            <p><?= t('index.quote') ?></p>
        </article>

        <article class="d-flex flex-column flex-md-row info-section">
            <aside class="flex-fill info-img-wrap">
                <figure class="m-0 h-100">
                    <img src="assets/img/index/1.avif" alt="<?= t('index.community.img_alt') ?>"
                        class="w-100 h-100 object-fit-cover d-block">
                </figure>
            </aside>
            <section class="flex-fill d-flex flex-column justify-content-center align-items-center text-center p-5">
                <h2><?= t('index.community.title') ?></h2>
                <p><?= t('index.community.body') ?></p>
            </section>
        </article>

        <article class="d-flex flex-column flex-md-row-reverse info-section">
            <aside class="flex-fill info-img-wrap">
                <figure class="m-0 h-100">
                    <img src="assets/img/index/2.avif" alt="<?= t('index.motivation.img_alt') ?>"
                        class="w-100 h-100 object-fit-cover d-block">
                </figure>
            </aside>
            <section class="flex-fill d-flex flex-column justify-content-center align-items-center text-center p-5">
                <h2><?= t('index.motivation.title') ?></h2>
                <p><?= t('index.motivation.body') ?></p>
            </section>
        </article>

        <article class="d-flex flex-column flex-md-row info-section">
            <aside class="flex-fill info-img-wrap">
                <figure class="m-0 h-100">
                    <img src="assets/img/index/3.avif" alt="<?= t('index.results.img_alt') ?>"
                        class="w-100 h-100 object-fit-cover d-block">
                </figure>
            </aside>
            <section class="flex-fill d-flex flex-column justify-content-center align-items-center text-center p-5">
                <h2><?= t('index.results.title') ?></h2>
                <p><?= t('index.results.body') ?></p>
            </section>
        </article>

    </main>
    <?php include 'footer.php'; ?>
</body>

</html>
