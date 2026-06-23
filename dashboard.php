<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Dashboard | NutryPet</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-success">

<div class="container">

<a class="navbar-brand">

🐾 NutryPet Services

</a>

<div>

<span class="text-white">

Bienvenido:
<strong><?php echo $_SESSION['nombre']; ?></strong>

</span>

<a href="logout.php" class="btn btn-light ms-3">

Cerrar Sesión

</a>

</div>

</div>

</nav>

<div class="container mt-5">

<h2 class="mb-4">

Panel Principal

</h2>

<div class="row">

<div class="col-md-4">

<div class="card">

<div class="card-body text-center">

<h1>🐶</h1>

<h4>Mascotas</h4>

<a href="mascotas/listar.php" class="btn btn-success">

Ingresar

</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card">

<div class="card-body text-center">

<h1>🛁</h1>

<h4>Servicios</h4>

<a href="servicios/listar.php" class="btn btn-success">

Ingresar

</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card">

<div class="card-body text-center">

<h1>📅</h1>

<h4>Citas</h4>

<a href="citas/listar.php" class="btn btn-success">

Ingresar

</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>