<?php
include("../conexion.php");

$id = $_GET['id'];

if(isset($_POST['actualizar'])){

    $cliente = $_POST['cliente'];
    $mascota = $_POST['mascota'];
    $servicio = $_POST['servicio'];
    $fecha = $_POST['fecha'];

    $sql = "UPDATE citas SET
            cliente='$cliente',
            mascota='$mascota',
            servicio='$servicio',
            fecha='$fecha'
            WHERE id=$id";

    if($conexion->query($sql)){
        header("Location: listar.php");
        exit();
    }else{
        echo "Error al actualizar: " . $conexion->error;
    }
}

$sql = "SELECT * FROM citas WHERE id=$id";
$resultado = $conexion->query($sql);
$fila = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<title>Editar Cita</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Editar Cita</h2>

<form method="POST">

<div class="mb-3">
<label>Cliente</label>
<input type="text" name="cliente" class="form-control"
value="<?= $fila['cliente']; ?>" required>
</div>

<div class="mb-3">
<label>Mascota</label>
<input type="text" name="mascota" class="form-control"
value="<?= $fila['mascota']; ?>" required>
</div>

<div class="mb-3">
<label>Servicio</label>
<input type="text" name="servicio" class="form-control"
value="<?= $fila['servicio']; ?>" required>
</div>

<div class="mb-3">
<label>Fecha</label>
<input type="date" name="fecha" class="form-control"
value="<?= $fila['fecha']; ?>" required>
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