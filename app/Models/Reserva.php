<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $tabla = 'reserva';
    protected $fillable = [
        'cliente_id',
        'fecha_ingreso',
        'fecha_salida',
        'tipo_glamping',
        'estado'
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }
}
