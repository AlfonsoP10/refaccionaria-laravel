@extends('layouts.app')

@section('content')

<div class="container">
    <h2>Clientes</h2>

    <a href="/clientes/create" class="btn btn-primary mb-3">Nuevo Cliente</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach($clientes as $c)
            <tr>
                <td>{{ $c->nombre }}</td>
                <td>{{ $c->telefono }}</td>
                <td>{{ $c->correo }}</td>
                <td>
                    <a href="/clientes/{{ $c->id }}/edit" class="btn btn-warning">Editar</a>

                    <form method="POST" action="/clientes/{{ $c->id }}" style="display:inline;">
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
