<?php
/* Author: Vsevolod Zyabkin */
session_start();

// Guardamos el idioma actual en una cookie para que se mantenga después de cerrar sesión
if (!empty($_SESSION['lang'])) {
    setcookie('lang', $_SESSION['lang'], time() + 60 * 60 * 24 * 365, '/', '', false, true);
}

// Destruimos la sesión actual y todos sus datos
$_SESSION = [];
session_regenerate_id(true);
session_destroy();
// Redirigimos al usuario a la página de login
header("Location: ../../login.php");
exit; // Aseguramos que no se ejecute más código después de la redirección
?>