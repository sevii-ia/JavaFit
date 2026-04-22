<?php
require_once 'assets/php/connection.php';

$error = '';
$success = '';
$returnTo = isset($_GET['return']) && $_GET['return'] === 'rutina' ? 'rutina' : '';

if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'invalid_credentials':
        case 'incorrect_password':
        case 'user_not_found':
            $error = 'invalid_credentials';
            break;
        case 'user_deleted':
            $error = 'user_deleted';
            break;
        default:
            $error = 'unknown';
    }
}

if (isset($_GET['success']) && $_GET['success'] === 'password_changed') {
    $success = 'pw_changed';
}
?>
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
    <meta property="og:image" content="assets/img/favicon.ico">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/login.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="auth-wrap">
            <h1><?= t('login.h1') ?></h1>

            <form action="assets/php/login.php" method="POST" class="auth-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

                <?php if ($returnTo): ?>
                    <input type="hidden" name="return" value="<?= htmlspecialchars($returnTo) ?>">
                <?php endif; ?>

                <div class="field">
                    <input type="email" id="correo" name="correo" placeholder=" " required autocomplete="email">
                    <label for="correo"><?= t('login.email') ?></label>
                </div>

                <div class="field">
                    <input type="password" id="password" name="password" placeholder=" " required autocomplete="current-password">
                    <label for="password"><?= t('login.password') ?></label>
                </div>

                <?php if ($success === 'pw_changed'): ?>
                    <p class="auth-success"><?= t('login.pw_changed') ?></p>
                <?php elseif ($error === 'invalid_credentials'): ?>
                    <p class="auth-error"><?= t('login.err_credentials') ?></p>
                <?php elseif ($error === 'user_deleted'): ?>
                    <p class="auth-error"><?= t('login.deleted') ?></p>
                <?php elseif ($error): ?>
                    <p class="auth-error"><?= t('login.unknown_err') ?></p>
                <?php endif; ?>

                <button type="submit" class="btn-primary"><?= t('login.btn') ?></button>
            </form>

            <div class="auth-links">
                <p><?= t_raw('login.forgot') ?></p>
                <?php
                $returnParam = $returnTo ? '?return=' . htmlspecialchars($returnTo) : '';
                $noAccountText = str_replace(':return', $returnParam, t_raw('login.no_account'));
                ?>
                <p><?= $noAccountText ?></p>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <script>
    (function () {
        // Detect autofill via CSS animation (works even after showpassword.js wraps the input)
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
