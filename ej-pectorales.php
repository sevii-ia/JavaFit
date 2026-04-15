<?php
require_once 'assets/php/connection.php';
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('ej.pectorales.title') ?></title>

    <meta name="description" content="<?= t('ej.pectorales.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa, Hector Giner">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('ej.pectorales.title') ?>">
    <meta property="og:description" content="<?= t('ej.pectorales.meta_desc') ?>">
    <meta property="og:image" content="assets/img/exercise-item/pectorales/press-de-banca-con-barra.webp">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/exercise-item.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <a href="ejercicios.php" class="ej-back">&#8592; <?= t('exercises.back') ?></a>
        <h1><?= t('ej.pectorales.h1') ?></h1>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/pectorales/press-de-banca-con-barra.webp" alt="<?= t('ej.pectorales.e1.name') ?>">
                </figure>
                <h2><?= t('ej.pectorales.e1.name') ?></h2>
                <p><?= t('ej.pectorales.e1.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/pectorales/press-de-banca-con-mancuernas.webp" alt="<?= t('ej.pectorales.e2.name') ?>">
                </figure>
                <h2><?= t('ej.pectorales.e2.name') ?></h2>
                <p><?= t('ej.pectorales.e2.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/pectorales/press-de-banca-inclinado-con-barra.webp" alt="<?= t('ej.pectorales.e3.name') ?>">
                </figure>
                <h2><?= t('ej.pectorales.e3.name') ?></h2>
                <p><?= t('ej.pectorales.e3.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/pectorales/press-banca-inclinado-con-mancuernas.webp" alt="<?= t('ej.pectorales.e4.name') ?>">
                </figure>
                <h2><?= t('ej.pectorales.e4.name') ?></h2>
                <p><?= t('ej.pectorales.e4.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/pectorales/aperturas-con-mancuernas.webp" alt="<?= t('ej.pectorales.e5.name') ?>">
                </figure>
                <h2><?= t('ej.pectorales.e5.name') ?></h2>
                <p><?= t('ej.pectorales.e5.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/pectorales/aperturas-inclinadas-con-mancuernas.webp" alt="<?= t('ej.pectorales.e6.name') ?>">
                </figure>
                <h2><?= t('ej.pectorales.e6.name') ?></h2>
                <p><?= t('ej.pectorales.e6.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/pectorales/aperturas-en-maquina-peck-deck-o-contractora.webp" alt="<?= t('ej.pectorales.e7.name') ?>">
                </figure>
                <h2><?= t('ej.pectorales.e7.name') ?></h2>
                <p><?= t('ej.pectorales.e7.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/pectorales/cruce-de-poleas.webp" alt="<?= t('ej.pectorales.e8.name') ?>">
                </figure>
                <h2><?= t('ej.pectorales.e8.name') ?></h2>
                <p><?= t('ej.pectorales.e8.desc') ?></p>
            </section>
        </article>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>
