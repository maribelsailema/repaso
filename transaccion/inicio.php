<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Inicio - Banco</title>
</head>
<body>

<h2>Bienvenido <?= $_SESSION["usuario"]["nombre"] ?></h2>

<ul>
    <li><a href="registrar_cliente.php">Registrar cliente y crear cuenta</a></li>
    <li><a href="transacciones.php">Depósitos y retiros</a></li>
    <li><a href="consulta.php">Consulta por cédula</a></li>
    <li><a href="logout.php">Cerrar sesión</a></li>
</ul>

</body>
</html>
