<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
require "conexion.php";

$id_cuenta = intval($_POST["id_cuenta"] ?? 0);
$tipo = $_POST["tipo"] ?? "";
$monto = floatval($_POST["monto"] ?? 0);

if ($id_cuenta <= 0 || $monto <= 0 || ($tipo !== "deposito" && $tipo !== "retiro")) {
    die("Datos incorrectos. <a href='transacciones.php'>Volver</a>");
}

$conexion->begin_transaction();

try {
    // Bloqueo de la cuenta para evitar inconsistencias
    $consulta = $conexion->prepare("SELECT saldo FROM cuentas WHERE id = ? FOR UPDATE");
    $consulta->bind_param("i", $id_cuenta);
    $consulta->execute();
    $consulta->bind_result($saldo);
    if (!$consulta->fetch()) throw new Exception("Cuenta no encontrada.");
    $consulta->close();

    if ($tipo === "retiro" && $saldo < $monto) {
        throw new Exception("Saldo insuficiente para realizar el retiro.");
    }

    // Nuevo saldo
    $nuevoSaldo = ($tipo === "deposito") ? $saldo + $monto : $saldo - $monto;

    // Insertar transacción
    $ins = $conexion->prepare("INSERT INTO transacciones (id_cuenta, tipo, monto) VALUES (?, ?, ?)");
    $ins->bind_param("isd", $id_cuenta, $tipo, $monto);
    $ins->execute();
    $ins->close();

    // Actualizar saldo
    $upd = $conexion->prepare("UPDATE cuentas SET saldo = ? WHERE id = ?");
    $upd->bind_param("di", $nuevoSaldo, $id_cuenta);
    $upd->execute();
    $upd->close();

    $conexion->commit();

    header("Location: transacciones.php");
} 
catch (Exception $e) {
    $conexion->rollback();
    die("Error: " . $e->getMessage() . " <a href='transacciones.php'>Volver</a>");
}
