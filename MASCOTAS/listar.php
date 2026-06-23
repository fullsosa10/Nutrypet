<?php
include("../conexion.php");

$consulta = $conexion->query("SELECT * FROM mascotas");
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Mascotas</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Lista de Mascotas</h2>

<a href="registrar.php" class="btn btn-primary mb-3">

Nueva Mascota

</a>

<table class="table table-bordered">

<tr>

<th>ID</th>
<th>Nombre</th>
<th>Especie</th>
<th>Raza</th>
<th>Edad</th>
<th>Propietario</th>
<th>Acciones</th>

</tr>

<?php while($fila = $consulta->fetch_assoc()){ ?>

<tr>

<td><?= $fila['id']; ?></td>

<td><?= $fila['nombre']; ?></td>

<td><?= $fila['especie']; ?></td>

<td><?= $fila['raza']; ?></td>

<td><?= $fila['edad']; ?></td>

<td><?= $fila['propietario']; ?></td>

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