<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    // Permite asignación masiva en todas las columnas
    protected $guarded = [];

    /**
     * Relación con los asientos del vehículo
     */
    public function asientos()
    {
        return $this->hasMany(Asiento::class);
    }

    /**
     * Relación con los viajes asignados al vehículo
     */
    public function viajes()
    {
        return $this->hasMany(Viaje::class);
    }


}
