<?php
include("../conexion.php");

$consulta = $conexion->query("SELECT * FROM citas");
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Lista de Citas</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Lista de Citas</h2>

<a href="registrar.php" class="btn btn-primary mb-3">
Nueva Cita
</a>

<table class="table table-bordered table-hover">

<thead class="table-success">

<tr>

<th>ID</th>
<th>Cliente</th>
<th>Mascota</th>
<th>Servicio</th>
<th>Fecha</th>
<th>Acciones</th>

</tr>

</thead>

<tbody>

<?php while($fila = $consulta->fetch_assoc()){ ?>

<tr>

<td><?= $fila['id']; ?></td>

<td><?= $fila['cliente']; ?></td>

<td><?= $fila['mascota']; ?></td>

<td><?= $fila['servicio']; ?></td>

<td><?= $fila['fecha']; ?></td>

<td>

<a href="editar.php?id=<?= $fila['id']; ?>" class="btn btn-warning btn-sm">
Editar
</a>

<a href="eliminar.php?id=<?= $fila['id']; ?>" class="btn btn-danger btn-sm"
onclick="return confirm('¿Desea eliminar esta cita?')">
Eliminar
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<a href="../dashboard.php" class="btn btn-secondary">

Volver al Dashboard

</a>

</div>

</body>

</html>