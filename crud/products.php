<?php
session_start();
include "db.php";

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
}
?>

<h2>Bienvenido <?= $_SESSION["usuario"] ?></h2>
<a href="logout.php">Cerrar sesión</a>

<hr>

<!-- FORMULARIO -->
<form method="POST">
    <input type="text" name="nombre" placeholder="Producto" required></br></br>
    <input type="text" name="descripcion" placeholder="Descripción"></br></br>
    <input type="number" name="cantidad" placeholder="Cantidad" required></br></br>
    <input type="number" step="0.01" name="precio" placeholder="Precio"></br></br>
    <button type="submit" name="guardar">Guardar</button>
</form>

<hr>

<!-- INSERTAR O SUMAR -->
<?php
if (isset($_POST["guardar"])) {
    $nombre = $_POST["nombre"];
    $descripcion = $_POST["descripcion"];
    $cantidad = $_POST["cantidad"];
    $precio = $_POST["precio"];

    $buscar = $conexion->query("SELECT * FROM productos WHERE nombre='$nombre'");

    if ($buscar->num_rows == 1) {
        $fila = $buscar->fetch_assoc();
        $nuevaCantidad = $fila["cantidad"] + $cantidad;
        $conexion->query("UPDATE productos SET cantidad=$nuevaCantidad WHERE nombre='$nombre'");
        echo "Cantidad actualizada";
    } else {
        $conexion->query("INSERT INTO productos (nombre, descripcion, cantidad, precio)
        VALUES ('$nombre','$descripcion','$cantidad','$precio')");
        echo "Producto guardado";
    }
}
?>

<hr>

<!-- BUSCAR -->
<form method="GET">
    <input type="text" name="buscar" placeholder="Buscar">
    <button type="submit">Buscar</button>
</form>

<hr>

<!-- LISTADO -->
<table>
<tr>
  <th>Nombre</th>
  <th>Descripción</th>
  <th>Cantidad</th>
  <th>Precio</th>
  <th>Acciones</th>
</tr>

<?php
$buscar = $_GET["buscar"] ?? "";
$datos = $conexion->query("SELECT * FROM productos WHERE nombre LIKE '%$buscar%'");

while($fila = $datos->fetch_assoc()) {
?>
<tr>
  <form method="POST">
    <td><input type="text" name="nombre" value="<?= $fila['nombre'] ?>"></td>
    <td><input type="text" name="descripcion" value="<?= $fila['descripcion'] ?>"></td>
    <td><input type="number" name="cantidad" value="<?= $fila['cantidad'] ?>"></td>
    <td><input type="number" step="0.01" name="precio" value="<?= $fila['precio'] ?>"></td>
    <td>
      <input type="hidden" name="id" value="<?= $fila['id'] ?>">
      <button name="editar">Editar</button>
      <button name="eliminar">Eliminar</button>
    </td>
  </form>
</tr>
<?php } ?>
</table>

<?php
// EDITAR
if (isset($_POST["editar"])) {
    $id = $_POST["id"];
    $nombre = $_POST["nombre"];
    $descripcion = $_POST["descripcion"];
    $cantidad = $_POST["cantidad"];
    $precio = $_POST["precio"];

    $conexion->query("UPDATE productos SET 
    nombre='$nombre', descripcion='$descripcion', cantidad='$cantidad', precio='$precio'
    WHERE id=$id");

    header("Location: products.php");
}

// ELIMINAR
if (isset($_POST["eliminar"])) {
    $id = $_POST["id"];
    $conexion->query("DELETE FROM productos WHERE id=$id");
    header("Location: products.php");
}
?>