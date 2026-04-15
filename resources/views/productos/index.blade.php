@extends('layouts.app')

@section('content')

<div class="container">
    <h2>Productos</h2>

    <a href="/productos/create" class="btn btn-primary mb-3">Nuevo</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Código</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach($productos as $p)
            <tr>
                <td>{{ $p->nombre }}</td>
                <td>{{ $p->codigo }}</td>
                <td>${{ $p->precio }}</td>

                <td>
                    @if($p->stock == 0)
                        <span class="text-danger">SIN STOCK</span>
                    @else
                        {{ $p->stock }}
                    @endif
                </td>

                <td>
                    <a href="/productos/{{ $p->id }}/edit" class="btn btn-warning">Editar</a>

                    <form action="/productos/{{ $p->id }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
