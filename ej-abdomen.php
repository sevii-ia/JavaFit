<?php
require_once 'assets/php/connection.php';
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('ej.abdomen.title') ?></title>

    <meta name="description" content="<?= t('ej.abdomen.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa, Hector Giner">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('ej.abdomen.title') ?>">
    <meta property="og:description" content="<?= t('ej.abdomen.meta_desc') ?>">
    <meta property="og:image" content="assets/img/exercise-item/abdomen/plancha.webp">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/exercise-item.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <a href="ejercicios.php" class="ej-back">&#8592; <?= t('exercises.back') ?></a>
        <h1><?= t('ej.abdomen.h1') ?></h1>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/abdomen/crunch.webp" alt="<?= t('ej.abdomen.e1.name') ?>">
                </figure>
                <h2><?= t('ej.abdomen.e1.name') ?></h2>
                <p><?= t('ej.abdomen.e1.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/abdomen/crunch-oblicuo.webp" alt="<?= t('ej.abdomen.e2.name') ?>">
                </figure>
                <h2><?= t('ej.abdomen.e2.name') ?></h2>
                <p><?= t('ej.abdomen.e2.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/abdomen/abdominales-con-brazos-estirados.webp" alt="<?= t('ej.abdomen.e3.name') ?>">
                </figure>
                <h2><?= t('ej.abdomen.e3.name') ?></h2>
                <p><?= t('ej.abdomen.e3.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/abdomen/abdominales-con-cuerda-en-polea-alta.webp" alt="<?= t('ej.abdomen.e4.name') ?>">
                </figure>
                <h2><?= t('ej.abdomen.e4.name') ?></h2>
                <p><?= t('ej.abdomen.e4.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/abdomen/abdominales-en-maquina.webp" alt="<?= t('ej.abdomen.e5.name') ?>">
                </figure>
                <h2><?= t('ej.abdomen.e5.name') ?></h2>
                <p><?= t('ej.abdomen.e5.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/abdomen/encogimientos-de-rodillas-para-abdominales.webp" alt="<?= t('ej.abdomen.e6.name') ?>">
                </figure>
                <h2><?= t('ej.abdomen.e6.name') ?></h2>
                <p><?= t('ej.abdomen.e6.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/abdomen/elevacion-de-piernas.webp" alt="<?= t('ej.abdomen.e7.name') ?>">
                </figure>
                <h2><?= t('ej.abdomen.e7.name') ?></h2>
                <p><?= t('ej.abdomen.e7.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/abdomen/plancha.webp" alt="<?= t('ej.abdomen.e8.name') ?>">
                </figure>
                <h2><?= t('ej.abdomen.e8.name') ?></h2>
                <p><?= t('ej.abdomen.e8.desc') ?></p>
            </section>
        </article>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>
