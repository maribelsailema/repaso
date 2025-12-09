<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
require "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cedula = trim($_POST["cedula"] ?? "");
    $nombre = trim($_POST["nombre"] ?? "");

    if ($cedula === "" || $nombre === "") {
        $mensaje = "Todos los campos son obligatorios.";
    } else {
        $insertar = $conexion->prepare("INSERT INTO clientes (cedula, nombre) VALUES (?, ?)");
        $insertar->bind_param("ss", $cedula, $nombre);

        if ($insertar->execute()) {
            $id_cliente = $insertar->insert_id;

            // Crear número de cuenta
            $numero = "CTA" . time();

            $insCuenta = $conexion->prepare("INSERT INTO cuentas (id_cliente, numero_cuenta, saldo) VALUES (?, ?, 0)");
            $insCuenta->bind_param("is", $id_cliente, $numero);
            $insCuenta->execute();
            $insCuenta->close();

            $mensaje = "Cliente registrado. Número de cuenta generado: $numero";
        } else {
            $mensaje = "Error al registrar: " . $conexion->error;
        }

        $insertar->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Registrar Cliente</title></head>
<body>

<h2>Registrar Cliente</h2>

<p><?= $mensaje ?></p>

<form method="post">
    Cédula: <input type="text" name="cedula" required><br><br>
    Nombre: <input type="text" name="nombre" required><br><br>
    <button type="submit">Registrar</button>
</form>

<a href="inicio.php">Volver</a>

</body>
</html>
