<?php require_once 'assets/php/ejercicios_init.php'; ?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('exercises.title') ?></title>

    <meta name="description" content="<?= t('exercises.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa, Hector Giner">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('exercises.title') ?>">
    <meta property="og:description" content="<?= t('exercises.meta_desc') ?>">
    <meta property="og:image" content="assets/img/exercise-item/abdomen/abdomen.webp">

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/ejercicios.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main class="pb-5">
        <section class="ej-header text-center px-3 pt-5 pb-4">
            <h1><?= t('exercises.h1') ?></h1>
            <?php if ($nivelAcceso === 'ninguno'): ?>
                <p class="ej-access-note"><?= t_raw('exercises.free_note') ?></p>
            <?php elseif ($nivelAcceso === 'basico'): ?>
                <p class="ej-access-note"><?= t_raw('exercises.basic_note') ?></p>
            <?php endif; ?>
        </section>

        <section class="ej-grid container px-3 px-sm-4">
            <?php foreach ($ejercicios as $ej):
                $acceso = tieneAcceso($ej['nivel'], $nivelAcceso);
                ?>
                <article
                    class="ej-item rounded-3 overflow-hidden border <?= $acceso ? '' : 'ej-item--locked opacity-75' ?>">
                    <?php if ($acceso): ?>
                        <a href="ej-<?= $ej['slug'] ?>.php" class="d-block text-decoration-none">
                            <figure class="m-0 w-100 overflow-hidden position-relative ej-figure">
                                <img src="assets/img/exercise-item/<?= $ej['slug'] ?>/<?= $ej['slug'] ?>.webp"
                                    alt="<?= t('exercises.cat.' . $ej['slug']) ?>"
                                    class="w-100 h-100 object-fit-cover d-block ej-img">
                            </figure>
                            <h3 class="fs-6 fw-bold text-center px-3 py-3 mb-0"><?= t('exercises.cat.' . $ej['slug']) ?></h3>
                        </a>
                    <?php else: ?>
                        <a href="planes.php" class="ej-lock-link d-block text-decoration-none">
                            <figure class="m-0 w-100 overflow-hidden position-relative ej-figure">
                                <img src="assets/img/exercise-item/<?= $ej['slug'] ?>/<?= $ej['slug'] ?>.webp"
                                    alt="<?= t('exercises.cat.' . $ej['slug']) ?>"
                                    class="w-100 h-100 object-fit-cover d-block ej-img-blur">
                                <p
                                    class="ej-lock-overlay position-absolute top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center gap-2 m-0">
                                    <span class="ej-lock-icon" aria-hidden="true"><span></span></span>
                                    <span class="ej-lock-text text-uppercase fw-bold">
                                        <?= $ej['nivel'] === 'basico' ? t('exercises.lock_basic') : t('exercises.lock_pro') ?>
                                    </span>
                                </p>
                            </figure>
                            <h3 class="fs-6 fw-bold text-center px-3 py-3 mb-0"><?= t('exercises.cat.' . $ej['slug']) ?></h3>
                        </a>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </section>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>
