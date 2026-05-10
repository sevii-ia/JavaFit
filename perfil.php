<?php require_once 'assets/php/perfil_init.php'; ?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('profile.title') ?></title>

    <meta name="description" content="<?= t('profile.meta_desc') ?>">
    <meta name="robots" content="noindex, follow">
    <meta name="author" content="Vsevolod Zyabkin">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('profile.title') ?>">
    <meta property="og:description" content="<?= t('profile.meta_desc') ?>">
    <meta property="og:image" content="assets/img/favicon/web-app-manifest-512x512.png">

    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/perfil.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <h1><?= t('profile.h1') ?></h1>
        <?php if (!empty($_SESSION['google_profile_notice']) || isset($_GET['google_onboarding'])): ?>
            <p class="profile-account-notice">
                <?= t('profile.google_onboarding') ?>
            </p>
            <?php unset($_SESSION['google_profile_notice']); ?>
        <?php endif; ?>
        <article data-user-id="<?php echo $userId; ?>">

            <!-- EMAIL -->
            <section>
                <p><?= t('profile.email') ?></p>
                <input type="email" name="correo" value="<?php echo htmlspecialchars($userData['correo'] ?? ''); ?>"
                    readonly>
                <section class="email-verify-row" hidden>
                    <p class="email-verify-text">
                        Codigo enviado a <strong class="email-verify-address"></strong>
                    </p>
                    <input type="text" class="email-code-input" maxlength="6" inputmode="numeric" pattern="[0-9]{6}"
                        placeholder="123456" autocomplete="one-time-code">
                    <p class="email-code-error" hidden></p>
                    <menu class="email-verify-actions">
                        <button type="button" class="email-verify-btn">Confirmar</button>
                        <button type="button" class="email-cancel-btn">Cancelar</button>
                    </menu>
                </section>
                <p class="email-send-error" hidden></p>
                <button type="button"><?= t('profile.edit') ?></button>
                <button type="button" hidden><?= t('profile.save') ?></button>
                <button type="button" hidden><?= t('profile.cancel') ?></button>
            </section>

            <!-- CONTRASENA -->
            <section>
                <p><?= t('profile.password') ?></p>
                <output>********</output>
                <button type="button" onclick="location.href='changepassword.php'"><?= t('profile.edit') ?></button>
            </section>

            <!-- TELEFONO -->
            <section>
                <p><?= t('profile.phone') ?></p>
                <input type="tel" name="telefono" value="<?php echo htmlspecialchars($userData['telefono'] ?? ''); ?>"
                    readonly>
                <button type="button"><?= t('profile.edit') ?></button>
                <button type="button" hidden><?= t('profile.save') ?></button>
                <button type="button" hidden><?= t('profile.cancel') ?></button>
            </section>

            <!-- NOMBRE -->
            <section>
                <p><?= t('profile.name') ?></p>
                <input type="text" name="nombre" value="<?php echo htmlspecialchars($userData['nombre'] ?? ''); ?>"
                    readonly>
                <button type="button"><?= t('profile.edit') ?></button>
                <button type="button" hidden><?= t('profile.save') ?></button>
                <button type="button" hidden><?= t('profile.cancel') ?></button>
            </section>

            <!-- APELLIDO -->
            <section>
                <p><?= t('profile.lastname') ?></p>
                <input type="text" name="apellido" value="<?php echo htmlspecialchars($userData['apellido'] ?? ''); ?>"
                    readonly>
                <button type="button"><?= t('profile.edit') ?></button>
                <button type="button" hidden><?= t('profile.save') ?></button>
                <button type="button" hidden><?= t('profile.cancel') ?></button>
            </section>

            <!-- GENERO -->
            <section>
                <p><?= t('profile.gender') ?></p>
                <select name="genero" disabled>
                    <option value="Masculino" <?php echo ($userData['genero'] === 'Masculino') ? 'selected' : ''; ?>>
                        <?= t('profile.gender_male') ?>
                    </option>
                    <option value="Femenino" <?php echo ($userData['genero'] === 'Femenino') ? 'selected' : ''; ?>>
                        <?= t('profile.gender_female') ?>
                    </option>
                    <option value="Otro" <?php echo ($userData['genero'] === 'Otro') ? 'selected' : ''; ?>>
                        <?= t('profile.gender_other') ?>
                    </option>
                </select>
                <button type="button"><?= t('profile.edit') ?></button>
                <button type="button" hidden><?= t('profile.save') ?></button>
                <button type="button" hidden><?= t('profile.cancel') ?></button>
            </section>

            <!-- FECHA DE NACIMIENTO -->
            <section class="profile-field-birthdate">
                <p><?= t('profile.birthdate') ?></p>
                <input type="date" name="fecha_nacimiento"
                    value="<?php echo htmlspecialchars($userData['fecha_nacimiento'] ?? ''); ?>" readonly>
                <button type="button"><?= t('profile.edit') ?></button>
                <button type="button" hidden><?= t('profile.save') ?></button>
                <button type="button" hidden><?= t('profile.cancel') ?></button>
            </section>

            <!-- ALTURA -->
            <section>
                <p><?= t('profile.height') ?></p>
                <input type="number" name="altura" step="0.1"
                    value="<?php echo htmlspecialchars($userData['altura'] ?? ''); ?>" readonly>
                <button type="button"><?= t('profile.edit') ?></button>
                <button type="button" hidden><?= t('profile.save') ?></button>
                <button type="button" hidden><?= t('profile.cancel') ?></button>
            </section>

            <!-- PESO -->
            <section>
                <p><?= t('profile.weight') ?></p>
                <input type="number" name="peso" step="0.1"
                    value="<?php echo htmlspecialchars($userData['peso'] ?? ''); ?>" readonly>
                <button type="button"><?= t('profile.edit') ?></button>
                <button type="button" hidden><?= t('profile.save') ?></button>
                <button type="button" hidden><?= t('profile.cancel') ?></button>
            </section>

            <!-- QUIERE NEWSLETTER -->
            <section>
                <p><?= t('profile.newsletter') ?></p>
                <output><?php echo ($userData['quiere_newsletter'] ?? false) ? t('profile.yes') : t('profile.no'); ?></output>
                <button type="button"><?= t('profile.edit') ?></button>
                <input type="checkbox" name="quiere_newsletter" hidden <?php echo ($userData['quiere_newsletter'] ?? false) ? 'checked' : ''; ?>>
                <button type="button" hidden><?= t('profile.save') ?></button>
                <button type="button" hidden><?= t('profile.cancel') ?></button>
            </section>

            <!-- FOTO -->
            <section>
                <p><?= t('profile.photo') ?></p>
                <?php if ($userData['foto_path'] ?? null): ?>
                    <img src="<?= htmlspecialchars($userData['foto_path']) ?>" data-output="foto_path">
                <?php else: ?>
                    <img src="" data-output="foto_path" hidden>
                    <span class="profile-avatar-letter js-avatar-fallback"
                        aria-hidden="true"><?= mb_strtoupper(mb_substr($userData['nombre'] ?? $userData['correo'] ?? '?', 0, 1)) ?></span>
                <?php endif; ?>
                <button type="button" data-edit="foto_path"><?= t('profile.edit') ?></button>
                <input type="file" name="foto_path" hidden>
                <button type="button" hidden data-save="foto_path"><?= t('profile.save') ?></button>
                <button type="button" hidden data-cancel="foto_path"><?= t('profile.cancel') ?></button>
            </section>

            <section>
                <a href="assets/php/logout.php"><?= t('profile.logout') ?></a>
            </section>

        </article>

        <section class="profile-routine">
            <h2><?= t('profile.routine_h2') ?></h2>
            <?php if (isset($_GET['routine_deleted'])): ?>
                <p class="profile-routine-notice">
                    <?= $_GET['routine_deleted'] === '1' ? t('profile.routine_deleted') : t('profile.routine_delete_error') ?>
                </p>
            <?php endif; ?>
            <?php if ($routineLimit !== null): ?>
                <p class="profile-routine-limit<?= $routineLimitReached ? ' is-reached' : '' ?>">
                    <?= t('profile.routine_limit_used', ['count' => $routineCount, 'limit' => (int) $routineLimit]) ?>
                    <?php if ($routineLimitReached): ?>
                        <strong><?= t('profile.routine_limit_reached') ?></strong>
                    <?php endif; ?>
                </p>
            <?php elseif (!empty($_SESSION['plan_nombre'])): ?>
                <p class="profile-routine-limit">
                    <?= t('profile.routine_limit_unlimited') ?>
                </p>
            <?php endif; ?>
            <?php if ($rutinas): ?>
                <section class="profile-routine-list">
                    <?php foreach ($rutinas as $index => $rutinaItem): ?>
                        <article class="profile-routine-card">
                            <section class="profile-routine-title-row">
                                <h3><?= t('profile.routine_item_title', ['number' => $index + 1]) ?></h3>
                                <?php if ($index === 0): ?>
                                    <span><?= t('profile.routine_latest') ?></span>
                                <?php endif; ?>
                            </section>
                            <section class="profile-routine-meta">
                                <p class="profile-routine-tag">
                                    <span class="tag-label"><?= t('profile.routine_goal') ?></span>
                                    <span class="tag-value"><?php echo htmlspecialchars($rutinaItem['meta'] ?? '-'); ?></span>
                                </p>
                                <p class="profile-routine-tag">
                                    <span class="tag-label"><?= t('profile.routine_age') ?></span>
                                    <span class="tag-value"><?php echo htmlspecialchars($rutinaItem['edad'] ?? '-'); ?></span>
                                </p>
                                <p class="profile-routine-tag">
                                    <span class="tag-label"><?= t('profile.routine_gender') ?></span>
                                    <span class="tag-value"><?php echo htmlspecialchars($rutinaItem['genero'] ?? '-'); ?></span>
                                </p>
                                <p class="profile-routine-tag">
                                    <span class="tag-label"><?= t('profile.routine_body') ?></span>
                                    <span
                                        class="tag-value"><?php echo htmlspecialchars($rutinaItem['tipo_cuerpo'] ?? '-'); ?></span>
                                </p>
                                <?php if (!empty($rutinaItem['num_dias'])): ?>
                                    <p class="profile-routine-tag">
                                        <span class="tag-label"><?= t('profile.routine_days') ?></span>
                                        <span class="tag-value"><?php echo (int) $rutinaItem['num_dias']; ?></span>
                                    </p>
                                <?php endif; ?>
                            </section>
                            <p class="profile-routine-date">
                                <?= t('profile.routine_updated', ['date' => htmlspecialchars(date('d/m/Y H:i', strtotime($rutinaItem['actualizado_en'])))]) ?>
                            </p>
                            <menu class="profile-routine-actions">
                                <a href="mirutina.php?id=<?= (int) $rutinaItem['id_rutina'] ?>"
                                    class="profile-routine-btn"><?= t('profile.routine_view') ?></a>
                                <?php if ($index === 0): ?>
                                    <a href="rutina.php"
                                        class="profile-routine-btn profile-routine-btn--secondary"><?= t('profile.routine_regen') ?></a>
                                <?php endif; ?>
                                <form method="post" action="assets/php/eliminar_rutina.php" class="profile-routine-delete-form"
                                    onsubmit="return confirm('<?= t('profile.routine_delete_confirm') ?>');">
                                    <input type="hidden" name="csrf_token"
                                        value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                    <input type="hidden" name="id_rutina" value="<?= (int) $rutinaItem['id_rutina'] ?>">
                                    <button type="submit"
                                        class="profile-routine-delete-btn"><?= t('profile.routine_delete') ?></button>
                                </form>
                            </menu>
                        </article>
                    <?php endforeach; ?>
                </section>
            <?php else: ?>
                <section class="profile-routine-empty">
                    <p><?= t('profile.routine_empty') ?></p>
                    <a href="rutina.php" class="profile-routine-btn"><?= t('profile.routine_create') ?></a>
                </section>
            <?php endif; ?>
        </section>

    </main>

    <?php include 'footer.php'; ?>

    <script src="assets/js/perfil.js"></script>
</body>

</html>
