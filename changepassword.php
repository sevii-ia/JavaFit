<?php require_once 'assets/php/changepassword_init.php'; ?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('changepw.title') ?></title>

    <meta name="description" content="<?= t('changepw.meta_desc') ?>">
    <meta name="robots" content="noindex, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez">

    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/login.css">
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
                    <form action="assets/php/changepassword.php" method="POST" id="changePasswordForm"
                        class="auth-form">
                        <input type="hidden" name="csrf_token"
                            value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                        <p class="field">
                            <input type="email" id="correo" name="correo"
                                value="<?php echo htmlspecialchars($email); ?>" placeholder=" " readonly required>
                            <label for="correo"><?= t('changepw.email') ?></label>
                        </p>
                        <p class="field">
                            <input type="text" id="codigo" name="codigo" inputmode="numeric" maxlength="6"
                                pattern="[0-9]{6}" placeholder=" " required>
                            <label for="codigo"><?= t('changepw.code') ?></label>
                        </p>
                        <p class="field field--password">
                            <input type="password" id="password" name="password" placeholder=" " required>
                            <label for="password"><?= t('changepw.new_pw') ?></label>
                            <button type="button" class="show-pw-btn" data-target="password" aria-pressed="false">
                                <?= t('ui.show_pw') ?>
                            </button>
                        </p>
                        <p class="field field--password">
                            <input type="password" id="confirm-password" name="confirm-password" placeholder=" "
                                required>
                            <label for="confirm-password"><?= t('changepw.confirm_pw') ?></label>
                            <button type="button" class="show-pw-btn" data-target="confirm-password"
                                aria-pressed="false">
                                <?= t('ui.show_pw') ?>
                            </button>
                        </p>
                        <button type="submit"><?= t('changepw.btn') ?></button>
                    </form>
                    <p class="response"></p>

                    <section class="auth-links">
                        <p class="back-link"><?= t_raw('changepw.remembered') ?></p>
                    </section>
                </section>
            </article>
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
    <script src="assets/js/passwordcheck.js"></script>
    <script src="assets/js/codigocheck.js"></script>
    <script src="assets/js/showpassword.js"></script>
</body>

</html>