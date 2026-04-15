@extends('layouts.app')

@section('content')

<div class="container">
    <h2>Nuevo Cliente</h2>

    <form method="POST" action="/clientes">
        @csrf

        <input type="text" name="nombre" class="form-control mb-2" placeholder="Nombre">

        <input type="text" name="telefono" class="form-control mb-2" placeholder="Teléfono">

        <input type="email" name="correo" class="form-control mb-2" placeholder="Correo">

        <textarea name="direccion" class="form-control mb-2" placeholder="Dirección"></textarea>

        <button class="btn btn-success">Guardar Cliente</button>
    </form>
</div>

@endsection
