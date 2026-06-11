<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServicioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'slug' => $this->slug,
            'descripcion' => $this->descripcion,
            'duracion_minutos' => $this->duracion_minutos,
            'precio' => $this->precio,
            'activo' => (bool) $this->activo,
            'especialidad_id' => $this->especialidad_id,
            'especialidad' => $this->especialidad?->nombre,
            'imagen_url' => $this->imagen ? asset('storage/' . $this->imagen) : null,
            'imagenes' => $this->imagenes?->map(fn ($img) => [
                'id' => $img->id,
                'url' => asset('storage/' . $img->ruta),
                'orden' => $img->orden,
            ]),
            'created_at' => (new \DateTime($this->created_at))->format('Y-m-d H:i:s'),
            'updated_at' => (new \DateTime($this->updated_at))->format('Y-m-d H:i:s'),
        ];
    }
}
