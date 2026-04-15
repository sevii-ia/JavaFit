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
    <meta name="robots" content="noindex, follow">
    <meta name="author" content="Vsevolod Zyabkin">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('forgotpw.title') ?>">
    <meta property="og:description" content="<?= t('forgotpw.meta_desc') ?>">
    <meta property="og:image" content="assets/img/favicon.ico">

    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="stylesheet" href="assets/css/forgotpassword.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <h1><?= t('forgotpw.h1') ?></h1>
        <article>
            <section>
                <form id="changePasswordForm">
                    <label for="correo"><?= t('forgotpw.email') ?></label>
                    <input type="email" id="correo" name="correo" required autocomplete="email">

                    <button type="button" id="sendCodeBtn" class="send-code-btn"><?= t('forgotpw.send_code') ?></button>

                    <label for="codigo"><?= t('forgotpw.code') ?></label>
                    <input type="number" id="codigo" name="codigo" placeholder="<?= t('forgotpw.code_hint') ?>" required>

                    <label for="password"><?= t('forgotpw.new_pw') ?></label>
                    <input type="password" id="password" name="password" required>

                    <label for="confirm-password"><?= t('forgotpw.confirm_pw') ?></label>
                    <input type="password" id="confirm-password" name="confirm-password" required>

                    <button type="submit"><?= t('forgotpw.btn') ?></button>
                </form>

                <p class="response"></p>
                <p class="back-link"><?= t_raw('forgotpw.remembered') ?></p>
            </section>
        </article>
    </main>

    <?php include 'footer.php'; ?>

    <script src="assets/js/codigocheck.js"></script>
    <script src="assets/js/forgotpassword.js"></script>
</body>

</html>
