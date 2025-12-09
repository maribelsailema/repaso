<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
require "conexion.php";

$resultado = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cedula = trim($_POST["cedula"] ?? "");

    $consulta = $conexion->prepare("SELECT id, nombre FROM clientes WHERE cedula = ?");
    $consulta->bind_param("s", $cedula);
    $consulta->execute();
    $consulta->bind_result($id_cliente, $nombre);
    
    if ($consulta->fetch()) {
        $resultado = ["nombre" => $nombre, "cedula" => $cedula, "cuentas" => []];
    }
    $consulta->close();

    if ($resultado) {
        // Obtener cuentas
        $cuentas = $conexion->prepare("SELECT id, numero_cuenta, saldo FROM cuentas WHERE id_cliente = ?");
        $cuentas->bind_param("i", $id_cliente);
        $cuentas->execute();
        $resCuentas = $cuentas->get_result();

        while ($cuenta = $resCuentas->fetch_assoc()) {
            $idCuenta = $cuenta["id"];

            // transacciones de esa cuenta
            $tran = $conexion->prepare("SELECT tipo, monto, fecha FROM transacciones WHERE id_cuenta = ? ORDER BY fecha DESC");
            $tran->bind_param("i", $idCuenta);
            $tran->execute();
            $resTran = $tran->get_result();

            $lista = [];
            while ($fila = $resTran->fetch_assoc()) {
                $lista[] = $fila;
            }
            $tran->close();

            $cuenta["transacciones"] = $lista;
            $resultado["cuentas"][] = $cuenta;
        }
        $cuentas->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Consulta por Cédula</title></head>
<body>

<h2>Consulta de Cliente</h2>

<form method="post">
    Cédula:
    <input type="text" name="cedula" required>
    <button type="submit">Buscar</button>
</form>

<?php if ($resultado === null): ?>
<!-- nada todavía -->
<?php elseif ($resultado === false): ?>
<p>No se encontró cliente con esa cédula.</p>
<?php else: ?>
<h3>Cliente: <?= $resultado["nombre"] ?> — Cédula: <?= $resultado["cedula"] ?></h3>

<?php foreach ($resultado["cuentas"] as $cuenta): ?>
    <h4>Cuenta: <?= $cuenta["numero_cuenta"] ?> — Saldo: <?= $cuenta["saldo"] ?></h4>
    <table border="1" cellpadding="5">
        <tr>
            <th>Tipo</th>
            <th>Monto</th>
            <th>Fecha</th>
        </tr>
        <?php if (count($cuenta["transacciones"]) === 0): ?>
            <tr><td colspan="3">Sin transacciones</td></tr>
        <?php else: ?>
            <?php foreach ($cuenta["transacciones"] as $t): ?>
            <tr>
                <td><?= $t["tipo"] ?></td>
                <td><?= $t["monto"] ?></td>
                <td><?= $t["fecha"] ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
<?php endforeach; ?>
<?php endif; ?>

<a href="inicio.php">Volver</a>

</body>
</html>
