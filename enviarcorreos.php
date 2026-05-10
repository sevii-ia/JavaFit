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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/enviarcorreos.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <!-- HEADER -->
        <section class="ec-header d-flex align-items-center justify-content-between flex-nowrap gap-3 mb-4">
            <h1><?= t('ec.h1') ?></h1>
            <a href="adminpanel.php" class="ec-back-btn"><?= t('ec.back') ?></a>
        </section>

        <!-- MESSAGES -->
        <?php if ($sendResult): ?>
        <p class="ec-msg ec-msg--<?= $sendResult['type'] ?>">
            <?= htmlspecialchars($sendResult['msg']) ?>
        </p>
        <?php endif; ?>
        <p class="ec-msg" id="ec-message-box" hidden></p>

        <!-- FORM -->
        <form method="POST" class="ec-form d-flex flex-column gap-4">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

            <!-- Audience -->
            <section class="ec-field ec-field-audience d-flex align-items-center gap-2">
                <label for="audience" class="flex-shrink-0"><?= t('ec.audience_label') ?></label>
                <section class="ec-audience-wrap d-flex align-items-center flex-nowrap gap-3 flex-grow-1">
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
                </section>

                <aside id="ec-user-picker" class="ec-user-picker"
                     data-selected-label="<?= t('ec.picker_selected') ?>"
                     data-empty-label="<?= t('ec.picker_empty') ?>"
                     hidden>
                    <input type="text" id="ec-picker-search" class="ec-picker-search"
                           placeholder="<?= t('ec.picker_search_ph') ?>"
                           autocomplete="off">
                    <section id="ec-picker-list" class="ec-picker-list"></section>
                    <section class="ec-picker-footer d-flex align-items-center justify-content-between">
                        <label class="ec-picker-all-label d-flex align-items-center gap-2">
                            <input type="checkbox" id="ec-picker-all">
                            <span><?= t('ec.picker_select_all') ?></span>
                        </label>
                        <span id="ec-picker-count" class="ec-picker-count">
                            0 <?= t('ec.picker_selected') ?>
                        </span>
                    </section>
                </aside>
            </section>
            <section id="ec-selected-inputs" hidden></section>

            <!-- Subject -->
            <section class="ec-field d-flex flex-column gap-2">
                <label for="subject"><?= t('ec.subject_label') ?></label>
                <input type="text" id="subject" name="subject"
                       placeholder="<?= t('ec.subject_ph') ?>"
                       value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>"
                       required>
            </section>

            <!-- Body -->
            <section class="ec-field d-flex flex-column gap-2">
                <label for="body"><?= t('ec.body_label') ?></label>
                <textarea id="body" name="body" required
                          placeholder="<?= t('ec.body_ph') ?>"><?= htmlspecialchars($_POST['body'] ?? '') ?></textarea>
                <p class="ec-hint mb-0"><?= t('ec.hint') ?></p>
            </section>

            <!-- Actions -->
            <menu class="ec-actions d-flex flex-wrap gap-2 pt-1 m-0 p-0">
                <button type="button" id="ec-preview-btn" class="ec-btn ec-btn--secondary">
                    <?= t('ec.preview') ?>
                </button>
                <button type="submit" class="ec-btn ec-btn--primary">
                    <?= t('ec.send') ?>
                </button>
            </menu>
        </form>

        <!-- MODAL -->
        <section id="ec-preview-modal" class="ec-modal" hidden>
            <article class="ec-modal-box d-flex flex-column">
                <section class="ec-modal-header d-flex align-items-center justify-content-between">
                    <span><?= t('ec.preview_title') ?></span>
                    <button type="button" id="ec-preview-close" class="ec-modal-close" aria-label="Cerrar vista previa">&times;</button>
                </section>
                <section class="ec-modal-body flex-grow-1 overflow-hidden">
                    <iframe id="ec-preview-frame" title="<?= t('ec.preview_title') ?>"></iframe>
                </section>
            </article>
        </section>

        <!-- TEMPLATES -->
        <template id="ec-picker-empty-template">
            <div class="ec-picker-empty"></div>
        </template>
        <template id="ec-picker-item-template">
            <label class="ec-picker-item d-flex align-items-center gap-2">
                <input type="checkbox">
                <span class="ec-picker-item-info d-flex flex-column">
                    <span class="ec-picker-item-name"></span>
                    <span class="ec-picker-item-email"></span>
                </span>
            </label>
        </template>
        <template id="ec-selected-input-template">
            <input type="hidden" name="user_ids[]">
        </template>
    </main>

    <?php include 'footer.php'; ?>
    <script>const EC_USERS = <?= json_encode($allUsers, JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
    <script src="assets/js/enviarcorreos.js"></script>
</body>

</html>