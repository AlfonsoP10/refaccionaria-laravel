<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cotizacion extends Model
{
 protected $table = 'cotizaciones';
 protected $fillable = ['cliente_id', 'total'];

    public function detalles()
    {
        return $this->hasMany(CotizacionDetalle::class);
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

}
