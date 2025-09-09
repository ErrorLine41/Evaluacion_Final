<?php
session_start();
require_once __DIR__ . "/conexion.php";

if(!isset($_SESSION["usuario_id"])) die("Debes iniciar sesión.");

$id_usuario = $_SESSION["usuario_id"];
$id_libro = (int)$_POST["id_libro"];
$cantidad = (int)$_POST["cantidad"];

$res_libro = $conn->query("SELECT precio FROM libros WHERE id=$id_libro");
$precio = $res_libro->fetch_assoc()["precio"];
$monto_total = $precio * $cantidad;

$res_check = $conn->query("SELECT id,cantidad FROM carrito WHERE id_usuario=$id_usuario AND id_libro=$id_libro");
if($res_check->num_rows>0) {
    $fila = $res_check->fetch_assoc();
    $nueva_cantidad = $fila["cantidad"] + $cantidad;
    $nuevo_total = $precio * $nueva_cantidad;
    $conn->query("UPDATE carrito SET cantidad=$nueva_cantidad, monto_total=$nuevo_total WHERE id=".$fila["id"]);
} else {
    $conn->query("INSERT INTO carrito (id_usuario,id_libro,cantidad,monto_total) VALUES ($id_usuario,$id_libro,$cantidad,$monto_total)");
}

header("Location: ver_carrito.php");
exit;
?>
