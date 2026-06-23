<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include("conexion.php");

$correo = $_POST['correo'];
$password = $_POST['password'];

$sql = "SELECT * FROM usuarios WHERE correo = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $correo);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {

    $usuario = $resultado->fetch_assoc();

    if (password_verify($password, $usuario['password'])) {

        $_SESSION['id'] = $usuario['id'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['rol'] = $usuario['rol'];

        header("Location: dashboard.php");
        exit();

    } else {

        echo "<script>
        alert('Contraseña incorrecta');
        window.location='login.php';
        </script>";

    }

} else {

    echo "<script>
    alert('El usuario no existe');
    window.location='login.php';
    </script>";

}

$stmt->close();
$conexion->close();
?>