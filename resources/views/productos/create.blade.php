@extends('layouts.app')

@section('content')

<div class="container">
    <h2>Nuevo Producto</h2>

    <form method="POST" action="/productos">
        @csrf

        <input class="form-control mb-2" name="nombre" placeholder="Nombre">
        <input class="form-control mb-2" name="codigo" placeholder="Código">
        <input class="form-control mb-2" name="precio" placeholder="Precio">
        <input class="form-control mb-2" name="stock" placeholder="Stock">
        <textarea class="form-control mb-2" name="descripcion"></textarea>

        <button class="btn btn-success">Guardar</button>
    </form>
</div>

@endsection
