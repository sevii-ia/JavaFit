<?php
require_once 'assets/php/connection.php';

$error = '';
$returnTo = isset($_GET['return']) && $_GET['return'] === 'rutina' ? 'rutina' : '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'user_exists':
            $error = 'exists';
            break;
        case 'password_mismatch':
            $error = 'mismatch';
            break;
        default:
            $error = 'unknown';
    }
}
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('register.title') ?></title>

    <meta name="description" content="<?= t('register.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('register.title') ?>">
    <meta property="og:description" content="<?= t('register.meta_desc') ?>">
    <meta property="og:image" content="assets/img/favicon.ico">

    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/registrar.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <h1><?= t('register.h1') ?></h1>
        <article>
            <section>
                <form id="register-form" enctype="multipart/form-data">
                    <?php if ($returnTo): ?>
                        <input type="hidden" name="return" value="<?= htmlspecialchars($returnTo) ?>">
                    <?php endif; ?>

                    <label for="nombre"><?= t('register.name') ?></label>
                    <input type="text" id="nombre" name="nombre" required>

                    <label for="apellido"><?= t('register.lastname') ?></label>
                    <input type="text" id="apellido" name="apellido" required>

                    <label for="correo"><?= t('register.email') ?></label>
                    <input type="email" id="correo" name="correo" required>

                    <label for="telefono"><?= t('register.phone') ?></label>
                    <input type="number" id="telefono" name="telefono" required>

                    <label for="password"><?= t('register.password') ?></label>
                    <input type="password" id="password" name="password" required>

                    <label for="confirm-password"><?= t('register.confirm_pw') ?></label>
                    <input type="password" id="confirm-password" name="confirm-password" required>

                    <label for="genero"><?= t('register.gender') ?></label>
                    <select id="genero" name="genero" required>
                        <option value="Masculino"><?= t('register.gender_male') ?></option>
                        <option value="Femenino"><?= t('register.gender_female') ?></option>
                        <option value="Otro"><?= t('register.gender_other') ?></option>
                    </select>

                    <label for="fecha-nacimiento"><?= t('register.birthdate') ?></label>
                    <input type="date" id="fecha-nacimiento" name="fecha-nacimiento" required>

                    <label for="altura"><?= t('register.height') ?></label>
                    <input type="number" id="altura" name="altura" step="0.1" required>

                    <label for="peso"><?= t('register.weight') ?></label>
                    <input type="number" id="peso" name="peso" step="0.1" required>

                    <label for="quiere_newsletter">
                        <input type="checkbox" id="quiere_newsletter" name="quiere_newsletter"> <?= t('register.newsletter') ?>
                    </label>

                    <label class="register-check-required">
                        <input type="checkbox" name="accept_privacy" required>
                        <span><?= t_raw('register.privacy_check') ?></span>
                    </label>

                    <label class="register-check-required">
                        <input type="checkbox" name="accept_terms" required>
                        <span><?= t_raw('register.terms_check') ?></span>
                    </label>

                    <label for="foto_path"><?= t('register.photo') ?></label>
                    <input type="file" id="foto_path" name="foto_path" accept="image/*">

                    <p id="register-error" style="color:red;display:none;margin:8px 0 0;"></p>

                    <button type="submit" id="register-submit"><?= t('register.btn') ?></button>
                </form>

                <div id="verify-panel" hidden>
                    <p id="verify-info" style="margin:0 0 16px;"></p>
                    <label for="codigo-registro"><?= t('register.verify_code') ?></label>
                    <input type="text" id="codigo-registro" maxlength="6" inputmode="numeric" pattern="[0-9]{6}"
                        placeholder="123456" autocomplete="one-time-code">
                    <p id="verify-error" style="color:red;display:none;margin:8px 0 0;"></p>
                    <button type="button" id="verify-submit"><?= t('register.verify_btn') ?></button>
                    <button type="button" id="verify-back" style="margin-top:8px;background:transparent;border:1px solid #334155;
                                   color:#94a3b8;cursor:pointer;"><?= t('register.verify_back') ?></button>
                </div>

                <?php if ($error === 'exists'): ?>
                    <p style="color:red;"><?= t('register.err_exists') ?></p>
                <?php elseif ($error === 'mismatch'): ?>
                    <p style="color:red;"><?= t('register.err_mismatch') ?></p>
                <?php elseif ($error): ?>
                    <p style="color:red;"><?= t('register.err_unknown') ?></p>
                <?php endif; ?>
                <?php
                $returnParam = $returnTo ? '?return=' . htmlspecialchars($returnTo) : '';
                $hasAccountText = str_replace(':return', $returnParam, t_raw('register.has_account'));
                ?>
                <p><?= $hasAccountText ?></p>
            </section>
        </article>
    </main>

    <?php include 'footer.php'; ?>

    <script src="assets/js/registercheck.js"></script>
    <script src="assets/js/passwordcheck.js"></script>
    <script src="assets/js/showpassword.js"></script>
    <script src="assets/js/registrar.js"></script>
</body>

</html>
