<?php
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$basedatos = "javafit";

// Crear la conexión
$conn = new mysqli($servidor, $usuario, $contrasena, $basedatos);

// Verificar la conexión
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>