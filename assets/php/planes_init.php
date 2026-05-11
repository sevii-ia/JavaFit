<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/connection.php';
$conn = appDbConnection();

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
$stripeConfigured = trim((string) ($_ENV['STRIPE_SECRET_KEY'] ?? getenv('STRIPE_SECRET_KEY') ?: '')) !== '';

$planMeta = [
    1 => [
        'badge' => t('plans.basic.badge'),
        'featured' => false,
        'popular' => false,
        'features' => [t('plans.basic.f1'), t('plans.basic.f2'), t('plans.basic.f3'), t('plans.basic.f4')],
    ],
    2 => [
        'badge' => t('plans.pro.badge'),
        'featured' => true,
        'popular' => true,
        'features' => [t('plans.pro.f1'), t('plans.pro.f2'), t('plans.pro.f3'), t('plans.pro.f4')],
    ],
    3 => [
        'badge' => t('plans.elite.badge'),
        'featured' => false,
        'popular' => false,
        'features' => [t('plans.elite.f1'), t('plans.elite.f2'), t('plans.elite.f3'), t('plans.elite.f4'), t('plans.elite.f5')],
    ],
];

foreach ($planes as &$plan) {
    $plan['checkout_available'] = $stripeConfigured && !empty($plan['stripe_price_id'] ?? '');
}
unset($plan);
