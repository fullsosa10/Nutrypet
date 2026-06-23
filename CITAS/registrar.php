<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cliente = $_POST['cliente'];
    $mascota = $_POST['mascota'];
    $servicio = $_POST['servicio'];
    $fecha = $_POST['fecha'];

    $sql = "INSERT INTO citas(cliente, mascota, servicio, fecha)
            VALUES ('$cliente','$mascota','$servicio','$fecha')";

    if($conexion->query($sql)){
        header("Location: listar.php");
        exit();
    }else{
        echo "Error: " . $conexion->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<title>Registrar Cita</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Registrar Cita</h2>

<form method="POST">

<div class="mb-3">
<label>Cliente</label>
<input type="text" name="cliente" class="form-control" required>
</div>

<div class="mb-3">
<label>Mascota</label>
<input type="text" name="mascota" class="form-control" required>
</div>

<div class="mb-3">
<label>Servicio</label>
<input type="text" name="servicio" class="form-control" required>
</div>

<div class="mb-3">
<label>Fecha</label>
<input type="date" name="fecha" class="form-control" required>
</div>

<button type="submit" class="btn btn-success">
Guardar
</button>

<a href="listar.php" class="btn btn-secondary">
Ver Citas
</a>

</form>

</div>

</body>

</html>