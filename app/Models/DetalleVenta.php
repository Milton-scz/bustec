<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleVenta extends Model
{
    protected $guarded = [];

    public function lote()
    {
        return $this->belongsTo(Lote::class);
    }


    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }


}
