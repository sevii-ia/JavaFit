<?php require_once 'assets/php/enviarcorreos_page_init.php'; ?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('ec.title') ?></title>

    <meta name="description" content="<?= t('ec.meta_desc') ?>">
    <meta name="robots" content="noindex, nofollow">
    <meta name="author" content="Vsevolod Zyabkin">

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/enviarcorreos.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="ec-header">
            <h1><?= t('ec.h1') ?></h1>
            <a href="adminpanel.php" class="ec-back-btn"><?= t('ec.back') ?></a>
        </div>

        <?php if ($sendResult): ?>
        <div class="ec-msg ec-msg--<?= $sendResult['type'] ?>">
            <?= htmlspecialchars($sendResult['msg']) ?>
        </div>
        <?php endif; ?>

        <form method="POST" class="ec-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

            <div class="ec-field">
                <label for="audience"><?= t('ec.audience_label') ?></label>
                <div class="ec-audience-wrap">
                    <select id="audience" name="audience" class="ec-select">
                        <?php foreach ($audienceKeys as $key): ?>
                        <option value="<?= $key ?>"
                            data-count="<?= $audienceCounts[$key] ?>"
                            <?= (($_POST['audience'] ?? 'newsletter') === $key) ? 'selected' : '' ?>>
                            <?= t($audienceLabelKeys[$key]) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <span id="ec-count-badge" class="ec-count-badge">
                        <?= t('ec.recipients', ['count' => $audienceCounts[$_POST['audience'] ?? 'newsletter'] ?? 0]) ?>
                    </span>
                </div>

                <div id="ec-user-picker" class="ec-user-picker"
                     data-selected-label="<?= t('ec.picker_selected') ?>"
                     data-empty-label="<?= t('ec.picker_empty') ?>"
                     hidden>
                    <input type="text" id="ec-picker-search" class="ec-picker-search"
                           placeholder="<?= t('ec.picker_search_ph') ?>"
                           autocomplete="off">
                    <div id="ec-picker-list" class="ec-picker-list"></div>
                    <div class="ec-picker-footer">
                        <label class="ec-picker-all-label">
                            <input type="checkbox" id="ec-picker-all">
                            <span><?= t('ec.picker_select_all') ?></span>
                        </label>
                        <span id="ec-picker-count" class="ec-picker-count">
                            0 <?= t('ec.picker_selected') ?>
                        </span>
                    </div>
                </div>
            </div>

            <div class="ec-field">
                <label for="subject"><?= t('ec.subject_label') ?></label>
                <input type="text" id="subject" name="subject"
                       placeholder="<?= t('ec.subject_ph') ?>"
                       value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>"
                       required>
            </div>

            <div class="ec-field">
                <label for="body"><?= t('ec.body_label') ?></label>
                <textarea id="body" name="body" required
                          placeholder="<?= t('ec.body_ph') ?>"><?= htmlspecialchars($_POST['body'] ?? '') ?></textarea>
                <p class="ec-hint"><?= t('ec.hint') ?></p>
            </div>

            <div class="ec-actions">
                <button type="button" id="ec-preview-btn" class="ec-btn ec-btn--secondary">
                    <?= t('ec.preview') ?>
                </button>
                <button type="submit" class="ec-btn ec-btn--primary">
                    <?= t('ec.send') ?>
                </button>
            </div>
        </form>

        <div id="ec-preview-modal" class="ec-modal" hidden>
            <div class="ec-modal-box">
                <div class="ec-modal-header">
                    <span><?= t('ec.preview_title') ?></span>
                    <button type="button" id="ec-preview-close" class="ec-modal-close" aria-label="Cerrar vista previa">&times;</button>
                </div>
                <div class="ec-modal-body">
                    <iframe id="ec-preview-frame" title="<?= t('ec.preview_title') ?>"></iframe>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
    <script>const EC_USERS = <?= json_encode($allUsers, JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
    <script src="assets/js/enviarcorreos.js"></script>
</body>

</html>
