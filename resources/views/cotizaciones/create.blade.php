@extends('layouts.app')

@section('content')

<div class="container">
    <h2>Nueva Cotización</h2>

    <form method="POST" action="/cotizaciones">
        @csrf

        <!-- CLIENTE -->
        @if(auth()->user()->role == 'admin')

        <select name="cliente_id" class="form-control mb-3">
            <option value="">Selecciona cliente</option>

            @foreach($clientes as $c)
                <option value="{{ $c->id }}">{{ $c->nombre }}</option>
            @endforeach
        </select>

        @endif


        <!-- PRODUCTOS -->
        <table class="table" id="tabla">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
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
            Guardar Cotización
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
            <select name="productos[${index}][id]" class="form-control" onchange="calcular()">
                ${options}
            </select>
        </td>

        <td>
            <input type="number" name="productos[${index}][cantidad]" value="1" class="form-control" oninput="calcular()">
        </td>

        <td>
            <button type="button" class="btn btn-danger" onclick="this.closest('tr').remove(); calcular();">
                X
            </button>
        </td>
    </tr>
    `;

    document.querySelector('#tabla tbody').insertAdjacentHTML('beforeend', fila);

    index++;
}

function calcular() {

    let total = 0;

    document.querySelectorAll('#tabla tbody tr').forEach(row => {

        let select = row.querySelector('select');
        let cantidad = row.querySelector('input').value;

        let precio = select.options[select.selectedIndex].dataset.precio;

        total += precio * cantidad;
    });

    document.getElementById('total').innerText = total;
    document.getElementById('total_input').value = total;
}

</script>

@endsection
