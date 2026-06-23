<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("conexion.php");

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono'];
$password = $_POST['password'];

// Verificar si el correo ya existe
$sql = "SELECT id FROM usuarios WHERE correo = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    echo "<script>
            alert('El correo ya está registrado.');
            window.location='registro.php';
          </script>";
    exit();
}

// Encriptar contraseña
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Insertar usuario
$sql = "INSERT INTO usuarios (nombre, apellido, correo, telefono, password)
VALUES (?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("sssss", $nombre, $apellido, $correo, $telefono, $passwordHash);

if ($stmt->execute()) {

    echo "<script>
            alert('Usuario registrado correctamente');
            window.location='login.php';
          </script>";

} else {

    echo "<script>
            alert('Error al registrar el usuario');
            window.location='registro.php';
          </script>";

}

$stmt->close();
$conexion->close();

?>  