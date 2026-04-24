<?php require_once 'assets/php/mirutina_init.php'; ?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('myrutine.title') ?></title>

    <meta name="description" content="<?= t('myrutine.meta_desc') ?>">
    <meta name="robots" content="noindex, follow">
    <meta name="author" content="Vsevolod Zyabkin">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('myrutine.title') ?>">
    <meta property="og:description" content="<?= t('myrutine.meta_desc') ?>">
    <meta property="og:image" content="assets/img/rutina/meta/ganar-musculo.webp">

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/rutina.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main data-gender="<?= $generoSlug ?>">

        <?php if ($hasRoutine): ?>
            <article class="routine-result" data-view="true" data-age="<?= htmlspecialchars($edad) ?>"
                data-gender="<?= $generoSlug ?>" data-days="<?= $numDias ?>"
                data-body-type="<?= htmlspecialchars($bodyTypeSlug) ?>" data-goal="<?= htmlspecialchars($goalSlug) ?>">
                <section class="routine-loading">
                    <p><?= t('routine.loading') ?></p>
                </section>
            </article>
        <?php else: ?>
            <section class="routine-empty-state"
                style="padding:100px 10%;text-align:center;display:flex;flex-direction:column;align-items:center;gap:24px;">
                <p style="color:#94a3b8;font-size:1.2rem;font-family:sans-serif;"><?= t('myrutine.empty') ?></p>
                <a href="rutina.php" class="restart-btn"
                    style="display:inline-block;padding:14px 40px;background:#6366f1;color:#fff;border-radius:6px;font-weight:700;font-family:sans-serif;"><?= t('myrutine.create_btn') ?></a>
            </section>
        <?php endif; ?>

    </main>

    <?php include 'footer.php'; ?>
    <script src="assets/js/rutina.js"></script>
</body>

</html>
