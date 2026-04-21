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
    <link rel="stylesheet" href="assets/css/registrar.css?v=4">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="register-wrap">
            <h1><?= t('register.h1') ?></h1>

            <div class="step-indicator" aria-hidden="true">
                <div class="step-dot current" data-step="0"><span>1</span></div>
                <div class="step-line"></div>
                <div class="step-dot" data-step="1"><span>2</span></div>
                <div class="step-line"></div>
                <div class="step-dot" data-step="2"><span>3</span></div>
            </div>

            <form id="register-form" enctype="multipart/form-data">
                <?php if ($returnTo): ?>
                    <input type="hidden" name="return" value="<?= htmlspecialchars($returnTo) ?>">
                <?php endif; ?>

                <!-- Step 1: Basic info -->
                <div class="form-step active" data-step="0">
                    <div class="fields-grid">
                        <div class="field">
                            <input type="text" id="nombre" name="nombre" placeholder=" " required autocomplete="given-name">
                            <label for="nombre"><?= t('register.name') ?></label>
                        </div>
                        <div class="field">
                            <input type="text" id="apellido" name="apellido" placeholder=" " required autocomplete="family-name">
                            <label for="apellido"><?= t('register.lastname') ?></label>
                        </div>
                        <div class="field">
                            <input type="email" id="correo" name="correo" placeholder=" " required autocomplete="email">
                            <label for="correo"><?= t('register.email') ?></label>
                        </div>
                        <div class="field">
                            <input type="tel" id="telefono" name="telefono" placeholder=" " required autocomplete="tel">
                            <label for="telefono"><?= t('register.phone') ?></label>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Profile -->
                <div class="form-step" data-step="1">
                    <div class="fields-grid">
                        <div class="field field--static">
                            <label for="genero"><?= t('register.gender') ?></label>
                            <select id="genero" name="genero" required>
                                <option value="Masculino"><?= t('register.gender_male') ?></option>
                                <option value="Femenino"><?= t('register.gender_female') ?></option>
                                <option value="Otro"><?= t('register.gender_other') ?></option>
                            </select>
                        </div>
                        <div class="field field--static">
                            <label for="fecha-nacimiento"><?= t('register.birthdate') ?></label>
                            <input type="date" id="fecha-nacimiento" name="fecha-nacimiento" required>
                        </div>
                        <div class="field">
                            <input type="number" id="altura" name="altura" step="0.1" min="1" max="300" placeholder=" " required>
                            <label for="altura"><?= t('register.height') ?></label>
                        </div>
                        <div class="field">
                            <input type="number" id="peso" name="peso" step="0.1" min="1" max="500" placeholder=" " required>
                            <label for="peso"><?= t('register.weight') ?></label>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Security & legal -->
                <div class="form-step" data-step="2">
                    <div class="fields-grid">
                        <div class="field field--full">
                            <input type="password" id="password" name="password" placeholder=" " required autocomplete="new-password">
                            <label for="password"><?= t('register.password') ?></label>
                        </div>
                        <div class="field field--full">
                            <input type="password" id="confirm-password" name="confirm-password" placeholder=" " required autocomplete="new-password">
                            <label for="confirm-password"><?= t('register.confirm_pw') ?></label>
                        </div>
                        <div class="field field--full field--file">
                            <span class="file-label"><?= t('register.photo') ?></span>
                            <input type="file" id="foto_path" name="foto_path" accept="image/*">
                        </div>
                        <label class="checkbox-label">
                            <input type="checkbox" id="quiere_newsletter" name="quiere_newsletter">
                            <span><?= t('register.newsletter') ?></span>
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" name="accept_privacy" required>
                            <span><?= t_raw('register.privacy_check') ?></span>
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" name="accept_terms" required>
                            <span><?= t_raw('register.terms_check') ?></span>
                        </label>
                    </div>
                </div>

                <p id="register-error" class="form-error" style="display:none;"></p>

                <div class="step-nav">
                    <button type="button" id="step-back-btn" class="btn-secondary" hidden><?= t('register.back') ?></button>
                    <button type="button" id="step-next-btn" class="btn-primary"><?= t('register.next') ?></button>
                    <button type="submit" id="register-submit" class="btn-primary" hidden><?= t('register.btn') ?></button>
                </div>
            </form>

            <div id="verify-panel" hidden>
                <p id="verify-info" class="verify-info"></p>
                <div class="field field--static">
                    <label for="codigo-registro"><?= t('register.verify_code') ?></label>
                    <input type="text" id="codigo-registro" maxlength="6" inputmode="numeric"
                        pattern="[0-9]{6}" placeholder="000000" autocomplete="one-time-code"
                        class="code-input">
                </div>
                <p id="verify-error" class="form-error" style="display:none;"></p>
                <button type="button" id="verify-submit" class="btn-primary"><?= t('register.verify_btn') ?></button>
                <button type="button" id="verify-back" class="btn-ghost"><?= t('register.verify_back') ?></button>
            </div>

            <?php
            $returnParam = $returnTo ? '?return=' . htmlspecialchars($returnTo) : '';
            $hasAccountText = str_replace(':return', $returnParam, t_raw('register.has_account'));
            ?>
            <p class="has-account"><?= $hasAccountText ?></p>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <script>
    (function () {
        const steps = document.querySelectorAll('.form-step');
        const dots = document.querySelectorAll('.step-dot');
        const lines = document.querySelectorAll('.step-line');
        const nextBtn = document.getElementById('step-next-btn');
        const backBtn = document.getElementById('step-back-btn');
        const submitBtn = document.getElementById('register-submit');
        let current = 0;

        function show(n) {
            steps.forEach((s, i) => s.classList.toggle('active', i === n));
            dots.forEach((d, i) => {
                d.classList.toggle('current', i === n);
                d.classList.toggle('done', i < n);
            });
            lines.forEach((l, i) => l.classList.toggle('done', i < n));
            backBtn.hidden = n === 0;
            nextBtn.hidden = n === steps.length - 1;
            submitBtn.hidden = n !== steps.length - 1;
            current = n;
        }

        function validateCurrent() {
            const inputs = steps[current].querySelectorAll('input[required], select[required]');
            for (const inp of inputs) {
                if (!inp.checkValidity()) {
                    inp.reportValidity();
                    return false;
                }
            }
            return true;
        }

        nextBtn.addEventListener('click', () => {
            if (validateCurrent()) show(current + 1);
        });
        backBtn.addEventListener('click', () => show(current - 1));

        // Autofill detection via CSS animation (works even after showpassword.js wraps inputs)
        document.querySelectorAll('.field input').forEach(inp => {
            inp.addEventListener('animationstart', (e) => {
                const field = inp.closest('.field');
                if (!field) return;
                if (e.animationName === 'autofill-start') field.classList.add('filled');
                else if (e.animationName === 'autofill-cancel' && !inp.value) field.classList.remove('filled');
            });
        });
        // Manual input tracking
        window.addEventListener('load', () => {
            document.querySelectorAll('.field input:not([type="file"])').forEach(inp => {
                const update = () => inp.closest('.field')?.classList.toggle('filled', !!inp.value);
                inp.addEventListener('input', update);
                update();
            });
        });
    })();
    </script>
    <script src="assets/js/registercheck.js"></script>
    <script src="assets/js/passwordcheck.js"></script>
    <script src="assets/js/showpassword.js"></script>
    <script src="assets/js/registrar.js"></script>
</body>

</html>
