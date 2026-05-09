<?php
require_once 'assets/php/connection.php';
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('forgotpw.title') ?></title>

    <meta name="description" content="<?= t('forgotpw.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('forgotpw.title') ?>">
    <meta property="og:description" content="<?= t('forgotpw.meta_desc') ?>">
    <meta property="og:image" content="assets/img/favicon/web-app-manifest-512x512.png">

    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="stylesheet" href="assets/css/forgotpassword.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main class="forgot-main">
        <section class="auth-wrap auth-wrap--forgot">
            <section class="forgot-shell">
                <section class="forgot-intro">
                    <h1><?= t('forgotpw.h1') ?></h1>
                    <p class="forgot-lead"><?= t('forgotpw.meta_desc') ?></p>
                </section>

                <section class="forgot-card">
                    <form id="changePasswordForm" class="auth-form">
                        <input type="hidden" name="csrf_token"
                            value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                        <p class="field">
                            <input type="email" id="correo" name="correo" placeholder=" " required autocomplete="email">
                            <label for="correo"><?= t('forgotpw.email') ?></label>
                        </p>

                        <button type="button" id="sendCodeBtn" class="btn-send-code">
                            <?= t('forgotpw.send_code') ?>
                        </button>

                        <hr class="form-divider">

                        <p class="field">
                            <input type="text" id="codigo" name="codigo" inputmode="numeric" maxlength="6"
                                pattern="[0-9]{6}" placeholder=" ">
                            <label for="codigo"><?= t('forgotpw.code') ?></label>
                        </p>

                        <p class="field field--password">
                            <input type="password" id="password" name="password" placeholder=" " required
                                autocomplete="new-password">
                            <label for="password"><?= t('forgotpw.new_pw') ?></label>
                            <button type="button" class="show-pw-btn" data-target="password" aria-pressed="false">
                                <?= t('ui.show_pw') ?>
                            </button>
                        </p>

                        <p class="field field--password">
                            <input type="password" id="confirm-password" name="confirm-password" placeholder=" "
                                required autocomplete="new-password">
                            <label for="confirm-password"><?= t('forgotpw.confirm_pw') ?></label>
                            <button type="button" class="show-pw-btn" data-target="confirm-password"
                                aria-pressed="false">
                                <?= t('ui.show_pw') ?>
                            </button>
                        </p>

                        <p class="response"></p>

                        <button type="submit" class="btn-primary"><?= t('forgotpw.btn') ?></button>
                    </form>

                    <section class="auth-links">
                        <p class="back-link"><?= t_raw('forgotpw.remembered') ?></p>
                    </section>
                </section>
            </section>
        </section>
    </main>

    <?php include 'footer.php'; ?>

    <script>
        (function () {
            document.querySelectorAll('.field input').forEach(inp => {
                inp.addEventListener('animationstart', (e) => {
                    const field = inp.closest('.field');
                    if (!field) return;
                    if (e.animationName === 'autofill-start') field.classList.add('filled');
                    else if (e.animationName === 'autofill-cancel' && !inp.value) field.classList.remove('filled');
                });
            });
            window.addEventListener('load', () => {
                document.querySelectorAll('.field input').forEach(inp => {
                    const update = () => inp.closest('.field')?.classList.toggle('filled', !!inp.value);
                    inp.addEventListener('input', update);
                    update();
                });
            });
        })();
    </script>
    <script src="assets/js/codigocheck.js"></script>
    <script src="assets/js/forgotpassword.js"></script>
    <script src="assets/js/showpassword.js"></script>
</body>

</html>