<?php require_once 'assets/php/planes_init.php'; ?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('plans.title') ?></title>

    <meta name="description" content="<?= t('plans.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa, Hector Giner">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('plans.title') ?>">
    <meta property="og:description" content="<?= t('plans.meta_desc') ?>">
    <meta property="og:image" content="assets/img/favicon/web-app-manifest-512x512.png">

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/planes.css">
</head>

<body>
    <?php include 'header.php'; ?>
    <?php
    $plansPaymentUnavailableText = t('html.lang') === 'en'
        ? 'This plan is temporarily unavailable on the live domain. Check Stripe configuration or try again later.'
        : 'Este plan no esta disponible temporalmente en el dominio. Revisa la configuracion de Stripe o vuelve a intentarlo mas tarde.';
    $plansUnavailableButtonText = t('html.lang') === 'en' ? 'Unavailable' : 'No disponible';
    ?>

    <main>
        <section class="plans-header">
            <h1><?= t('plans.h1') ?></h1>
            <p><?= t('plans.subtitle') ?></p>

            <?php if ($success): ?>
                <p class="plans-notice plans-notice--ok">
                    <?= t('plans.notice_ok', ['name' => htmlspecialchars($currentPlanNom ?? '')]) ?>
                </p>
            <?php elseif ($error): ?>
                <p class="plans-notice plans-notice--err">
                    <?= in_array($error, ['plan_invalido', 'stripe', 'cancelado', 'stripe_cancel', 'cancel_local'], true)
                        ? $plansPaymentUnavailableText
                        : t('plans.notice_err') ?>
                </p>
            <?php endif; ?>

            <?php if ($currentPlanNom): ?>
                <section class="plans-current-badge">
                    <p><?= t('plans.active_badge') ?><strong><?= htmlspecialchars($currentPlanNom) ?></strong></p>
                    <form method="POST" action="assets/php/cancelar_plan.php"
                        onsubmit="return confirm('<?= t('plans.cancel_confirm') ?>');">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                        <button type="submit" class="plans-cancel-btn"><?= t('plans.cancel_btn') ?></button>
                    </form>
                </section>
            <?php endif; ?>
        </section>

        <section class="plans-grid">
            <?php foreach ($planes as $plan):
                $meta = $planMeta[(int) $plan['id_plan']] ?? ['badge' => $plan['nombre'], 'featured' => false, 'popular' => false, 'features' => []];
                $isActive = $currentPlanId !== null && (int) $plan['id_plan'] === $currentPlanId;
                $precio = number_format((float) $plan['precio'], 0, ',', '.');
                $checkoutAvailable = !empty($plan['checkout_available']);
                ?>
                <article
                    class="plan-card <?= $meta['featured'] ? 'plan-featured' : '' ?> <?= $isActive ? 'plan-active' : '' ?>">
                    <?php if ($meta['popular']): ?>
                        <p class="plan-popular"><?= t('plans.popular') ?></p>
                    <?php endif; ?>

                    <?php if ($isActive): ?>
                        <p class="plan-active-pill"><?= t('plans.current_pill') ?></p>
                    <?php endif; ?>

                    <section class="plan-top">
                        <span class="plan-badge"><?= htmlspecialchars($meta['badge']) ?></span>
                        <p class="plan-price">
                            <span class="plan-amount">&euro;<?= $precio ?></span>
                            <span class="plan-period"><?= t('plans.per_month') ?></span>
                        </p>
                        <p class="plan-duration"><?= t('plans.no_contract') ?></p>
                    </section>

                    <ul class="plan-features">
                        <?php foreach ($meta['features'] as $feat): ?>
                            <li><?= htmlspecialchars($feat) ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <?php if ($isActive): ?>
                        <button class="plan-btn plan-btn--active" disabled><?= t('plans.btn_active') ?></button>
                    <?php elseif (!$checkoutAvailable): ?>
                        <button class="plan-btn plan-btn--active" disabled><?= $plansUnavailableButtonText ?></button>
                    <?php elseif ($isLoggedIn): ?>
                        <form method="POST" action="assets/php/suscribirse.php">
                            <input type="hidden" name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                            <input type="hidden" name="id_plan" value="<?= (int) $plan['id_plan'] ?>">
                            <button type="submit" class="plan-btn">
                                <?= $currentPlanNom ? t('plans.btn_switch', ['name' => htmlspecialchars($meta['badge'])]) : t('plans.btn_select') ?>
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="login.php" class="plan-btn plan-btn--login"><?= t('plans.btn_login') ?></a>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </section>

        <section class="plans-free-note">
            <p><?= t('plans.free_note') ?></p>
        </section>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>
