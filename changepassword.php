<?php require_once 'assets/php/changepassword_init.php'; ?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('changepw.title') ?></title>

    <meta name="description" content="<?= t('changepw.meta_desc') ?>">
    <meta name="robots" content="noindex, follow">
    <meta name="author" content="Vsevolod Zyabkin">

    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/changepassword.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main class="changepw-main">
        <section class="changepw-wrap">
            <section class="changepw-intro">
                <h1><?= t('changepw.h1') ?></h1>
                <p class="changepw-lead"><?= t('changepw.meta_desc') ?></p>
            </section>

            <article class="changepw-card">
                <section>
                    <form action="assets/php/changepassword.php" method="POST" id="changePasswordForm">
                        <input type="hidden" name="csrf_token"
                            value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                        <label for="correo"><?= t('changepw.email') ?></label>
                        <input type="email" id="correo" name="correo" value="<?php echo htmlspecialchars($email); ?>"
                            readonly required>
                        <label for="codigo"><?= t('changepw.code') ?></label>
                        <input type="number" id="codigo" name="codigo" required>
                        <label for="password"><?= t('changepw.new_pw') ?></label>
                        <input type="password" id="password" name="password" required>
                        <label for="confirm-password"><?= t('changepw.confirm_pw') ?></label>
                        <input type="password" id="confirm-password" name="confirm-password" required>
                        <button type="submit"><?= t('changepw.btn') ?></button>
                    </form>
                    <p class="response"></p>
                </section>
            </article>
        </section>
    </main>

    <?php include 'footer.php'; ?>

    <script src="assets/js/passwordcheck.js"></script>
    <script src="assets/js/codigocheck.js"></script>
    <script src="assets/js/generarcodigo.js"></script>
    <script src="assets/js/showpassword.js"></script>
</body>

</html>
