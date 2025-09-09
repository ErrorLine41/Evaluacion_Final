<?php
require_once "conexion.php";


$sql1 = "SELECT u.nombre, SUM(c.monto_total) AS total
         FROM carrito c
         JOIN usuarios u ON c.id_usuario = u.id
         GROUP BY u.nombre";
$res1 = $conn->query($sql1);


$sql2 = "SELECT l.titulo, SUM(c.cantidad) AS vendidos
         FROM carrito c
         JOIN libros l ON c.id_libro = l.id
         GROUP BY l.titulo
         ORDER BY vendidos DESC
         LIMIT 5";
$res2 = $conn->query($sql2);
?>
