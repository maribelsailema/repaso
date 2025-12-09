<?php
session_start();
require "conexion.php";

if (isset($_SESSION['usuario'])) {
    header("Location: inicio.php");
    exit;
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST["usuario"] ?? "");
    $contrasena = trim($_POST["contrasena"] ?? "");

    if ($usuario === "" || $contrasena === "") {
        $mensaje = "Ingrese usuario y contraseña.";
    } else {
        $consulta = $conexion->prepare("SELECT id, contrasena FROM usuarios WHERE usuario = ?");
        $consulta->bind_param('s', $usuario);
        $consulta->execute();
        $consulta->bind_result($id, $pw);
        if ($consulta->fetch()) {
            if ($contrasena === $pw) {
                $_SESSION["usuario"] = ["id" => $id, "nombre" => $usuario];
                header("Location: inicio.php");
                exit;
            } else {
                $mensaje = "Usuario o contraseña incorrectos.";
            }
        } else {
            $mensaje = "Usuario o contraseña incorrectos.";
        }
        $consulta->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Login - Banco Demo</title>
</head>
<body>
<h2>Ingreso al sistema</h2>

<?php if($mensaje): ?>
<p style="color:red;"><?= $mensaje ?></p>
<?php endif; ?>

<form method="post">
    Usuario: <input type="text" name="usuario" required><br><br>
    Contraseña: <input type="password" name="contrasena" required><br><br>
    <button type="submit">Ingresar</button>
</form>
</body>
</html>
