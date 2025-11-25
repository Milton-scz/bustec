<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    use HasFactory;

    protected $fillable = [
        'fechapago',
        'estado',
        'metodopago',
        'monto',
        'venta_id',
    ];

 public function venta()
    {
        return $this->belongsTo(Venta::class);
    }
}
