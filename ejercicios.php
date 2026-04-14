<?php
require_once 'assets/php/connection.php';

$nivelAcceso = $_SESSION['plan_ejercicios'] ?? 'ninguno';

//Definimos un array de ejercicios con su slug, nombre y nivel de acceso requerido
$ejercicios = [
    ['slug' => 'abdomen', 'nombre' => 'Abdomen', 'nivel' => 'ninguno'],
    ['slug' => 'biceps', 'nombre' => 'Bíceps', 'nivel' => 'ninguno'],
    ['slug' => 'gemelos', 'nombre' => 'Gemelos', 'nivel' => 'ninguno'],
    ['slug' => 'antebrazo', 'nombre' => 'Antebrazo', 'nivel' => 'basico'],
    ['slug' => 'cuadriceps', 'nombre' => 'Cuádriceps', 'nivel' => 'basico'],
    ['slug' => 'hombros', 'nombre' => 'Hombros', 'nivel' => 'completo'],
    ['slug' => 'oblicuos', 'nombre' => 'Oblicuos', 'nivel' => 'completo'],
    ['slug' => 'triceps', 'nombre' => 'Tríceps', 'nivel' => 'completo'],
];

function tieneAcceso(string $nivelEjercicio, string $nivelUsuario): bool
{
    $jerarquia = ['ninguno' => 0, 'basico' => 1, 'completo' => 2];
    return ($jerarquia[$nivelUsuario] ?? 0) >= ($jerarquia[$nivelEjercicio] ?? 99);
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicios - JavaFit</title>

    <meta name="description" content="Explora los ejercicios disponibles en JavaFit por grupos musculares y accede a entrenamientos adaptados a tu plan de suscripción.">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa, Hector Giner">

    <meta property="og:type" content="website">
    <meta property="og:title" content="Ejercicios - JavaFit">
    <meta property="og:description" content="Explora los ejercicios disponibles en JavaFit por grupos musculares y accede a entrenamientos adaptados a tu plan de suscripción.">
    <meta property="og:image" content="assets/img/exercise-item/abdomen/abdomen.webp">
    <meta property="og:locale" content="es_ES">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/ejercicios.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="ej-header">
            <h1>¿Qué quieres entrenar hoy?</h1>
            <?php if ($nivelAcceso === 'ninguno'): ?>
                <p class="ej-access-note">
                    Acceso gratuito: 3 categorías disponibles.
                    <a href="planes.php">Suscríbete</a> para desbloquear todas.
                </p>
            <?php elseif ($nivelAcceso === 'basico'): ?>
                <p class="ej-access-note">
                    Plan Básico: 5 categorías disponibles.
                    <a href="planes.php">Pasa a Pro</a> para acceso completo.
                </p>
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
                                        <?= $ej['nivel'] === 'basico' ? 'Plan Básico' : 'Plan Pro' ?>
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