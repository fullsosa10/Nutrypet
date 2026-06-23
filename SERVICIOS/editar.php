<?php
include("../conexion.php");

$id = $_GET['id'];

if(isset($_POST['actualizar'])){

    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];

    $sql = "UPDATE servicios SET
            nombre='$nombre',
            descripcion='$descripcion',
            precio='$precio'
            WHERE id=$id";

    if($conexion->query($sql)){
        header("Location: listar.php");
        exit();
    }else{
        echo "Error al actualizar.";
    }
}

$sql = "SELECT * FROM servicios WHERE id=$id";
$resultado = $conexion->query($sql);
$fila = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Editar Servicio</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Editar Servicio</h2>

<form method="POST">

<div class="mb-3">
<label>Nombre</label>
<input
type="text"
name="nombre"
class="form-control"
value="<?= $fila['nombre']; ?>"
required>
</div>

<div class="mb-3">
<label>Descripción</label>
<input
type="text"
name="descripcion"
class="form-control"
value="<?= $fila['descripcion']; ?>"
required>
</div>

<div class="mb-3">
<label>Precio</label>
<input
type="number"
step="0.01"
name="precio"
class="form-control"
value="<?= $fila['precio']; ?>"
required>
</div>

<button
class="btn btn-success"
name="actualizar">

Actualizar

</button>

<a href="listar.php" class="btn btn-secondary">

Cancelar

</a>

</form>

</div>

</body>

</html>