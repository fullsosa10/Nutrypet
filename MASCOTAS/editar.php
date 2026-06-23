<?php
include("../conexion.php");

$id = $_GET['id'];

if(isset($_POST['actualizar'])){

    $nombre = $_POST['nombre'];
    $especie = $_POST['especie'];
    $raza = $_POST['raza'];
    $edad = $_POST['edad'];
    $propietario = $_POST['propietario'];

    $sql = "UPDATE mascotas SET
            nombre='$nombre',
            especie='$especie',
            raza='$raza',
            edad='$edad',
            propietario='$propietario'
            WHERE id=$id";

    $conexion->query($sql);

    header("Location: listar.php");
    exit();
}

$sql = "SELECT * FROM mascotas WHERE id=$id";
$resultado = $conexion->query($sql);
$fila = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Mascota</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2>Editar Mascota</h2>

<form method="POST">

<div class="mb-3">
<label>Nombre</label>
<input type="text" name="nombre" class="form-control" value="<?= $fila['nombre']; ?>" required>
</div>

<div class="mb-3">
<label>Especie</label>
<input type="text" name="especie" class="form-control" value="<?= $fila['especie']; ?>" required>
</div>

<div class="mb-3">
<label>Raza</label>
<input type="text" name="raza" class="form-control" value="<?= $fila['raza']; ?>">
</div>

<div class="mb-3">
<label>Edad</label>
<input type="number" name="edad" class="form-control" value="<?= $fila['edad']; ?>">
</div>

<div class="mb-3">
<label>Propietario</label>
<input type="text" name="propietario" class="form-control" value="<?= $fila['propietario']; ?>">
</div>

<button class="btn btn-success" name="actualizar">
Actualizar
</button>

<a href="listar.php" class="btn btn-secondary">
Cancelar
</a>

</form>

</div>

</body>
</html>