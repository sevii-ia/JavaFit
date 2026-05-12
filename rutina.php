<?php require_once 'assets/php/rutina_init.php'; ?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">
<?php $routineImageSuffix = $generoSlug === 'female' ? 'femenino' : 'masculino'; ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('routine.title') ?></title>

    <meta name="description" content="<?= t('routine.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa, Hector Giner">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('routine.title') ?>">
    <meta property="og:description" content="<?= t('routine.meta_desc') ?>">
    <meta property="og:image" content="assets/img/rutina/meta/ganar-musculo-<?= $routineImageSuffix ?>.webp">

    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/rutina.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main data-gender="<?= $generoSlug ?>">

        <section class="routine-progress-bar">
            <ol class="routine-progress-steps">
                <?php if (!$autoAge): ?>
                    <li class="step active" data-step="1"><span>1</span>
                        <p><?= t('routine.step_gender') ?></p>
                    </li>
                    <li class="step" data-step="2"><span>2</span>
                        <p><?= t('routine.step_age') ?></p>
                    </li>
                    <li class="step" data-step="3"><span>3</span>
                        <p><?= t('routine.step_days') ?></p>
                    </li>
                    <li class="step" data-step="4"><span>4</span>
                        <p><?= t('routine.step_body') ?></p>
                    </li>
                    <li class="step" data-step="5"><span>5</span>
                        <p><?= t('routine.step_goal') ?></p>
                    </li>
                <?php else: ?>
                    <li class="step active" data-step="1"><span>1</span>
                        <p><?= t('routine.step_days') ?></p>
                    </li>
                    <li class="step" data-step="2"><span>2</span>
                        <p><?= t('routine.step_body') ?></p>
                    </li>
                    <li class="step" data-step="3"><span>3</span>
                        <p><?= t('routine.step_goal') ?></p>
                    </li>
                <?php endif; ?>
            </ol>
            <section class="routine-progress-track">
                <span class="routine-progress-fill"></span>
            </section>
        </section>
        <article class="routine-gender-section" <?= $autoAge || isset($_SESSION['user_id']) ? 'hidden' : '' ?>>
            <h1><?= t('routine.gender_h1') ?></h1>
            <section class="routine-grid routine-grid-2">
                <article class="routine-item routine-gender-male">
                    <a href="#" class="d-block text-decoration-none">
                        <figure class="m-0 overflow-hidden" style="height:480px">
                            <img src="assets/img/rutina/genero/masculino.webp" alt="<?= t('routine.gender_male') ?>"
                                class="w-100 h-100">
                        </figure>
                        <h3 class="text-center fw-bold px-3 py-3"><?= t('routine.gender_male') ?></h3>
                    </a>
                </article>
                <article class="routine-item routine-gender-female">
                    <a href="#" class="d-block text-decoration-none">
                        <figure class="m-0 overflow-hidden" style="height:480px">
                            <img src="assets/img/rutina/genero/femenino.webp" alt="<?= t('routine.gender_female') ?>"
                                class="w-100 h-100">
                        </figure>
                        <h3 class="text-center fw-bold px-3 py-3"><?= t('routine.gender_female') ?></h3>
                    </a>
                </article>
            </section>
        </article>

        <article class="routine-age-section" <?= $autoAge ? 'hidden' : '' ?>>
            <h1><?= t('routine.age_h1') ?></h1>
            <section class="routine-grid">
                <article class="routine-item routine-age-18-29">
                    <a href="#" class="d-block text-decoration-none">
                        <figure class="m-0 overflow-hidden" style="height:480px">
                            <img src="assets/img/rutina/edad/18-29.webp" alt="18-29" class="w-100 h-100">
                        </figure>
                        <h3 class="text-center fw-bold px-3 py-3">18 - 29</h3>
                    </a>
                </article>
                <article class="routine-item routine-age-30-39">
                    <a href="#" class="d-block text-decoration-none">
                        <figure class="m-0 overflow-hidden" style="height:480px">
                            <img src="assets/img/rutina/edad/30-39.webp" alt="30-39" class="w-100 h-100">
                        </figure>
                        <h3 class="text-center fw-bold px-3 py-3">30 - 39</h3>
                    </a>
                </article>
                <article class="routine-item routine-age-40-49">
                    <a href="#" class="d-block text-decoration-none">
                        <figure class="m-0 overflow-hidden" style="height:480px">
                            <img src="assets/img/rutina/edad/40-49.webp" alt="40-49" class="w-100 h-100">
                        </figure>
                        <h3 class="text-center fw-bold px-3 py-3">40 - 49</h3>
                    </a>
                </article>
                <article class="routine-item routine-age-50-plus">
                    <a href="#" class="d-block text-decoration-none">
                        <figure class="m-0 overflow-hidden" style="height:480px">
                            <img src="assets/img/rutina/edad/50-plus.webp" alt="50+" class="w-100 h-100">
                        </figure>
                        <h3 class="text-center fw-bold px-3 py-3">50+</h3>
                    </a>
                </article>
            </section>
        </article>

        <article class="routine-days-section">
            <h1><?= t('routine.days_h1') ?></h1>
            <section class="routine-grid">
                <article class="routine-item routine-days-3">
                    <a href="#" class="d-block text-decoration-none">
                        <section class="days-card">
                            <span class="days-num">3</span>
                            <p class="days-label"><?= t('routine.days_per_week') ?></p>
                            <p class="days-schedule"><?= t('routine.days3_schedule') ?></p>
                        </section>
                        <h3 class="text-center fw-bold px-3 py-3"><?= t('routine.level_beginner') ?></h3>
                    </a>
                </article>
                <article class="routine-item routine-days-4">
                    <a href="#" class="d-block text-decoration-none">
                        <section class="days-card">
                            <span class="days-num">4</span>
                            <p class="days-label"><?= t('routine.days_per_week') ?></p>
                            <p class="days-schedule"><?= t('routine.days4_schedule') ?></p>
                        </section>
                        <h3 class="text-center fw-bold px-3 py-3"><?= t('routine.level_inter') ?></h3>
                    </a>
                </article>
                <article class="routine-item routine-days-5">
                    <a href="#" class="d-block text-decoration-none">
                        <section class="days-card">
                            <span class="days-num">5</span>
                            <p class="days-label"><?= t('routine.days_per_week') ?></p>
                            <p class="days-schedule"><?= t('routine.days5_schedule') ?></p>
                        </section>
                        <h3 class="text-center fw-bold px-3 py-3"><?= t('routine.level_advanced') ?></h3>
                    </a>
                </article>
                <article class="routine-item routine-days-6">
                    <a href="#" class="d-block text-decoration-none">
                        <section class="days-card">
                            <span class="days-num">6</span>
                            <p class="days-label"><?= t('routine.days_per_week') ?></p>
                            <p class="days-schedule"><?= t('routine.days6_schedule') ?></p>
                        </section>
                        <h3 class="text-center fw-bold px-3 py-3"><?= t('routine.level_elite') ?></h3>
                    </a>
                </article>
            </section>
        </article>

        <article class="routine-body-type-section">
            <h1><?= t('routine.body_h1') ?></h1>
            <section class="routine-grid">
                <article class="routine-item routine-body-slim">
                    <a href="#" class="d-block text-decoration-none">
                        <figure class="m-0 overflow-hidden" style="height:480px">
                            <img src="assets/img/rutina/cuerpo/delgado-<?= $routineImageSuffix ?>.webp" alt="<?= t('routine.body_slim') ?>"
                                class="w-100 h-100">
                        </figure>
                        <h3 class="text-center fw-bold px-3 py-3"><?= t('routine.body_slim') ?></h3>
                    </a>
                </article>
                <article class="routine-item routine-body-average">
                    <a href="#" class="d-block text-decoration-none">
                        <figure class="m-0 overflow-hidden" style="height:480px">
                            <img src="assets/img/rutina/cuerpo/promedio-<?= $routineImageSuffix ?>.webp" alt="<?= t('routine.body_average') ?>"
                                class="w-100 h-100">
                        </figure>
                        <h3 class="text-center fw-bold px-3 py-3"><?= t('routine.body_average') ?></h3>
                    </a>
                </article>
                <article class="routine-item routine-body-large">
                    <a href="#" class="d-block text-decoration-none">
                        <figure class="m-0 overflow-hidden" style="height:480px">
                            <img src="assets/img/rutina/cuerpo/grande-<?= $routineImageSuffix ?>.webp" alt="<?= t('routine.body_large') ?>"
                                class="w-100 h-100">
                        </figure>
                        <h3 class="text-center fw-bold px-3 py-3"><?= t('routine.body_large') ?></h3>
                    </a>
                </article>
                <article class="routine-item routine-body-heavy">
                    <a href="#" class="d-block text-decoration-none">
                        <figure class="m-0 overflow-hidden" style="height:480px">
                            <img src="assets/img/rutina/cuerpo/pesado-<?= $routineImageSuffix ?>.webp" alt="<?= t('routine.body_heavy') ?>"
                                class="w-100 h-100">
                        </figure>
                        <h3 class="text-center fw-bold px-3 py-3"><?= t('routine.body_heavy') ?></h3>
                    </a>
                </article>
            </section>
        </article>
        <article class="routine-goal-section">
            <h1><?= t('routine.goal_h1') ?></h1>
            <section class="routine-grid routine-grid-3">
                <article class="routine-item routine-goal-weight-loss">
                    <a href="#" class="d-block text-decoration-none">
                        <figure class="m-0 overflow-hidden" style="height:480px">
                            <img src="assets/img/rutina/meta/perder-peso-<?= $routineImageSuffix ?>.webp" alt="<?= t('routine.goal_weight') ?>"
                                class="w-100 h-100">
                        </figure>
                        <h3 class="text-center fw-bold px-3 py-3"><?= t('routine.goal_weight') ?></h3>
                    </a>
                </article>
                <article class="routine-item routine-goal-muscle-gain">
                    <a href="#" class="d-block text-decoration-none">
                        <figure class="m-0 overflow-hidden" style="height:480px">
                            <img src="assets/img/rutina/meta/ganar-musculo-<?= $routineImageSuffix ?>.webp" alt="<?= t('routine.goal_muscle') ?>"
                                class="w-100 h-100">
                        </figure>
                        <h3 class="text-center fw-bold px-3 py-3"><?= t('routine.goal_muscle') ?></h3>
                    </a>
                </article>
                <article class="routine-item routine-goal-body-definition">
                    <a href="#" class="d-block text-decoration-none">
                        <figure class="m-0 overflow-hidden" style="height:480px">
                            <img src="assets/img/rutina/meta/definir-cuerpo-<?= $routineImageSuffix ?>.webp" alt="<?= t('routine.goal_define') ?>"
                                class="w-100 h-100">
                        </figure>
                        <h3 class="text-center fw-bold px-3 py-3"><?= t('routine.goal_define') ?></h3>
                    </a>
                </article>
            </section>
        </article>
        <article class="routine-result"
            data-user-id="<?= isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : '' ?>"
            data-auto-age="<?= htmlspecialchars($autoAge) ?>">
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
        </article>
        <section class="routine-paywall" id="routine-paywall" hidden>
            <article class="routine-lock-card">
                <span class="routine-lock-emoji">🔒</span>
                <h3 class="routine-lock-title"></h3>
                <p class="routine-lock-body"></p>
                <nav class="routine-lock-btns">
                    <a href="registrar.php?return=rutina" class="lock-btn lock-btn--primary routine-lock-register"><?= t('register.btn') ?></a>
                    <a href="login.php?return=rutina" class="lock-btn lock-btn--secondary routine-lock-login"><?= t('login.btn') ?></a>
                </nav>
            </article>
        </section>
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
        <template id="routine-upgrade-banner-template">
            <section class="routine-upgrade-banner">
                <p class="routine-upgrade-lead"></p>
                <p class="routine-upgrade-body"></p>
                <a href="planes.php" class="restart-btn routine-upgrade-link"></a>
            </section>
        </template>

    </main>

    <?php include 'footer.php'; ?>
    <script src="assets/js/rutina.js"></script>
</body>

</html>
