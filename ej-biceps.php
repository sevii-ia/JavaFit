<?php
require_once 'assets/php/exercise_page_init.php';
requireExerciseAccess('ninguno');
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('ej.biceps.title') ?></title>

    <meta name="description" content="<?= t('ej.biceps.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa, Hector Giner">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('ej.biceps.title') ?>">
    <meta property="og:description" content="<?= t('ej.biceps.meta_desc') ?>">
    <meta property="og:image" content="assets/img/exercise-item/biceps/curl-con-barra.webp">

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/exercise-item.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main class="ej-main">
        <a href="ejercicios.php" class="ej-back text-decoration-none">&#8592; <?= t('exercises.back') ?></a>
        <h1 class="text-center fw-bold"><?= t('ej.biceps.h1') ?></h1>

        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/biceps/curl-con-barra.webp" alt="<?= t('ej.biceps.e1.name') ?>"
                        class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.biceps.e1.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.biceps.e1.desc') ?></p>
            </section>
        </article>

        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/biceps/curl-con-barra-ez.webp"
                        alt="<?= t('ej.biceps.e2.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.biceps.e2.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.biceps.e2.desc') ?></p>
            </section>
        </article>

        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/biceps/curl-alterno-con-mancuernas.webp"
                        alt="<?= t('ej.biceps.e3.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.biceps.e3.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.biceps.e3.desc') ?></p>
            </section>
        </article>

        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/biceps/curl-alterno-de-martillo-con-mancuernas.webp"
                        alt="<?= t('ej.biceps.e4.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.biceps.e4.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.biceps.e4.desc') ?></p>
            </section>
        </article>

        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/biceps/curl-inclinado-con-mancuernas.webp"
                        alt="<?= t('ej.biceps.e5.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.biceps.e5.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.biceps.e5.desc') ?></p>
            </section>
        </article>

        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/biceps/curl-concentrado-con-mancuerna.webp"
                        alt="<?= t('ej.biceps.e6.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.biceps.e6.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.biceps.e6.desc') ?></p>
            </section>
        </article>

        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/biceps/curl-con-cuerda-en-polea.webp"
                        alt="<?= t('ej.biceps.e7.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.biceps.e7.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.biceps.e7.desc') ?></p>
            </section>
        </article>

        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/biceps/curl-de-predicador-con-barra-ez.webp"
                        alt="<?= t('ej.biceps.e8.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.biceps.e8.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.biceps.e8.desc') ?></p>
            </section>
        </article>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>
