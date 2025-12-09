<?php

$conexion = new mysqli("localhost", "root", "", "banco_demo");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
