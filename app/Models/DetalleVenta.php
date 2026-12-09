<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleVenta extends Model
{
    protected $table = 'detalle_ventas';

    protected $fillable = [
        'venta_id',
        'prenda_id',
        'cantidad',
        'cantidad_devuelta',
        'precio_unitario',
        'observaciones',
    ];

    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }

    public function prenda()
    {
        return $this->belongsTo(Prenda::class);
    }
}