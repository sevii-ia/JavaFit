<?php
require_once 'assets/php/connection.php';
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('ej.piernas.title') ?></title>

    <meta name="description" content="<?= t('ej.piernas.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa, Hector Giner">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('ej.piernas.title') ?>">
    <meta property="og:description" content="<?= t('ej.piernas.meta_desc') ?>">
    <meta property="og:image" content="assets/img/exercise-item/piernas/sentadilla.webp">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/exercise-item.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <a href="ejercicios.php" class="ej-back">&#8592; <?= t('exercises.back') ?></a>
        <h1><?= t('ej.piernas.h1') ?></h1>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/piernas/sentadilla.webp" alt="<?= t('ej.piernas.e1.name') ?>">
                </figure>
                <h2><?= t('ej.piernas.e1.name') ?></h2>
                <p><?= t('ej.piernas.e1.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/piernas/sentadilla-hack.webp" alt="<?= t('ej.piernas.e2.name') ?>">
                </figure>
                <h2><?= t('ej.piernas.e2.name') ?></h2>
                <p><?= t('ej.piernas.e2.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/piernas/prensa-de-piernas.webp" alt="<?= t('ej.piernas.e3.name') ?>">
                </figure>
                <h2><?= t('ej.piernas.e3.name') ?></h2>
                <p><?= t('ej.piernas.e3.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/piernas/extension-de-piernas.webp" alt="<?= t('ej.piernas.e4.name') ?>">
                </figure>
                <h2><?= t('ej.piernas.e4.name') ?></h2>
                <p><?= t('ej.piernas.e4.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/piernas/extension-a-una-pierna.webp" alt="<?= t('ej.piernas.e5.name') ?>">
                </figure>
                <h2><?= t('ej.piernas.e5.name') ?></h2>
                <p><?= t('ej.piernas.e5.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/piernas/curl-de-piernas-sentado.webp" alt="<?= t('ej.piernas.e6.name') ?>">
                </figure>
                <h2><?= t('ej.piernas.e6.name') ?></h2>
                <p><?= t('ej.piernas.e6.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/piernas/curl-de-pierna-tumbado-en-maquina-de-femoral.webp" alt="<?= t('ej.piernas.e7.name') ?>">
                </figure>
                <h2><?= t('ej.piernas.e7.name') ?></h2>
                <p><?= t('ej.piernas.e7.desc') ?></p>
            </section>
        </article>
        <article>
            <section>
                <figure>
                    <img src="assets/img/exercise-item/piernas/zancada.webp" alt="<?= t('ej.piernas.e8.name') ?>">
                </figure>
                <h2><?= t('ej.piernas.e8.name') ?></h2>
                <p><?= t('ej.piernas.e8.desc') ?></p>
            </section>
        </article>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>
