<?php
session_start();
include "db.php";

if (isset($_SESSION["usuario"])) {
    header("Location: products.php");
}

if ($_POST) {
    $usuario = $_POST["usuario"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM usuarios WHERE usuario='$usuario' AND password='$password'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows == 1) {
        $_SESSION["usuario"] = $usuario;
        header("Location: products.php");
    } else {
        echo "Usuario o contraseña incorrectos";
    }
}
?>

<form method="POST">
    <h2>Login</h2>
    <input type="text" name="usuario" placeholder="Usuario" required>
    <br><br>
    <input type="password" name="password" placeholder="Contraseña" required>
    <br><br>
    <button type="submit">Ingresar</button>
</form>