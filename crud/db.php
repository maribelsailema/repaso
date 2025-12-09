<?php
$conexion = new mysqli("localhost", "root", "", "ejemplo_app");
if ($conexion->connect_error) {
    die("Error de conexión");
}
?>