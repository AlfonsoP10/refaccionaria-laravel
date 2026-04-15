@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Cotizaciones</h2>

    <a href="/cotizaciones/create" class="btn btn-primary mb-3">
        Nueva Cotización
    </a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Total</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
    @foreach($cotizaciones as $c)
    <tr>
        <td>{{ $c->id }}</td>
        <td>{{ $c->cliente->nombre ?? 'Sin cliente' }}</td>
        <td>${{ $c->total }}</td>
        <td>{{ $c->created_at }}</td>

        <td>
            <a href="/cotizaciones/pdf/{{ $c->id }}" class="btn btn-danger btn-sm">
                PDF
            </a>

            <a href="/cotizaciones/convertir/{{ $c->id }}" class="btn btn-success btn-sm">
                Generar Venta
            </a>
        </td>
    </tr>
    @endforeach
</tbody>

    </table>

</div>

@endsection
