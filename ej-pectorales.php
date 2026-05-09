<?php
require_once 'assets/php/exercise_page_init.php';
requireExerciseAccess('basico');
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

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/exercise-item.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main class="ej-main">
        <a href="ejercicios.php" class="ej-back text-decoration-none">&#8592; <?= t('exercises.back') ?></a>
        <h1 class="text-center fw-bold"><?= t('ej.pectorales.h1') ?></h1>

        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/pectorales/press-de-banca-con-barra.webp"
                        alt="<?= t('ej.pectorales.e1.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.pectorales.e1.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.pectorales.e1.desc') ?></p>
            </section>
        </article>

        <!-- Ejercicio 2 -->
        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/pectorales/press-de-banca-con-mancuernas.webp"
                        alt="<?= t('ej.pectorales.e2.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.pectorales.e2.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.pectorales.e2.desc') ?></p>
            </section>
        </article>

        <!-- Ejercicio 3 -->
        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/pectorales/press-de-banca-inclinado-con-barra.webp"
                        alt="<?= t('ej.pectorales.e3.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.pectorales.e3.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.pectorales.e3.desc') ?></p>
            </section>
        </article>

        <!-- Ejercicio 4 -->
        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/pectorales/press-banca-inclinado-con-mancuernas.webp"
                        alt="<?= t('ej.pectorales.e4.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.pectorales.e4.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.pectorales.e4.desc') ?></p>
            </section>
        </article>

        <!-- Ejercicio 5 -->
        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/pectorales/aperturas-con-mancuernas.webp"
                        alt="<?= t('ej.pectorales.e5.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.pectorales.e5.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.pectorales.e5.desc') ?></p>
            </section>
        </article>

        <!-- Ejercicio 6 -->
        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/pectorales/aperturas-inclinadas-con-mancuernas.webp"
                        alt="<?= t('ej.pectorales.e6.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.pectorales.e6.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.pectorales.e6.desc') ?></p>
            </section>
        </article>

        <!-- Ejercicio 7 -->
        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/pectorales/aperturas-en-maquina-peck-deck-o-contractora.webp"
                        alt="<?= t('ej.pectorales.e7.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.pectorales.e7.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.pectorales.e7.desc') ?></p>
            </section>
        </article>

        <!-- Ejercicio 8 -->
        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/pectorales/cruce-de-poleas.webp"
                        alt="<?= t('ej.pectorales.e8.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.pectorales.e8.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.pectorales.e8.desc') ?></p>
            </section>
        </article>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>
