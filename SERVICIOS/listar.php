<?php
include("../conexion.php");

$consulta = $conexion->query("SELECT * FROM servicios");
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Lista de Servicios</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Lista de Servicios</h2>

<a href="registrar.php" class="btn btn-primary mb-3">
Nuevo Servicio
</a>

<table class="table table-bordered">

<tr>

<th>ID</th>
<th>Nombre</th>
<th>Descripción</th>
<th>Precio</th>
<th>Acciones</th>

</tr>

<?php while($fila = $consulta->fetch_assoc()){ ?>

<tr>

<td><?= $fila['id']; ?></td>

<td><?= $fila['nombre']; ?></td>

<td><?= $fila['descripcion']; ?></td>

<td>$ <?= $fila['precio']; ?></td>

<td>

<a href="editar.php?id=<?= $fila['id']; ?>" class="btn btn-warning btn-sm">
Editar
</a>

<a href="eliminar.php?id=<?= $fila['id']; ?>" class="btn btn-danger btn-sm">
Eliminar
</a>

</td>

</tr>

<?php } ?>

</table>

<a href="../dashboard.php" class="btn btn-secondary">
Volver al Dashboard
</a>

</div>

</body>

</html>