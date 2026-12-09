<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetalleVentaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'venta_id' => $this->venta_id,
            'prenda_id' => $this->prenda_id,
            'prenda' => new PrendaResource($this->whenLoaded('prenda')),
            'cantidad' => $this->cantidad,
            'cantidad_devuelta' => $this->cantidad_devuelta,
            'precio_unitario' => (float) $this->precio_unitario,
            'subtotal' => round($this->cantidad * $this->precio_unitario, 2),
            'observaciones' => $this->observaciones,
        ];
    }
}