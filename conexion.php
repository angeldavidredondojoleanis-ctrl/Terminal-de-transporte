<?php
$conexion = new mysqli("localhost", "root", "angel0406", "terminal");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
