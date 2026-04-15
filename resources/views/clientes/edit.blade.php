@extends('layouts.app')

@section('content')

<div class="container">
    <h2>Editar Cliente</h2>

    <form method="POST" action="/clientes/{{ $cliente->id }}">
        @csrf
        @method('PUT')

        <input type="text" name="nombre" class="form-control mb-2"
               value="{{ $cliente->nombre }}">

        <input type="text" name="telefono" class="form-control mb-2"
               value="{{ $cliente->telefono }}">

        <input type="email" name="correo" class="form-control mb-2"
               value="{{ $cliente->correo }}">

        <textarea name="direccion" class="form-control mb-2">{{ $cliente->direccion }}</textarea>

        <button class="btn btn-success">Actualizar Cliente</button>
    </form>
</div>

@endsection
