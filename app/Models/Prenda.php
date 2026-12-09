<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prenda extends Model
{
    protected $fillable = ['sku', 'nombre', 'categoria', 'talla', 'color', 'precio', 'stock'];

    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class);
    }
}