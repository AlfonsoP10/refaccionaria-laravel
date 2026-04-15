@extends('layouts.app')

@section('content')

<div class="container">
    <h2>Nueva Venta</h2>

    <form method="POST" action="/ventas">
        @csrf

            <select name="cliente_id" class="form-control mb-3">
                <option value="">Selecciona cliente</option>
                @foreach($clientes as $c)
                    <option value="{{ $c->id }}">{{ $c->nombre }}</option>
                @endforeach
            </select>
        <table class="table" id="tabla">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>

            <tbody></tbody>
        </table>

        <button type="button" class="btn btn-primary" onclick="agregarFila()">
            Agregar producto
        </button>

        <h3 class="mt-3">Total: $<span id="total">0</span></h3>

        <input type="hidden" name="total" id="total_input">

        <button class="btn btn-success mt-3">
            Guardar Venta
        </button>
    </form>
</div>

<script>

let productos = JSON.parse(`{!! $productos->toJson() !!}`);
let index = 0;

function agregarFila() {

    let options = productos.map(p =>
        `<option value="${p.id}" data-precio="${p.precio}">
            ${p.nombre}
        </option>`
    ).join('');

    let fila = `
    <tr>
        <td>
            <select name="productos[${index}][id]" class="form-control producto" onchange="calcular(this)">
                ${options}
            </select>
        </td>

        <td class="precio">0</td>

        <td>
            <input type="number"
                   name="productos[${index}][cantidad]"
                   value="1"
                   min="1"
                   class="form-control cantidad"
                   oninput="calcular(this)">
        </td>

        <td class="subtotal">0</td>

        <td>
            <button type="button" class="btn btn-danger" onclick="eliminarFila(this)">X</button>
        </td>
    </tr>
    `;

    document.querySelector('#tabla tbody')
        .insertAdjacentHTML('beforeend', fila);

    index++;

    calcularTotal();
}

function calcular(el) {

    let fila = el.closest('tr');

    let select = fila.querySelector('.producto');
    let precio = select.options[select.selectedIndex].dataset.precio;

    let cantidad = fila.querySelector('.cantidad').value;

    let subtotal = precio * cantidad;

    fila.querySelector('.precio').innerText = precio;
    fila.querySelector('.subtotal').innerText = subtotal;

    calcularTotal();
}

function calcularTotal() {

    let total = 0;

    document.querySelectorAll('.subtotal').forEach(el => {
        total += parseFloat(el.innerText) || 0;
    });

    document.getElementById('total').innerText = total;
    document.getElementById('total_input').value = total;
}

function eliminarFila(btn) {

    btn.closest('tr').remove();

    calcularTotal();
}

</script>

@endsection
