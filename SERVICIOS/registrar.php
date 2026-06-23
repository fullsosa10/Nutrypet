<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];

    $sql = "INSERT INTO servicios(nombre, descripcion, precio)
        VALUES ('$nombre','$descripcion','$precio')";

    if($conexion->query($sql)){
        header("Location: listar.php");
        exit();
    } else {
        echo "Error: " . $conexion->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registrar Servicio</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2>Registrar Servicio</h2>     

<form method="POST">

<div class="mb-3">
    <label>Nombre del Servicio</label>
    <input type="text" name="nombre" class="form-control" required>
</div>

<div class="mb-3">
    <label>Descripción</label>
    <input type="text" name="descripcion" class="form-control" required>
</div>

<div class="mb-3">
    <label>Precio</label>
    <input type="number" step="0.01" name="precio" class="form-control" required>
</div>

<button type="submit" class="btn btn-success">Guardar</button>

<a href="listar.php" class="btn btn-secondary">Volver</a>

</form>

</div>

</body>
</html>