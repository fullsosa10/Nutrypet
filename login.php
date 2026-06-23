<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Iniciar Sesión | NutryPet Services</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/estilos.css">

</head>

<body class="bg-light">

<div class="container">

<div class="row justify-content-center align-items-center vh-100">

<div class="col-md-5">

<div class="card shadow-lg border-0 rounded-4">

<div class="card-body p-5">

<div class="text-center mb-4">

<h1>🐾</h1>

<h2 class="fw-bold text-success">

NutryPet Services

</h2>

<p class="text-muted">

Bienvenido nuevamente

</p>

</div>

<form action="procesar_login.php" method="POST">

<div class="mb-3">

<label class="form-label">

Correo electrónico

</label>

<input
type="email"
name="correo"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">

Contraseña

</label>

<input
type="password"
name="password"
id="password"
class="form-control"
required>

</div>

<div class="form-check mb-4">

<input
class="form-check-input"
type="checkbox"
onclick="mostrarPassword()">

<label class="form-check-label">

Mostrar contraseña

</label>

</div>

<button
class="btn btn-success w-100">

Iniciar Sesión

</button>

<div class="text-center mt-4">

¿No tienes cuenta?

<a href="registro.php">

Registrarme

</a>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

<script>

function mostrarPassword(){

let x=document.getElementById("password");

if(x.type==="password"){

x.type="text";

}else{

x.type="password";

}

}

</script>

</body>

</html>