<?php
require_once 'assets/php/connection.php';

$nivelAcceso = $_SESSION['plan_ejercicios'] ?? 'ninguno';

$ejercicios = [
    ['slug' => 'abdomen',    'nombre' => 'Abdomen',    'nivel' => 'ninguno'],
    ['slug' => 'biceps',     'nombre' => 'Bíceps',     'nivel' => 'ninguno'],
    ['slug' => 'gemelos',    'nombre' => 'Gemelos',    'nivel' => 'ninguno'],
    ['slug' => 'piernas',    'nombre' => 'Piernas',    'nivel' => 'basico'],
    ['slug' => 'espalda',    'nombre' => 'Espalda',    'nivel' => 'basico'],
    ['slug' => 'pectorales', 'nombre' => 'Pectorales', 'nivel' => 'basico'],
    ['slug' => 'hombros',    'nombre' => 'Hombros',    'nivel' => 'completo'],
    ['slug' => 'triceps',    'nombre' => 'Tríceps',    'nivel' => 'completo'],
];

function tieneAcceso(string $nivelEjercicio, string $nivelUsuario): bool {
    $jerarquia = ['ninguno' => 0, 'basico' => 1, 'completo' => 2];
    return ($jerarquia[$nivelUsuario] ?? 0) >= ($jerarquia[$nivelEjercicio] ?? 99);
}
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('exercises.title') ?></title>

    <meta name="description" content="<?= t('exercises.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa, Hector Giner">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('exercises.title') ?>">
    <meta property="og:description" content="<?= t('exercises.meta_desc') ?>">
    <meta property="og:image" content="assets/img/exercise-item/abdomen/abdomen.webp">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/ejercicios.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="ej-header">
            <h1><?= t('exercises.h1') ?></h1>
            <?php if ($nivelAcceso === 'ninguno'): ?>
                <p class="ej-access-note"><?= t_raw('exercises.free_note') ?></p>
            <?php elseif ($nivelAcceso === 'basico'): ?>
                <p class="ej-access-note"><?= t_raw('exercises.basic_note') ?></p>
            <?php endif; ?>
        </div>

        <div class="ej-grid">
            <?php foreach ($ejercicios as $ej):
                $acceso = tieneAcceso($ej['nivel'], $nivelAcceso);
                ?>
                <article class="ej-item <?= $acceso ? '' : 'ej-item--locked' ?>">
                    <?php if ($acceso): ?>
                        <a href="ej-<?= $ej['slug'] ?>.php">
                            <figure>
                                <img src="assets/img/exercise-item/<?= $ej['slug'] ?>/<?= $ej['slug'] ?>.webp"
                                    alt="<?= htmlspecialchars($ej['nombre']) ?>">
                            </figure>
                            <h3><?= htmlspecialchars($ej['nombre']) ?></h3>
                        </a>
                    <?php else: ?>
                        <a href="planes.php" class="ej-lock-link">
                            <figure>
                                <img src="assets/img/exercise-item/<?= $ej['slug'] ?>/<?= $ej['slug'] ?>.webp"
                                    alt="<?= htmlspecialchars($ej['nombre']) ?>" class="ej-img-blur">
                                <div class="ej-lock-overlay">
                                    <span class="ej-lock-icon">🔒</span>
                                    <span class="ej-lock-text">
                                        <?= $ej['nivel'] === 'basico' ? t('exercises.lock_basic') : t('exercises.lock_pro') ?>
                                    </span>
                                </div>
                            </figure>
                            <h3><?= htmlspecialchars($ej['nombre']) ?></h3>
                        </a>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>
