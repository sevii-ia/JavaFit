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
                <section class="routine-result-shell" hidden>
                    <section class="routine-result-header">
                        <div class="routine-result-icon"></div>
                        <h1 class="routine-result-kicker"></h1>
                        <h2 class="routine-result-title"></h2>
                        <p class="routine-description"></p>
                    </section>
                    <section class="routine-result-cards"></section>
                    <section class="routine-result-notes"></section>
                    <section class="routine-weekly-plan">
                        <h2 class="routine-weekly-plan-title"></h2>
                        <section class="routine-days-grid"></section>
                    </section>
                    <section class="routine-result-actions"></section>
                </section>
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
        <template id="routine-info-card-template">
            <article class="info-card">
                <div class="info-card-icon"></div>
                <h4></h4>
                <p></p>
            </article>
        </template>
        <template id="routine-note-template">
            <article class="result-note">
                <strong></strong>
                <span></span>
            </article>
        </template>
        <template id="routine-day-template">
            <article class="routine-day">
                <section class="routine-day-header">
                    <h3></h3>
                    <span class="routine-day-focus"></span>
                </section>
                <ul></ul>
            </article>
        </template>
        <template id="routine-day-item-template">
            <li></li>
        </template>
        <template id="routine-action-link-template">
            <a class="restart-btn"></a>
        </template>
        <template id="routine-action-button-template">
            <button type="button" class="restart-btn"></button>
        </template>

    </main>

    <?php include 'footer.php'; ?>
    <script src="assets/js/rutina.js"></script>
</body>

</html>