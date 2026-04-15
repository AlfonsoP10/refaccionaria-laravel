<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = [
    'nombre',
    'codigo',
    'marca_auto',
    'modelo_auto',
    'anio_auto',
    'marca_refaccion',
    'descripcion',
    'precio',
    'stock',
    'activo'
];
}
