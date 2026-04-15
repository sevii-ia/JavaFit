<?php
require_once 'assets/php/connection.php';
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('ej.espalda.title') ?></title>

    <meta name="description" content="<?= t('ej.espalda.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa, Hector Giner">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('ej.espalda.title') ?>">
    <meta property="og:description" content="<?= t('ej.espalda.meta_desc') ?>">
    <meta property="og:image" content="assets/img/exercise-item/espalda/jalon-con-agarre-ancho.webp">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/exercise-item.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <a href="ejercicios.php" class="ej-back">&#8592; <?= t('exercises.back') ?></a>
        <h1><?= t('ej.espalda.h1') ?></h1>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/espalda/jalon-con-agarre-ancho.webp" alt="<?= t('ej.espalda.e1.name') ?>">
                </figure>
                <h2><?= t('ej.espalda.e1.name') ?></h2>
                <p><?= t('ej.espalda.e1.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/espalda/jalon-al-pecho-con-agarre-cerrado.webp" alt="<?= t('ej.espalda.e2.name') ?>">
                </figure>
                <h2><?= t('ej.espalda.e2.name') ?></h2>
                <p><?= t('ej.espalda.e2.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/espalda/jalon-al-pecho-con-agarre-invertido.webp" alt="<?= t('ej.espalda.e3.name') ?>">
                </figure>
                <h2><?= t('ej.espalda.e3.name') ?></h2>
                <p><?= t('ej.espalda.e3.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/espalda/jalon-en-polea-con-cuerda.webp" alt="<?= t('ej.espalda.e4.name') ?>">
                </figure>
                <h2><?= t('ej.espalda.e4.name') ?></h2>
                <p><?= t('ej.espalda.e4.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/espalda/jalon-tras-nuca.webp" alt="<?= t('ej.espalda.e5.name') ?>">
                </figure>
                <h2><?= t('ej.espalda.e5.name') ?></h2>
                <p><?= t('ej.espalda.e5.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/espalda/remo-con-barra.webp" alt="<?= t('ej.espalda.e6.name') ?>">
                </figure>
                <h2><?= t('ej.espalda.e6.name') ?></h2>
                <p><?= t('ej.espalda.e6.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/espalda/remo-con-mancuerna-a-una-mano.webp" alt="<?= t('ej.espalda.e7.name') ?>">
                </figure>
                <h2><?= t('ej.espalda.e7.name') ?></h2>
                <p><?= t('ej.espalda.e7.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/espalda/remo-en-maquina.webp" alt="<?= t('ej.espalda.e8.name') ?>">
                </figure>
                <h2><?= t('ej.espalda.e8.name') ?></h2>
                <p><?= t('ej.espalda.e8.desc') ?></p>
            </section>
        </article>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>
