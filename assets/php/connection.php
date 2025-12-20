<?php
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$basedatos = "javafit";
$enlace = mysqli_connect($servidor, $usuario, $contrasena);

mysqli_select_db($enlace, $basedatos);
?>