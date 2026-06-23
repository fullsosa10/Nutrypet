<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['nombre'];
    $especie = $_POST['especie'];
    $raza = $_POST['raza'];
    $edad = $_POST['edad'];
    $propietario = $_POST['propietario'];

    $sql = "INSERT INTO mascotas(nombre, especie, raza, edad, propietario)
            VALUES ('$nombre','$especie','$raza','$edad','$propietario')";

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
<title>Registrar Mascota</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2>Registrar Mascota</h2>

<form method="POST">

<div class="mb-3">
<label>Nombre</label>
<input type="text" name="nombre" class="form-control" required>
</div>

<div class="mb-3">
<label>Especie</label>
<input type="text" name="especie" class="form-control" required>
</div>

<div class="mb-3">
<label>Raza</label>
<input type="text" name="raza" class="form-control">
</div>

<div class="mb-3">
<label>Edad</label>
<input type="number" name="edad" class="form-control">
</div>

<div class="mb-3">
<label>Propietario</label>
<input type="text" name="propietario" class="form-control">
</div>

<button type="submit" class="btn btn-success">Guardar</button>

<a href="listar.php" class="btn btn-secondary">Volver</a>

</form>

</div>

</body>
</html>