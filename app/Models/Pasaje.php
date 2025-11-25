<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pasaje extends Model
{
    use HasFactory;

    protected $fillable = [
        'venta_id',
        'viaje_id',
        'asiento_id',
        'precio',
        'estado',
    ];

    // Relación con Venta
    public function venta()
    {
        return $this->belongsTo(Venta::class, 'venta_id');
    }

    // Relación con Viaje
    public function viaje()
    {
        return $this->belongsTo(Viaje::class, 'viaje_id');
    }

    // Relación con Asiento
    public function asiento()
    {
        return $this->belongsTo(Asiento::class, 'asiento_id');
    }
}
