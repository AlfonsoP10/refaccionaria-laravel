@extends('layouts.app')

@section('content')

<div class="container">
    <h2>Editar Producto</h2>

    <form method="POST" action="/productos/{{ $producto->id }}">
        @csrf
        @method('PUT')

        <input class="form-control mb-2" name="nombre" value="{{ $producto->nombre }}">
        <input class="form-control mb-2" name="codigo" value="{{ $producto->codigo }}">
        <input class="form-control mb-2" name="precio" value="{{ $producto->precio }}">
        <input class="form-control mb-2" name="stock" value="{{ $producto->stock }}">
        <textarea class="form-control mb-2" name="descripcion">{{ $producto->descripcion }}</textarea>

        <button class="btn btn-success">Actualizar</button>
    </form>
</div>

@endsection
