<?php
require_once 'assets/php/connection.php';

// Cargar todos los planes
$planes = [];
$res = $conn->query("SELECT * FROM planes ORDER BY precio ASC");
if ($res) {
    while ($row = $res->fetch_assoc())
        $planes[] = $row;
}

$currentPlanId = $_SESSION['id_plan'] ?? null;
$currentPlanNom = $_SESSION['plan_nombre'] ?? null;
$isLoggedIn = isset($_SESSION['user_id']);

$success = isset($_GET['success']);
$error = $_GET['error'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planes - JavaFit</title>

    <meta name="description" content="Descubre los planes de suscripción de JavaFit y elige la opción perfecta para acceder a rutinas personalizadas, seguimiento de progreso y funciones premium.">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Israel Fernandez, Alejandro Manresa, Hector Giner">

    <meta property="og:type" content="website">
    <meta property="og:title" content="Planes - JavaFit">
    <meta property="og:description" content="Descubre los planes de suscripción de JavaFit y elige la opción perfecta para acceder a rutinas personalizadas, seguimiento de progreso y funciones premium.">
    <meta property="og:image" content="assets/img/favicon.ico">
    <meta property="og:locale" content="es_ES">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/planes.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="plans-header">
            <h1>Elige tu plan</h1>
            <p>Accede a rutinas personalizadas y ejercicios. Sin contratos, cancela cuando quieras.</p>

            <?php if ($success): ?>
                <div class="plans-notice plans-notice--ok">
                    Plan actualizado correctamente. ¡Bienvenido a <?= htmlspecialchars($currentPlanNom ?? '') ?>!
                </div>
            <?php elseif ($error): ?>
                <div class="plans-notice plans-notice--err">
                    Error al procesar el plan. Inténtalo de nuevo.
                </div>
            <?php endif; ?>

            <?php if ($currentPlanNom): ?>
                <p class="plans-current-badge">
                    Plan activo: <strong><?= htmlspecialchars($currentPlanNom) ?></strong>
                <form method="POST" action="assets/php/cancelar_plan.php" style="display:inline;"
                    onsubmit="return confirm('¿Seguro que quieres cancelar tu suscripción?');">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <button type="submit" class="plans-cancel-btn">Cancelar suscripción</button>
                </form>
                </p>
            <?php endif; ?>
        </div>

        <div class="plans-grid">
            <?php
            // Definir metadatos de planes para mostrar características y etiquetas
            $planMeta = [
            1 => [  // Básico
                'badge' => 'Básico',
                'featured' => false,
                'popular' => false,
                'features' => [
                    'Generador de rutinas personalizado',
                    'Hasta 3 rutinas guardadas',
                    'Acceso a 5 categorías de ejercicios',
                    'Seguimiento de peso y altura',
                ],
            ],
            2 => [  // Pro
                'badge' => 'Pro',
                'featured' => true,
                'popular' => true,
                'features' => [
                    'Todo lo del plan Básico',
                    'Rutinas guardadas ilimitadas',
                    'Acceso completo a todos los ejercicios',
                    'Historial de progreso completo',
                ],
            ],
            3 => [  // Élite
                'badge' => 'Élite',
                'featured' => false,
                'popular' => false,
                'features' => [
                    'Todo lo del plan Pro',
                    'Actualización semanal de rutinas',
                    'Soporte prioritario',
                    'Acceso anticipado a nuevas funciones',
                    'Newsletter con consejos exclusivos',
                ],
            ],
        ];

            foreach ($planes as $plan):
                $meta = $planMeta[(int)$plan['id_plan']] ?? ['badge' => $plan['nombre'], 'featured' => false, 'popular' => false, 'features' => []];
                $isActive = $currentPlanId !== null && (int) $plan['id_plan'] === $currentPlanId;
                $precio = number_format((float) $plan['precio'], 0, ',', '.');
                ?>
                <article
                    class="plan-card <?= $meta['featured'] ? 'plan-featured' : '' ?> <?= $isActive ? 'plan-active' : '' ?>">
                    <?php if ($meta['popular']): ?>
                        <div class="plan-popular">Más popular</div>
                    <?php endif; ?>

                    <?php if ($isActive): ?>
                        <div class="plan-active-pill">Plan actual</div>
                    <?php endif; ?>

                    <div class="plan-top">
                        <span class="plan-badge"><?= htmlspecialchars($meta['badge']) ?></span>
                        <div class="plan-price">
                            <span class="plan-amount">€<?= $precio ?></span>
                            <span class="plan-period">/mes</span>
                        </div>
                        <p class="plan-duration">Sin permanencia · cancela cuando quieras</p>
                    </div>

                    <ul class="plan-features">
                        <?php foreach ($meta['features'] as $feat): ?>
                            <li><?= htmlspecialchars($feat) ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <?php if ($isActive): ?>
                        <button class="plan-btn plan-btn--active" disabled>Plan actual</button>
                    <?php elseif ($isLoggedIn): ?>
                        <form method="POST" action="assets/php/suscribirse.php">
                            <input type="hidden" name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                            <input type="hidden" name="id_plan" value="<?= (int) $plan['id_plan'] ?>">
                            <button type="submit" class="plan-btn">
                                <?= $currentPlanNom ? 'Cambiar a ' . htmlspecialchars($meta['badge']) : 'Seleccionar' ?>
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="login.php" class="plan-btn plan-btn--login">Iniciar sesión</a>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="plans-free-note">
            <p>Sin suscripción puedes explorar la aplicación con acceso limitado: 3 categorías de ejercicios gratuitas
                (Abdomen, Bíceps, Gemelos) y el generador de rutinas sin guardado.</p>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>