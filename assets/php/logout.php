<?php
/* Author: Vsevolod Zyabkin */
session_start();

// Destruimos la sesión actual y todos sus datos
$_SESSION = [];
session_regenerate_id(true);
session_destroy();
// Redirigimos al usuario a la página de login
header("Location: ../../login.php");
exit; // Aseguramos que no se ejecute más código después de la redirección
?>