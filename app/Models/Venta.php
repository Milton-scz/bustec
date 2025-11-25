<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendedor_id',
        'comprador_id',
        'viaje_id',
        'tipo',
        'montototal',
        'estado',
    ];

    // 🔹 Relación: una venta pertenece a un vendedor (usuario)
    public function vendedor()
    {
        return $this->belongsTo(User::class, 'vendedor_id');
    }

    // 🔹 Relación: una venta pertenece a un comprador (usuario)
    public function comprador()
    {
        return $this->belongsTo(User::class, 'comprador_id');
    }

    // 🔹 Relación: una venta pertenece a un viaje
    public function viaje()
    {
        return $this->belongsTo(Viaje::class);
    }

    // 🔹 Relación: una venta tiene muchos pagos
  public function pagos()
{
    return $this->hasMany(Pago::class, 'venta_id');
}


    // 🔹 Relación: una venta tiene muchos pasajes (cada pasaje tiene venta_id)
    public function pasajes()
    {
        return $this->hasMany(Pasaje::class);
    }
}
