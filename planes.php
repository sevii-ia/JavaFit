<?php
require_once 'assets/php/connection.php';

$planes = [];
$res = $conn->query("SELECT * FROM planes ORDER BY precio ASC");
if ($res) {
    while ($row = $res->fetch_assoc())
        $planes[] = $row;
}

$currentPlanId  = $_SESSION['id_plan'] ?? null;
$currentPlanNom = $_SESSION['plan_nombre'] ?? null;
$isLoggedIn     = isset($_SESSION['user_id']);

$success = isset($_GET['success']);
$error   = $_GET['error'] ?? null;

$planMeta = [
    1 => [
        'badge'   => t('plans.basic.badge'),
        'featured'=> false,
        'popular' => false,
        'features'=> [t('plans.basic.f1'), t('plans.basic.f2'), t('plans.basic.f3'), t('plans.basic.f4')],
    ],
    2 => [
        'badge'   => t('plans.pro.badge'),
        'featured'=> true,
        'popular' => true,
        'features'=> [t('plans.pro.f1'), t('plans.pro.f2'), t('plans.pro.f3'), t('plans.pro.f4')],
    ],
    3 => [
        'badge'   => t('plans.elite.badge'),
        'featured'=> false,
        'popular' => false,
        'features'=> [t('plans.elite.f1'), t('plans.elite.f2'), t('plans.elite.f3'), t('plans.elite.f4'), t('plans.elite.f5')],
    ],
];
?>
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
    <meta property="og:image" content="assets/img/favicon.ico">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/planes.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="plans-header">
            <h1><?= t('plans.h1') ?></h1>
            <p><?= t('plans.subtitle') ?></p>

            <?php if ($success): ?>
                <div class="plans-notice plans-notice--ok">
                    <?= t('plans.notice_ok', ['name' => htmlspecialchars($currentPlanNom ?? '')]) ?>
                </div>
            <?php elseif ($error): ?>
                <div class="plans-notice plans-notice--err">
                    <?= t('plans.notice_err') ?>
                </div>
            <?php endif; ?>

            <?php if ($currentPlanNom): ?>
                <p class="plans-current-badge">
                    <?= t('plans.active_badge') ?><strong><?= htmlspecialchars($currentPlanNom) ?></strong>
                <form method="POST" action="assets/php/cancelar_plan.php" style="display:inline;"
                    onsubmit="return confirm('<?= t('plans.cancel_confirm') ?>');">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <button type="submit" class="plans-cancel-btn"><?= t('plans.cancel_btn') ?></button>
                </form>
                </p>
            <?php endif; ?>
        </div>

        <div class="plans-grid">
            <?php foreach ($planes as $plan):
                $meta    = $planMeta[(int)$plan['id_plan']] ?? ['badge' => $plan['nombre'], 'featured' => false, 'popular' => false, 'features' => []];
                $isActive= $currentPlanId !== null && (int)$plan['id_plan'] === $currentPlanId;
                $precio  = number_format((float)$plan['precio'], 0, ',', '.');
                ?>
                <article class="plan-card <?= $meta['featured'] ? 'plan-featured' : '' ?> <?= $isActive ? 'plan-active' : '' ?>">
                    <?php if ($meta['popular']): ?>
                        <div class="plan-popular"><?= t('plans.popular') ?></div>
                    <?php endif; ?>

                    <?php if ($isActive): ?>
                        <div class="plan-active-pill"><?= t('plans.current_pill') ?></div>
                    <?php endif; ?>

                    <div class="plan-top">
                        <span class="plan-badge"><?= htmlspecialchars($meta['badge']) ?></span>
                        <div class="plan-price">
                            <span class="plan-amount">€<?= $precio ?></span>
                            <span class="plan-period"><?= t('plans.per_month') ?></span>
                        </div>
                        <p class="plan-duration"><?= t('plans.no_contract') ?></p>
                    </div>

                    <ul class="plan-features">
                        <?php foreach ($meta['features'] as $feat): ?>
                            <li><?= htmlspecialchars($feat) ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <?php if ($isActive): ?>
                        <button class="plan-btn plan-btn--active" disabled><?= t('plans.btn_active') ?></button>
                    <?php elseif ($isLoggedIn): ?>
                        <form method="POST" action="assets/php/suscribirse.php">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                            <input type="hidden" name="id_plan" value="<?= (int)$plan['id_plan'] ?>">
                            <button type="submit" class="plan-btn">
                                <?= $currentPlanNom ? t('plans.btn_switch', ['name' => htmlspecialchars($meta['badge'])]) : t('plans.btn_select') ?>
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="login.php" class="plan-btn plan-btn--login"><?= t('plans.btn_login') ?></a>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="plans-free-note">
            <p><?= t('plans.free_note') ?></p>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>
