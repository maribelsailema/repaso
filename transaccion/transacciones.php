<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
require "conexion.php";

$cuentas = $conexion->query("
    SELECT cuentas.id, numero_cuenta, saldo, clientes.nombre, clientes.cedula
    FROM cuentas 
    JOIN clientes ON clientes.id = cuentas.id_cliente
");
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Transacciones</title></head>
<body>

<h2>Depósitos y Retiros</h2>

<form method="post" action="procesar_transaccion.php">
    Cuenta:
    <select name="id_cuenta" required>
        <option value="">Seleccione</option>
        <?php while($c = $cuentas->fetch_assoc()): ?>
        <option value="<?= $c['id'] ?>">
            <?= $c['numero_cuenta'] ?> - <?= $c["nombre"] ?> (Saldo: <?= $c["saldo"] ?>)
        </option>
        <?php endwhile; ?>
    </select><br><br>

    Tipo:
    <select name="tipo" required>
        <option value="deposito">Depósito</option>
        <option value="retiro">Retiro</option>
    </select><br><br>

    Monto:
    <input type="number" step="0.01" min="0.01" name="monto" required><br><br>

    <button type="submit">Procesar</button>
</form>

<a href="inicio.php">Volver</a>

</body>
</html>
