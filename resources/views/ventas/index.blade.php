@extends('layouts.app')

@section('content')

<div class="container">
    <h2>Historial de Ventas</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Total</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach($ventas as $v)
            <tr>
                <td>{{ $v->id }}</td>
                <td>${{ $v->total }}</td>
                <td>{{ $v->created_at }}</td>
                <td>
                    <a href="/ventas/{{ $v->id }}" class="btn btn-info">
                        Ver
                    </a>

                    <a href="/ventas/pdf/{{ $v->id }}" class="btn btn-danger">
                        PDF
                    </a>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
