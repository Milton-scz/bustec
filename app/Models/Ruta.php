<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruta extends Model
{
    use HasFactory;

    protected $fillable = [
        'origen_id',
        'destino_id',
        'duracion',
    ];

    // Relación con el destino
    public function destino()
    {
        return $this->belongsTo(Destino::class, 'destino_id');
    }

    // Relación con el origen
    public function origen()
    {
        return $this->belongsTo(Destino::class, 'origen_id');
    }

    // Relación con viajes
    public function viajes()
    {
        return $this->hasMany(Viaje::class);
    }
}
