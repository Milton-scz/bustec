<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Viaje extends Model
{
    // 🔹 Tabla asociada (opcional si sigue la convención 'viajes')
    protected $table = 'viajes';

    // 🔹 Campos que se pueden llenar masivamente
    protected $fillable = [
        'chofer_id',
        'vehiculo_id',
        'ruta_id',
        'fecha_salida',
        'hora_salida',
    ];

    // 🔹 Relación con usuario (chofer)
    public function chofer()
    {
        return $this->belongsTo(User::class, 'chofer_id');
    }

    // 🔹 Relación con vehículo
    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class);
    }

    // 🔹 Relación con ruta
    public function ruta()
    {
        return $this->belongsTo(Ruta::class);
    }
    public function pasajes()
{
    return $this->hasMany(Pasaje::class, 'viaje_id');
}

}
