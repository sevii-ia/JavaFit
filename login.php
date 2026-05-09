<?php require_once 'assets/php/login_init.php'; ?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('login.title') ?></title>

    <meta name="description" content="<?= t('login.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('login.title') ?>">
    <meta property="og:description" content="<?= t('login.meta_desc') ?>">
    <meta property="og:image" content="assets/img/favicon/web-app-manifest-512x512.png">

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/login.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main class="login-main">
        <section class="auth-wrap auth-wrap--login">
            <section class="login-shell">
                <section class="login-intro">
                    <h1><?= t('login.h1') ?></h1>
                    <p class="login-lead"><?= t('login.meta_desc') ?></p>
                </section>

                <section class="login-card">
                    <?php if ($googleAuthAvailable): ?>
                        <section class="auth-social">
                            <a href="assets/php/google_start.php?origin=login<?= $returnTo ? '&amp;return=' . htmlspecialchars($returnTo) : '' ?>"
                                class="btn-google">
                                <img src="assets/img/googleicon.svg" alt="Google" width="22" height="22">
                                <span><?= t('auth.google_continue') ?></span>
                            </a>
                            <p class="auth-divider"><span><?= t('auth.or') ?></span></p>
                        </section>
                    <?php endif; ?>

                    <form action="assets/php/login.php" method="POST" class="auth-form">
                        <input type="hidden" name="csrf_token"
                            value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

                        <?php if ($returnTo): ?>
                            <input type="hidden" name="return" value="<?= htmlspecialchars($returnTo) ?>">
                        <?php endif; ?>

                        <p class="field">
                            <input type="email" id="correo" name="correo" placeholder=" " required autocomplete="email">
                            <label for="correo"><?= t('login.email') ?></label>
                        </p>

                        <p class="field field--password">
                            <input type="password" id="password" name="password" placeholder=" " required
                                autocomplete="current-password">
                            <label for="password"><?= t('login.password') ?></label>
                            <button type="button" class="show-pw-btn" data-target="password" aria-pressed="false">
                                <?= t('ui.show_pw') ?>
                            </button>
                        </p>

                        <?php if ($success === 'pw_changed'): ?>
                            <p class="auth-success"><?= t('login.pw_changed') ?></p>
                        <?php elseif ($error === 'invalid_credentials'): ?>
                            <p class="auth-error"><?= t('login.err_credentials') ?></p>
                        <?php elseif ($error === 'too_many_attempts'): ?>
                            <p class="auth-error"><?= t('login.err_rate_limit') ?></p>
                        <?php elseif ($error === 'google_auth'): ?>
                            <p class="auth-error"><?= t('auth.google_error') ?></p>
                        <?php elseif ($error === 'google_unavailable'): ?>
                            <p class="auth-error"><?= t('auth.google_unavailable') ?></p>
                        <?php elseif ($error === 'user_deleted'): ?>
                            <p class="auth-error"><?= t('login.deleted') ?></p>
                        <?php elseif ($error): ?>
                            <p class="auth-error"><?= t('login.unknown_err') ?></p>
                        <?php endif; ?>

                        <button type="submit" class="btn-primary"><?= t('login.btn') ?></button>
                    </form>

                    <section class="auth-links">
                        <p><?= t_raw('login.forgot') ?></p>
                        <?php
                        $returnParam = $returnTo ? '?return=' . htmlspecialchars($returnTo) : '';
                        $noAccountText = str_replace(':return', $returnParam, t_raw('login.no_account'));
                        ?>
                        <p><?= $noAccountText ?></p>
                    </section>
                </section>
            </section>
        </section>
    </main>

    <?php include 'footer.php'; ?>

    <script>
        (function () {
            // Detect autofill via CSS animation for floating labels
            document.querySelectorAll('.field input').forEach(inp => {
                inp.addEventListener('animationstart', (e) => {
                    const field = inp.closest('.field');
                    if (!field) return;
                    if (e.animationName === 'autofill-start') field.classList.add('filled');
                    else if (e.animationName === 'autofill-cancel' && !inp.value) field.classList.remove('filled');
                });
            });
            // Also update filled class on manual input
            window.addEventListener('load', () => {
                document.querySelectorAll('.field input').forEach(inp => {
                    const update = () => inp.closest('.field')?.classList.toggle('filled', !!inp.value);
                    inp.addEventListener('input', update);
                    update();
                });
            });
        })();
    </script>
    <script src="assets/js/showpassword.js"></script>
</body>

</html>