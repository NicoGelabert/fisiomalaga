<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TallerListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'slug' => $this->slug,
            'fecha' => $this->fecha?->format('Y-m-d H:i'),
            'lugar' => $this->lugar,
            'capacidad_maxima' => $this->capacidad_maxima,
            'precio' => $this->precio,
            'activo' => (bool) $this->activo,
            'updated_at' => (new \DateTime($this->updated_at))->format('Y-m-d H:i:s'),
        ];
    }
}
