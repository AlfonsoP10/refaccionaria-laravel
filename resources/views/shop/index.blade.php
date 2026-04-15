<!DOCTYPE html>
<html>
<head>
    <title>Tienda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<!-- 🔥 MENÚ -->
<nav class="navbar navbar-dark bg-dark px-3">
    <a href="/tienda" class="navbar-brand">Refaccionaria</a>

    <div>
        <a href="/cotizaciones" class="btn btn-info">Cotizaciones</a>

        <form method="POST" action="/logout" style="display:inline;">
            @csrf
            <button class="btn btn-danger">Cerrar sesión</button>
        </form>
    </div>
</nav>

<div class="container mt-4">

    <h3>Productos</h3>

    <div class="row">

        @foreach($productos as $p)

        <div class="col-md-3">
            <div class="card p-3 mb-3">

                <h5>{{ $p->nombre }}</h5>

                <!-- 🔥 PRECIO -->
                <p><strong id="precio-{{ $p->id }}"></strong></p>

                <!-- 🔥 FORMULARIO DIRECTO -->
                <form method="POST" action="/ventas">
                    @csrf

                    <input type="hidden" name="cliente_id" value="{{ auth()->user()->id }}">
                    <input type="hidden" name="productos[0][id]" value="{{ $p->id }}">

                    <input type="number"
                           id="qty-{{ $p->id }}"
                           name="productos[0][cantidad]"
                           value="1"
                           min="1"
                           class="form-control mb-2"
                           oninput="calcularPrecio({{ $p->id }}, {{ $p->precio }})">

                    <input type="hidden" name="total" value="{{ $p->precio }}">

                    <button class="btn btn-success w-100">
                        Comprar
                    </button>
                </form>

                <!-- 🔥 STOCK -->
                @if($p->stock <= 0)
                    <span class="text-danger">Sin stock</span>
                @endif

            </div>
        </div>

        @endforeach

    </div>

</div>

<script>

// 🔥 PRECIO DINÁMICO
function calcularPrecio(id, precio) {
    let cantidad = document.getElementById('qty-' + id).value;
    let total = cantidad * precio;
    document.getElementById('precio-' + id).innerText = '$' + total;
}

// 🔥 INICIALIZAR PRECIOS
document.addEventListener('DOMContentLoaded', function() {

    let productos = @json($productos);

    productos.forEach(p => {
        calcularPrecio(p.id, p.precio);
    });

});

</script>

</body>
</html>
