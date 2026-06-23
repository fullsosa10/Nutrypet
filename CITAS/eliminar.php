<?php
include("../conexion.php");

$id = $_GET['id'];

$sql = "DELETE FROM citas WHERE id = $id";

if($conexion->query($sql)){
    header("Location: listar.php");
    exit();
}else{
    echo "Error al eliminar: " . $conexion->error;
}
?>