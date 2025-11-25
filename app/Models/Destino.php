<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destino extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    /**
     * Relación con rutas donde este destino es el destino final
     */
    public function rutas()
    {
        return $this->hasMany(Ruta::class, 'destino_id');
    }

    /**
     * Relación indirecta con viajes a través de rutas
     */
    public function viajes()
    {
        return $this->hasManyThrough(Viaje::class, Ruta::class, 'destino_id', 'ruta_id');
    }
}
