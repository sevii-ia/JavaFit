<?php require_once 'assets/php/status_init.php'; ?>

<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('admin.status_title') ?></title>

    <meta name="description" content="<?= t('admin.status_meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin">

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/adminstatus.css">
</head>
<body>
    <?php define('JAVAFIT_HEADER_LIGHT', true); ?>
    <?php include 'header.php'; ?>

    <main class="status-page">
        <section class="status-hero status-hero-<?= htmlspecialchars($overallStatus) ?>">
            <div class="status-hero-copy">
                <span class="status-kicker">JavaFit Status</span>
                <h1><?= t('admin.status_h1') ?></h1>
                <p class="status-subtitle"><?= t('admin.status_subtitle') ?></p>
            </div>
            <div class="status-overall-card">
                <span class="status-overall-label"><?= t('admin.status_overall') ?></span>
                <strong class="status-overall-value"><?= statusLabel($overallStatus) ?></strong>
                <p class="status-overall-summary"><?= statusSummaryText($overallStatus) ?></p>
            </div>
        </section>

        <section class="status-summary-grid">
            <article class="status-summary-card">
                <span><?= t('admin.status_last24') ?></span>
                <strong><?= count($recentEntries) ?></strong>
                <p><?= t('admin.status_entries') ?></p>
            </article>
            <article class="status-summary-card">
                <span><?= t('admin.status_incidents') ?></span>
                <strong><?= count($recentSevere) ?></strong>
                <p><?= t('admin.logs_results') ?></p>
            </article>
            <article class="status-summary-card">
                <span><?= t('admin.status_affected') ?></span>
                <strong><?= count($affectedComponents) ?></strong>
                <p><?= t('admin.status_components') ?></p>
            </article>
        </section>

        <section class="status-section">
            <div class="status-section-head">
                <h2><?= t('admin.status_components') ?></h2>
                <span class="status-cache-age">
                    <?php if ($cacheFromAge !== null): ?>
                        <?php $cacheAgeStr = $cacheFromAge < 60 ? "{$cacheFromAge}s" : round($cacheFromAge / 60) . 'min'; ?>
                        <?= t('admin.status_checked') . " {$cacheAgeStr} ago" ?>
                    <?php else: ?>
                        <?= t('admin.status_checked') ?> now
                    <?php endif; ?>
                </span>
            </div>
            <div class="status-components-grid">
                <?php foreach ($componentStates as $component): ?>
                    <article class="status-component-card status-component-<?= htmlspecialchars($component['status']) ?>">
                        <div class="status-component-head">
                            <h3><?= htmlspecialchars($component['label']) ?></h3>
                            <span class="status-badge status-badge-<?= htmlspecialchars($component['status']) ?>"><?= statusLabel($component['status']) ?></span>
                        </div>
                        <?php if ($component['last_message']): ?>
                            <p class="status-component-message"><?= htmlspecialchars($component['last_message']) ?></p>
                            <p class="status-component-meta"><?= htmlspecialchars($component['last_time'] ?? '') ?></p>
                        <?php else: ?>
                            <p class="status-component-message"><?= t('admin.status_summary_ok') ?></p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="status-section">
            <div class="status-section-head">
                <h2><?= t('admin.status_incidents') ?></h2>
                <?php if ($isAdminViewer): ?>
                    <a href="adminlogs.php" class="status-link-inline"><?= t('admin.view_logs') ?></a>
                <?php endif; ?>
            </div>

            <?php if (!$recentIncidents): ?>
                <div class="status-empty">
                    <p><?= t('admin.status_empty') ?></p>
                </div>
            <?php else: ?>
                <div class="status-timeline">
                    <?php foreach ($recentIncidents as $entry): ?>
                        <?php
                        $incidentTime = statusEntryTime($entry);
                        $incidentStatus = statusForEntries([$entry]);
                        ?>
                        <article class="status-incident-card">
                            <div class="status-incident-dot status-incident-dot-<?= htmlspecialchars($incidentStatus) ?>"></div>
                            <div class="status-incident-body">
                                <div class="status-incident-head">
                                    <span class="status-badge status-badge-<?= htmlspecialchars($incidentStatus) ?>"><?= statusLabel($incidentStatus) ?></span>
                                    <time><?= htmlspecialchars(statusFormatTime($incidentTime)) ?></time>
                                </div>
                                <h3><?= htmlspecialchars($entry['message']) ?></h3>
                                <?php if ($entry['context'] !== ''): ?>
                                    <p><?= htmlspecialchars(mb_strimwidth($entry['context'], 0, 180, '...')) ?></p>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <div class="status-footer-actions">
            <?php if ($isAdminViewer): ?>
                <a href="adminpanel.php" class="status-action-link status-action-link-secondary"><?= t('admin.status_back') ?></a>
            <?php else: ?>
                <a href="./" class="status-action-link status-action-link-secondary"><?= t('nav.home') ?></a>
            <?php endif; ?>
        </div>
    </main>
    <?php define('JAVAFIT_FOOTER_LIGHT', true); ?>
    <?php include 'footer.php'; ?>
</body>
</html>
