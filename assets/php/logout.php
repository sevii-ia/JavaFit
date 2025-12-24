<?php
// Iniciamos la sesión
session_start();

// Destruimos la sesión actual y todos sus datos
session_destroy();
// Redirigimos al usuario a la página de login
header("Location: ../../login.php");
exit; // Aseguramos que no se ejecute más código después de la redirección
?>