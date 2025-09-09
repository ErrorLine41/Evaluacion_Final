<?php
session_start();
require_once __DIR__ . "/conexion.php";

if($_SERVER["REQUEST_METHOD"]=="POST") {
    $email = $_POST["email"];
    $contrasena = $_POST["contrasena"];

    if(empty($email) || empty($contrasena)) {
        $error = "¡Faltan valores en el formulario!";
    } else {
        $sql = "SELECT * FROM usuarios WHERE email=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $res = $stmt->get_result();

        if($res->num_rows==1) {
            $usuario = $res->fetch_assoc();
            if(password_verify($contrasena,$usuario["contrasena"])) {
                $_SESSION["usuario_id"] = $usuario["id"];
                $_SESSION["usuario_nombre"] = $usuario["nombre"];
                header("Location: ../index.php?login=ok");
                exit;
            } else {
                $error = "Contraseña incorrecta";
            }
        } else {
            $error = "Usuario no encontrado";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
<h2>Iniciar sesión</h2>
<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
<form method="POST" action="">
<div class="mb-3">
<input type="email" name="email" placeholder="Correo" class="form-control" required>
</div>
<div class="mb-3">
<input type="password" name="contrasena" placeholder="Contraseña" class="form-control" required>
</div>
<button type="submit" class="btn btn-primary">Iniciar sesión</button>
</form>
</body>
</html>
