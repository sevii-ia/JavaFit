<?php
require_once 'assets/php/exercise_page_init.php';
requireExerciseAccess('completo');
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('ej.hombros.title') ?></title>

    <meta name="description" content="<?= t('ej.hombros.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa, Hector Giner">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('ej.hombros.title') ?>">
    <meta property="og:description" content="<?= t('ej.hombros.meta_desc') ?>">
    <meta property="og:image" content="assets/img/exercise-item/hombros/press-de-hombro-con-mancuernas.webp">

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/exercise-item.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main class="ej-main">
        <a href="ejercicios.php" class="ej-back text-decoration-none">&#8592; <?= t('exercises.back') ?></a>
        <h1 class="text-center fw-bold"><?= t('ej.hombros.h1') ?></h1>

        <!-- Ejercicio 1 -->
        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/hombros/press-de-hombro-con-mancuernas.webp"
                        alt="<?= t('ej.hombros.e1.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.hombros.e1.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.hombros.e1.desc') ?></p>
            </section>
        </article>

        <!-- Ejercicio 2 -->
        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/hombros/press-de-hombros-en-maquina-smith.webp"
                        alt="<?= t('ej.hombros.e2.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.hombros.e2.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.hombros.e2.desc') ?></p>
            </section>
        </article>

        <!-- Ejercicio 3 -->
        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/hombros/remo-alto-con-barra.webp"
                        alt="<?= t('ej.hombros.e3.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.hombros.e3.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.hombros.e3.desc') ?></p>
            </section>
        </article>

        <!-- Ejercicio 4 -->
        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/hombros/elevacion-frontal-con-mancuernas.webp"
                        alt="<?= t('ej.hombros.e4.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.hombros.e4.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.hombros.e4.desc') ?></p>
            </section>
        </article>

        <!-- Ejercicio 5 -->
        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/hombros/elevacion-lateral-con-mancuernas.webp"
                        alt="<?= t('ej.hombros.e5.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.hombros.e5.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.hombros.e5.desc') ?></p>
            </section>
        </article>

        <!-- Ejercicio 6 -->
        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/hombros/elevacion-lateral-con-cable-a-una-mano.webp"
                        alt="<?= t('ej.hombros.e6.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.hombros.e6.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.hombros.e6.desc') ?></p>
            </section>
        </article>

        <!-- Ejercicio 7 -->
        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/hombros/elevaciones-posteriores-para-hombros-pajaro.webp"
                        alt="<?= t('ej.hombros.e7.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.hombros.e7.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.hombros.e7.desc') ?></p>
            </section>
        </article>

        <!-- Ejercicio 8 -->
        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/hombros/cruces-inversos-en-polea-alta.webp"
                        alt="<?= t('ej.hombros.e8.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.hombros.e8.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.hombros.e8.desc') ?></p>
            </section>
        </article>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>
