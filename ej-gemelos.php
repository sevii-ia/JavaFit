<?php
require_once 'assets/php/connection.php';
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('ej.gemelos.title') ?></title>

    <meta name="description" content="<?= t('ej.gemelos.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa, Hector Giner">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('ej.gemelos.title') ?>">
    <meta property="og:description" content="<?= t('ej.gemelos.meta_desc') ?>">
    <meta property="og:image" content="assets/img/exercise-item/gemelos/elevacion-de-gemelos-de-pie.webp">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/exercise-item.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <a href="ejercicios.php" class="ej-back">&#8592; <?= t('exercises.back') ?></a>
        <h1><?= t('ej.gemelos.h1') ?></h1>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/gemelos/elevacion-de-gemelos-de-pie.webp" alt="<?= t('ej.gemelos.e1.name') ?>">
                </figure>
                <h2><?= t('ej.gemelos.e1.name') ?></h2>
                <p><?= t('ej.gemelos.e1.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/gemelos/elevacion-de-gemelos-sentado.webp" alt="<?= t('ej.gemelos.e2.name') ?>">
                </figure>
                <h2><?= t('ej.gemelos.e2.name') ?></h2>
                <p><?= t('ej.gemelos.e2.desc') ?></p>
            </section>
        </article>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>
