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
    <meta name="robots" content="noindex, follow">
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
        <h1><?= t('login.h1') ?></h1>
        <article>
            <section>
                <form action="assets/php/login.php" method="POST">
                    <?php if ($returnTo): ?>
                        <input type="hidden" name="return" value="<?= htmlspecialchars($returnTo) ?>">
                    <?php endif; ?>
                    <label for="correo"><?= t('login.email') ?></label>
                    <input type="email" id="correo" name="correo" required>
                    <label for="password"><?= t('login.password') ?></label>
                    <input type="password" id="password" name="password" required>
                    <button type="submit"><?= t('login.btn') ?></button>
                </form>
                <?php if ($success === 'pw_changed'): ?>
                    <p style="color: green;"><?= t('login.pw_changed') ?></p>
                <?php elseif ($error === 'invalid_credentials'): ?>
                    <p style="color: red;"><?= t('login.err_credentials') ?></p>
                    <p><?= t_raw('login.forgot') ?></p>
                <?php elseif ($error === 'user_deleted'): ?>
                    <p style="color: red;"><?= t('login.deleted') ?></p>
                <?php elseif ($error): ?>
                    <p style="color: red;"><?= t('login.unknown_err') ?></p>
                <?php endif; ?>
                <?php
                $returnParam = $returnTo ? '?return=' . htmlspecialchars($returnTo) : '';
                $noAccountKey = 'login.no_account';
                $noAccountText = str_replace(':return', $returnParam, t_raw($noAccountKey));
                ?>
                <p><?= $noAccountText ?></p>
            </section>
        </article>
    </main>

    <?php include 'footer.php'; ?>

    <script src="assets/js/showpassword.js"></script>
</body>

</html>
