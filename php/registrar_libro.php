<?php
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $titulo = $_POST["titulo"];
  $autor = $_POST["autor"];
  $precio = $_POST["precio"];
  $cantidad = $_POST["cantidad"];

  $sql = "INSERT INTO libros (titulo, autor, precio, cantidad) VALUES ('$titulo','$autor',$precio,$cantidad)";
  if ($conn->query($sql) === TRUE) {
    echo "Libro registrado correctamente.";
  } else {
    echo "Error: " . $conn->error;
  }
}
?>
