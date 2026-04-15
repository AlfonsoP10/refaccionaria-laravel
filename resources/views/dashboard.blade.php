<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand">Refaccionaria</span>

    <form method="POST" action="/logout">
        @csrf
        <button class="btn btn-danger">Salir</button>
    </form>
</nav>

<div class="container mt-4">

    <h2>Bienvenido</h2>
    <p>Rol: {{ auth()->user()->role }}</p>

    <!-- 🔥 TARJETAS (KPIs) -->
    <div class="row mt-4">

        <div class="col-md-3">
            <div class="card p-3">
                <h6>Ventas Hoy</h6>
                <h4>${{ $ventasHoy ?? 0 }}</h4>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3">
                <h6>Clientes</h6>
                <h4>{{ $clientes ?? 0 }}</h4>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3">
                <h6>Cotizaciones</h6>
                <h4>{{ $cotizaciones ?? 0 }}</h4>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3">
                <h6>Productos</h6>
                <h4>{{ $productos ?? 0 }}</h4>
            </div>
        </div>

    </div>

    <div class="row mt-4">

        <div class="col-md-3 mb-2">
            <a href="/productos" class="btn btn-primary w-100">
                Productos
            </a>
        </div>

        <div class="col-md-3 mb-2">
            <a href="/ventas/create" class="btn btn-success w-100">
                Nueva Venta
            </a>
        </div>

        <div class="col-md-3 mb-2">
            <a href="/ventas" class="btn btn-info w-100">
                Historial Ventas
            </a>
        </div>

        <div class="col-md-3 mb-2">
            <a href="/clientes" class="btn btn-warning w-100">
                Clientes
            </a>
        </div>

        <div class="col-md-3 mb-2">
            <a href="/cotizaciones" class="btn btn-secondary w-100">
                Cotizaciones
            </a>
        </div>

        @if(auth()->user()->role == 'admin')
        <div class="col-md-3 mb-2">
            
        </div>
        @endif

    </div>

</div>

</body>
</html>
