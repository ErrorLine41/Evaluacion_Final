<?php
session_start();
require_once __DIR__ . "/conexion.php";

if(!isset($_SESSION["usuario_id"])) die("Debes iniciar sesión.");
$id_usuario = $_SESSION["usuario_id"];

$conn->query("DELETE FROM carrito WHERE id_usuario=$id_usuario");

$nombre_usuario = isset($_SESSION["usuario_nombre"]) ? $_SESSION["usuario_nombre"] : "usuario";
echo "<p>Compra finalizada correctamente. Gracias, $nombre_usuario!</p>";
echo "<a href='../index.php'>Volver al inicio</a>";
?>
