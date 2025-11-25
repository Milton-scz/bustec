<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asiento extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehiculo_id',
        'numero',
        'tipo',
        'estado',
    ];

    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class);
    }

    // App/Models/Asiento.php
public function pasaje()
{
    return $this->hasOne(Pasaje::class);
}

}
