<!DOCTYPE html>
<html>
<head>
    <title>Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white d-flex justify-content-center align-items-center" style="height:100vh;">

<div class="card p-4 bg-secondary" style="width:350px;">
    <h3 class="text-center">Registro</h3>

    <form method="POST" action="/register">
        @csrf

        <input class="form-control mb-2" type="text" name="name" placeholder="Nombre">

        <input class="form-control mb-2" type="email" name="email" placeholder="Correo">

        <input class="form-control mb-3" type="password" name="password" placeholder="Contraseña">

        <button class="btn btn-success w-100">Registrarse</button>
    </form>

    <a href="/login" class="btn btn-outline-light mt-3">Volver al login</a>
</div>

</body>
</html>
