<?php require_once 'assets/php/adminlogs_init.php'; ?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('admin.logs_title') ?></title>

    <meta name="description" content="<?= t('admin.logs_meta_desc') ?>">
    <meta name="robots" content="noindex, nofollow">
    <meta name="author" content="Vsevolod Zyabkin">

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/adminpanel.css">
    <link rel="stylesheet" href="assets/css/adminlogs.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <section class="admin-log-hero">
            <section class="admin-log-hero-copy">
                <span class="admin-log-kicker">JavaFit Monitor</span>
                <h1><?= t('admin.logs_h1') ?></h1>
                <p class="admin-log-subtitle"><?= t('admin.logs_subtitle') ?></p>
                <section class="admin-log-hero-stats">
                    <article class="admin-log-stat-card">
                        <span class="admin-log-stat-label"><?= t('admin.logs_results') ?></span>
                        <strong class="admin-log-stat-value"><?= count($entries) ?></strong>
                    </article>
                    <article class="admin-log-stat-card">
                        <span class="admin-log-stat-label"><?= t('admin.logs_file') ?></span>
                        <code class="admin-log-stat-code"><?= htmlspecialchars(basename($logFile)) ?></code>
                    </article>
                </section>
            </section>
        </section>

        <section class="admin-log-toolbar admin-log-toolbar-surface">
            <form method="GET" class="admin-log-form js-admin-log-form" role="search">
                <p class="admin-search-wrap">
                    <svg class="admin-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <circle cx="11" cy="11" r="8" />
                        <path d="M21 21l-4.35-4.35" />
                    </svg>
                    <input type="search" name="q" value="<?= htmlspecialchars($search) ?>"
                        placeholder="<?= t('admin.logs_search_ph') ?>" class="admin-search-input" autocomplete="off">
                </p>

                <select name="level" class="admin-filter-select">
                    <option value=""><?= t('admin.logs_all_levels') ?></option>
                    <?php foreach (['AUTH', 'CHATBOT', 'DB', 'ERROR', 'EXCEPTION', 'FATAL', 'MAIL', 'PHP', 'RUTINA'] as $level): ?>
                        <option value="<?= $level ?>" <?= $levelFilter === $level ? 'selected' : '' ?>><?= $level ?></option>
                    <?php endforeach; ?>
                </select>

                <select name="limit" class="admin-filter-select">
                    <?php foreach ([100, 200, 300, 500] as $option): ?>
                        <option value="<?= $option ?>" <?= $limit === $option ? 'selected' : '' ?>><?= t('admin.logs_last') ?>
                            <?= $option ?></option>
                    <?php endforeach; ?>
                </select>

            </form>

            <section class="admin-log-actions">
                <a href="adminlogs.php" class="admin-log-reset"><?= t('admin.clear_filters') ?></a>

                <form method="POST" class="admin-log-clear-form"
                    onsubmit="return confirm('<?= t('admin.logs_clear_confirm') ?>');">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <input type="hidden" name="clear_logs" value="1">
                    <button type="submit" class="admin-log-clear-btn"><?= t('admin.logs_clear_btn') ?></button>
                </form>
            </section>

            <section class="admin-log-meta">
                <p><strong><?= t('admin.logs_file') ?></strong> <code><?= htmlspecialchars($logFile) ?></code></p>
                <p><strong><?= t('admin.logs_results') ?></strong> <?= count($entries) ?></p>
            </section>
        </section>

        <?php if ($status === 'cleared'): ?>
            <section class="admin-log-notice admin-log-notice-success">
                <?= t('admin.logs_clear_success') ?>
            </section>
        <?php elseif ($status === 'error'): ?>
            <section class="admin-log-notice admin-log-notice-error">
                <?= t('admin.logs_clear_error') ?>
            </section>
        <?php endif; ?>

        <section class="admin-log-list">
            <?php if (!is_file($logFile)): ?>
                <section class="admin-log-empty">
                    <h2><?= t('admin.logs_empty_title') ?></h2>
                    <p><?= t('admin.logs_empty_missing') ?></p>
                </section>
            <?php elseif (!$entries): ?>
                <section class="admin-log-empty">
                    <h2><?= t('admin.logs_empty_title') ?></h2>
                    <p><?= t('admin.logs_empty_filtered') ?></p>
                </section>
            <?php else: ?>
                <?php foreach ($entries as $entry): ?>
                    <?php $formattedTime = formatLogTimestamp($entry['timestamp']); ?>
                    <article class="admin-log-card admin-log-card-<?= strtolower($entry['level']) ?>">
                        <section class="admin-log-head">
                            <section class="admin-log-head-primary">
                                <span
                                    class="admin-log-pill admin-log-pill-<?= strtolower($entry['level']) ?>"><?= htmlspecialchars($entry['level']) ?></span>
                                <span class="admin-log-time" title="<?= htmlspecialchars($formattedTime['raw']) ?>">
                                    <?= htmlspecialchars($formattedTime['compact'] ?: t('admin.logs_no_time')) ?>
                                </span>
                            </section>
                            <?php if ($entry['context_pairs']): ?>
                                <section class="admin-log-chip-row">
                                    <?php foreach (array_slice($entry['context_pairs'], 0, 4) as $pair): ?>
                                        <span class="admin-log-chip">
                                            <strong><?= htmlspecialchars($pair['key']) ?></strong>
                                            <span><?= htmlspecialchars(mb_strimwidth($pair['value'], 0, 44, '...')) ?></span>
                                        </span>
                                    <?php endforeach; ?>
                                </section>
                            <?php endif; ?>
                        </section>
                        <h2 class="admin-log-message"><?= htmlspecialchars($entry['message']) ?></h2>
                        <?php if ($entry['context'] !== ''): ?>
                            <details class="admin-log-details">
                                <summary class="admin-log-details-summary"><?= t('admin.logs_view_context') ?></summary>
                                <pre class="admin-log-context"><?= htmlspecialchars($entry['context']) ?></pre>
                            </details>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <section class="admin-log-footer-actions">
            <a href="adminpanel.php"
                class="admin-action-link admin-action-link-secondary"><?= t('admin.logs_back') ?></a>
        </section>
    </main>

    <?php include 'footer.php'; ?>
    <script>
        (function () {
            const form = document.querySelector('.js-admin-log-form');
            if (!form) return;

            const autoSubmitFields = form.querySelectorAll('select[name="level"], select[name="limit"]');

            function applyFilters() {
                const formData = new FormData(form);
                const params = new URLSearchParams();

                for (const [key, value] of formData.entries()) {
                    const trimmed = String(value).trim();
                    if (trimmed !== '') {
                        params.set(key, trimmed);
                    }
                }

                const query = params.toString();
                window.location.href = query ? ('adminlogs.php?' + query) : 'adminlogs.php';
            }

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                applyFilters();
            });

            autoSubmitFields.forEach(function (field) {
                field.addEventListener('change', applyFilters);
            });
        })();
    </script>
</body>

</html>
