<?php
session_start();
require_once __DIR__ . "/php/conexion.php";

$mensaje_login = "";
if(isset($_GET['login']) && $_GET['login']=='ok' && isset($_SESSION['usuario_nombre'])) {
    $mensaje_login = "¡Has iniciado sesión correctamente, ".$_SESSION['usuario_nombre']."!";
}

$res_libros = $conn->query("SELECT * FROM libros");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Librería en Línea</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<header class="bg-primary text-white p-3">
<h1>Librería en Línea</h1>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
<div class="container-fluid">
    <a class="navbar-brand" href="index.php">Inicio</a>
    <ul class="navbar-nav me-auto">
    <?php if(isset($_SESSION['usuario_id'])): ?>
        <li class="nav-item"><a class="nav-link" href="php/ver_carrito.php">Mi Carrito</a></li>
        <li class="nav-item"><a class="nav-link" href="php/cerrar_sesion.php">Cerrar sesión</a></li>
    <?php else: ?>
        <li class="nav-item"><a class="nav-link" href="php/iniciar_sesion.php">Iniciar sesión</a></li>
    <?php endif; ?>
    </ul>
</div>
</nav>
<?php if($mensaje_login): ?>
<div class="alert alert-success mt-2"><?= $mensaje_login ?></div>
<?php endif; ?>
</header>

<main class="container mt-4">
<h2>Libros Disponibles</h2>
<div class="row row-cols-1 row-cols-md-3 g-4">
<?php while($libro = $res_libros->fetch_assoc()): ?>
<div class="col">
<div class="card h-100">
<div class="card-body">
<h5 class="card-title"><?= $libro["titulo"] ?></h5>
<p class="card-text">Autor: <?= $libro["autor"] ?></p>
<p class="card-text">Precio: $<?= $libro["precio"] ?></p>
<?php if(isset($_SESSION['usuario_id'])): ?>
<form method="POST" action="php/agregar_carrito.php" class="d-flex">
<input type="hidden" name="id_libro" value="<?= $libro["id"] ?>">
<input type="number" name="cantidad" value="1" min="1" class="form-control me-2" style="width:80px;">
<button type="submit" class="btn btn-success">Agregar al carrito</button>
</form>
<?php else: ?>
<p class="text-muted">Debes iniciar sesión para comprar.</p>
<?php endif; ?>
</div>
</div>
</div>
<?php endwhile; ?>
</div>
</main>

<footer class="bg-light text-center text-muted p-3 mt-4">
&copy; <?= date("Y") ?> Librería en Línea
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
