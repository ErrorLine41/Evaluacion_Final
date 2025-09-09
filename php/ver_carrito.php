<?php
session_start();
require_once __DIR__ . "/conexion.php";

if(!isset($_SESSION["usuario_id"])) die("Debes iniciar sesión.");
$id_usuario = $_SESSION["usuario_id"];

if($_SERVER["REQUEST_METHOD"]=="POST") {
    if(isset($_POST["eliminar"])) {
        $id_carrito = (int)$_POST["eliminar"];
        $conn->query("DELETE FROM carrito WHERE id=$id_carrito AND id_usuario=$id_usuario");
    }
    if(isset($_POST["cantidad"])) {
        foreach($_POST["cantidad"] as $id_carrito=>$cant) {
            $id_carrito = (int)$id_carrito;
            $cant = (int)$cant;
            $res = $conn->query("SELECT l.precio FROM carrito c JOIN libros l ON c.id_libro=l.id WHERE c.id=$id_carrito AND c.id_usuario=$id_usuario");
            $precio = $res->fetch_assoc()["precio"];
            $monto_total = $precio * $cant;
            $conn->query("UPDATE carrito SET cantidad=$cant, monto_total=$monto_total WHERE id=$id_carrito AND id_usuario=$id_usuario");
        }
    }
}

$res = $conn->query("SELECT c.id,l.titulo,c.cantidad,c.monto_total FROM carrito c JOIN libros l ON c.id_libro=l.id WHERE c.id_usuario=$id_usuario");
?>

<h2>Mi Carrito</h2>
<form method="POST" action="">
<table border="1">
<tr><th>Título</th><th>Cantidad</th><th>Total</th><th>Acción</th></tr>
<?php while($fila=$res->fetch_assoc()): ?>
<tr>
<td><?= $fila["titulo"] ?></td>
<td><input type="number" name="cantidad[<?= $fila["id"] ?>]" value="<?= $fila["cantidad"] ?>" min="1"></td>
<td><?= $fila["monto_total"] ?></td>
<td><button type="submit" name="eliminar" value="<?= $fila["id"] ?>">Eliminar</button></td>
</tr>
<?php endwhile; ?>
</table>
<button type="submit">Actualizar cantidades</button>
</form>
<a href="checkout.php">Finalizar compra</a>
