<?php
require_once 'assets/php/connection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['user_id'];

$sql = "SELECT correo FROM usuarios WHERE id_usuario = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $email = $user['correo'];
    } else {
        exit();
    }
    $stmt->close();
} else {
    exit();
}
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('changepw.title') ?></title>

    <meta name="description" content="<?= t('changepw.meta_desc') ?>">
    <meta name="robots" content="noindex, follow">
    <meta name="author" content="Vsevolod Zyabkin">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('changepw.title') ?>">
    <meta property="og:description" content="<?= t('changepw.meta_desc') ?>">
    <meta property="og:image" content="assets/img/favicon.ico">

    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/changepassword.css?v=3">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <h1><?= t('changepw.h1') ?></h1>
        <article>
            <section>
                <form action="assets/php/changepassword.php" method="POST" id="changePasswordForm">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <label for="correo"><?= t('changepw.email') ?></label>
                    <input type="email" id="correo" name="correo" value="<?php echo htmlspecialchars($email); ?>" readonly required>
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
    </main>

    <?php include 'footer.php'; ?>

    <script src="assets/js/passwordcheck.js"></script>
    <script src="assets/js/codigocheck.js"></script>
    <script src="assets/js/generarcodigo.js"></script>
    <script src="assets/js/showpassword.js"></script>
</body>

</html>
