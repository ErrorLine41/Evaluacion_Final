<?php
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nombre = $_POST["nombre"];
  $email = $_POST["email"];
  $contrasena = password_hash($_POST["contrasena"], PASSWORD_DEFAULT);

  $sql = "INSERT INTO usuarios (nombre, email, contrasena) VALUES ('$nombre','$email','$contrasena')";
  if ($conn->query($sql) === TRUE) {
    echo "Usuario registrado correctamente.";
  } else {
    echo "Error: " . $conn->error;
  }
}
?>
