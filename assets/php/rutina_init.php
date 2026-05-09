<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/connection.php';
$conn = appDbConnection();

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
