<?php
require_once 'assets/php/exercise_page_init.php';
requireExerciseAccess('completo');
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('ej.triceps.title') ?></title>

    <meta name="description" content="<?= t('ej.triceps.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa, Hector Giner">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('ej.triceps.title') ?>">
    <meta property="og:description" content="<?= t('ej.triceps.meta_desc') ?>">
    <meta property="og:image" content="assets/img/exercise-item/triceps/extension-de-triceps-en-polea.webp">

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/exercise-item.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main class="ej-main">
        <a href="ejercicios.php" class="ej-back text-decoration-none">&#8592; <?= t('exercises.back') ?></a>
        <h1 class="text-center fw-bold"><?= t('ej.triceps.h1') ?></h1>

        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/triceps/extension-de-triceps-en-polea.webp"
                        alt="<?= t('ej.triceps.e1.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.triceps.e1.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.triceps.e1.desc') ?></p>
            </section>
        </article>

        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/triceps/extension-de-triceps-en-polea-con-cuerda.webp"
                        alt="<?= t('ej.triceps.e2.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.triceps.e2.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.triceps.e2.desc') ?></p>
            </section>
        </article>

        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/triceps/extension-de-triceps-con-cable-a-una-mano.webp"
                        alt="<?= t('ej.triceps.e3.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.triceps.e3.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.triceps.e3.desc') ?></p>
            </section>
        </article>

        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/triceps/extension-de-triceps-con-cable-de-agarre-inverso-con-barra.webp"
                        alt="<?= t('ej.triceps.e4.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.triceps.e4.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.triceps.e4.desc') ?></p>
            </section>
        </article>

        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/triceps/extension-de-triceps-tumbado.webp"
                        alt="<?= t('ej.triceps.e5.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.triceps.e5.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.triceps.e5.desc') ?></p>
            </section>
        </article>

        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/triceps/extension-de-triceps-sobre-la-cabeza.webp"
                        alt="<?= t('ej.triceps.e6.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.triceps.e6.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.triceps.e6.desc') ?></p>
            </section>
        </article>

        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/triceps/press-banca-con-agarre-cerrado.webp"
                        alt="<?= t('ej.triceps.e7.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.triceps.e7.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.triceps.e7.desc') ?></p>
            </section>
        </article>

        <article class="d-flex flex-column overflow-hidden ej-card">
            <section class="d-flex flex-column flex-grow-1">
                <figure class="m-0 w-100 overflow-hidden ej-figure">
                    <img src="assets/img/exercise-item/triceps/patadas-traseras.webp"
                        alt="<?= t('ej.triceps.e8.name') ?>" class="w-100 h-100 object-fit-cover d-block ej-img">
                </figure>
                <h2 class="fw-bold lh-sm ej-h2"><?= t('ej.triceps.e8.name') ?></h2>
                <p class="mb-0 flex-grow-1 ej-p"><?= t('ej.triceps.e8.desc') ?></p>
            </section>
        </article>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>
