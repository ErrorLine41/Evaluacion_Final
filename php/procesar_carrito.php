<?php
session_start();
require_once "conexion.php";

$id_usuario = $_SESSION["usuario_id"];


if(isset($_POST["eliminar"])) {
    $id_carrito = (int)$_POST["eliminar"];
    $sql = "DELETE FROM carrito WHERE id=$id_carrito AND id_usuario=$id_usuario";
    $conn->query($sql);
    header("Location: ../ver_carrito.php");
    exit;
}

if(isset($_POST["actualizar"]) && isset($_POST["cantidad"])) {
    foreach($_POST["cantidad"] as $id_carrito => $cant) {
        $id_carrito = (int)$id_carrito;
        $cant = (int)$cant;

        $sqlPrecio = "SELECT l.precio FROM carrito c JOIN libros l ON c.id_libro = l.id WHERE c.id=$id_carrito AND c.id_usuario=$id_usuario";
        $res = $conn->query($sqlPrecio);
        $precio = $res->fetch_assoc()["precio"];

        $monto_total = $precio * $cant;
        $sqlUpdate = "UPDATE carrito SET cantidad=$cant, monto_total=$monto_total WHERE id=$id_carrito AND id_usuario=$id_usuario";
        $conn->query($sqlUpdate);
    }
    header("Location: ../ver_carrito.php");
    exit;
}

if(isset($_POST["finalizar"])) {
    $sql = "DELETE FROM carrito WHERE id_usuario=$id_usuario";
    $conn->query($sql);
    echo "Compra realizada con éxito.";
}
?>
