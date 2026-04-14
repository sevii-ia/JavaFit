<?php
require_once 'assets/php/connection.php';

//Auto detectar grupo de edad a partir de fecha_nacimiento
$autoAge = '';
$generoSlug = 'male';
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT fecha_nacimiento, genero FROM usuarios WHERE id_usuario = ?");
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        if (!empty($row['fecha_nacimiento'])) {
            $age = (new DateTime())->diff(new DateTime($row['fecha_nacimiento']))->y;
            if ($age < 30)
                $autoAge = '18-29';
            elseif ($age < 40)
                $autoAge = '30-39';
            elseif ($age < 50)
                $autoAge = '40-49';
            else
                $autoAge = '50+';
        }
        $generoSlug = ($row['genero'] === 'Femenino') ? 'female' : 'male';
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rutina - JavaFit</title>

    <meta name="description" content="Crea tu rutina de entrenamiento personalizada en JavaFit según tu edad, días disponibles, tipo de cuerpo y objetivo físico.">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa, Hector Giner">

    <meta property="og:type" content="website">
    <meta property="og:title" content="Rutina - JavaFit">
    <meta property="og:description" content="Crea tu rutina de entrenamiento personalizada en JavaFit según tu edad, días disponibles, tipo de cuerpo y objetivo físico.">
    <meta property="og:image" content="assets/img/rutina/meta/ganar-musculo.webp">
    <meta property="og:locale" content="es_ES">

    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/rutina.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main data-gender="<?= $generoSlug ?>">

        <div class="routine-progress-bar">
            <div class="routine-progress-steps">
                <?php if (!$autoAge): ?>
                    <div class="step active" data-step="1"><span>1</span>
                        <p>Edad</p>
                    </div>
                    <div class="step" data-step="2"><span>2</span>
                        <p>Días</p>
                    </div>
                    <div class="step" data-step="3"><span>3</span>
                        <p>Cuerpo</p>
                    </div>
                    <div class="step" data-step="4"><span>4</span>
                        <p>Meta</p>
                    </div>
                <?php else: ?>
                    <div class="step active" data-step="1"><span>1</span>
                        <p>Días</p>
                    </div>
                    <div class="step" data-step="2"><span>2</span>
                        <p>Cuerpo</p>
                    </div>
                    <div class="step" data-step="3"><span>3</span>
                        <p>Meta</p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="routine-progress-track">
                <div class="routine-progress-fill"></div>
            </div>
        </div>

        <article class="routine-age-section" <?= $autoAge ? 'hidden' : '' ?>>
            <h1>Selecciona tu rango de edad</h1>
            <div class="routine-grid">
                <article class="routine-item routine-age-18-29">
                    <a href="#">
                        <figure><img src="assets/img/rutina/edad/18-29.webp" alt="18-29 años"></figure>
                        <h3>18 – 29</h3>
                    </a>
                </article>
                <article class="routine-item routine-age-30-39">
                    <a href="#">
                        <figure><img src="assets/img/rutina/edad/30-39.webp" alt="30-39 años"></figure>
                        <h3>30 – 39</h3>
                    </a>
                </article>
                <article class="routine-item routine-age-40-49">
                    <a href="#">
                        <figure><img src="assets/img/rutina/edad/40-49.webp" alt="40-49 años"></figure>
                        <h3>40 – 49</h3>
                    </a>
                </article>
                <article class="routine-item routine-age-50-plus">
                    <a href="#">
                        <figure><img src="assets/img/rutina/edad/50-plus.webp" alt="50+ años"></figure>
                        <h3>50+</h3>
                    </a>
                </article>
            </div>
        </article>

        <article class="routine-days-section">
            <h1>¿Cuántos días puedes entrenar por semana?</h1>
            <div class="routine-grid">
                <article class="routine-item routine-days-3">
                    <a href="#">
                        <div class="days-card">
                            <span class="days-num">3</span>
                            <p class="days-label">días / semana</p>
                            <p class="days-schedule">Lun · Mié · Vie</p>
                        </div>
                        <h3>Principiante</h3>
                    </a>
                </article>
                <article class="routine-item routine-days-4">
                    <a href="#">
                        <div class="days-card">
                            <span class="days-num">4</span>
                            <p class="days-label">días / semana</p>
                            <p class="days-schedule">Lun · Mar · Jue · Vie</p>
                        </div>
                        <h3>Intermedio</h3>
                    </a>
                </article>
                <article class="routine-item routine-days-5">
                    <a href="#">
                        <div class="days-card">
                            <span class="days-num">5</span>
                            <p class="days-label">días / semana</p>
                            <p class="days-schedule">Lun a Vie</p>
                        </div>
                        <h3>Avanzado</h3>
                    </a>
                </article>
                <article class="routine-item routine-days-6">
                    <a href="#">
                        <div class="days-card">
                            <span class="days-num">6</span>
                            <p class="days-label">días / semana</p>
                            <p class="days-schedule">Lun a Sáb</p>
                        </div>
                        <h3>Élite</h3>
                    </a>
                </article>
            </div>
        </article>

        <article class="routine-body-type-section">
            <h1>Selecciona tu tipo de cuerpo</h1>
            <div class="routine-grid">
                <article class="routine-item routine-body-slim">
                    <a href="#">
                        <figure><img src="assets/img/rutina/cuerpo/delgado.webp" alt="Cuerpo delgado"></figure>
                        <h3>Delgado</h3>
                    </a>
                </article>
                <article class="routine-item routine-body-average">
                    <a href="#">
                        <figure><img src="assets/img/rutina/cuerpo/promedio.webp" alt="Cuerpo promedio"></figure>
                        <h3>Promedio</h3>
                    </a>
                </article>
                <article class="routine-item routine-body-large">
                    <a href="#">
                        <figure><img src="assets/img/rutina/cuerpo/grande.webp" alt="Cuerpo grande"></figure>
                        <h3>Grande</h3>
                    </a>
                </article>
                <article class="routine-item routine-body-heavy">
                    <a href="#">
                        <figure><img src="assets/img/rutina/cuerpo/pesado.webp" alt="Cuerpo pesado"></figure>
                        <h3>Pesado</h3>
                    </a>
                </article>
            </div>
        </article>

        <article class="routine-goal-section">
            <h1>Elige tu meta</h1>
            <div class="routine-grid routine-grid-3">
                <article class="routine-item routine-goal-weight-loss">
                    <a href="#">
                        <figure><img src="assets/img/rutina/meta/perder-peso.webp" alt="Perder peso"></figure>
                        <h3>Perder peso</h3>
                    </a>
                </article>
                <article class="routine-item routine-goal-muscle-gain">
                    <a href="#">
                        <figure><img src="assets/img/rutina/meta/ganar-musculo.webp" alt="Ganar músculo"></figure>
                        <h3>Ganar músculo</h3>
                    </a>
                </article>
                <article class="routine-item routine-goal-body-definition">
                    <a href="#">
                        <figure><img src="assets/img/rutina/meta/definir-cuerpo.webp" alt="Definir el cuerpo"></figure>
                        <h3>Definir el cuerpo</h3>
                    </a>
                </article>
            </div>
        </article>

        <article class="routine-result"
            data-user-id="<?= isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : '' ?>"
            data-auto-age="<?= htmlspecialchars($autoAge) ?>">
        </article>

    </main>

    <?php include 'footer.php'; ?>
    <script src="assets/js/rutina.js"></script>
</body>

</html>