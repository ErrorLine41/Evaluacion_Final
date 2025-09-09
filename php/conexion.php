<?php
$host = "localhost";
$usuario = "root";
$password = "";
$db = "libreria";

$conn = new mysqli($host, $usuario, $password, $db);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
