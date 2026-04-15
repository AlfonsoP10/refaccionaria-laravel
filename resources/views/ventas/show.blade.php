@extends('layouts.app')

@section('content')

<div class="container">
    <h2>Detalle de Venta #{{ $venta->id }}</h2>

    <h4>Total: ${{ $venta->total }}</h4>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @foreach($venta->detalles as $d)
            <tr>
                <td>{{ $d->producto->nombre }}</td>
                <td>{{ $d->cantidad }}</td>
                <td>${{ $d->precio }}</td>
                <td>${{ $d->subtotal }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
