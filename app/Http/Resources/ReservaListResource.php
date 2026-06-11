<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservaListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'email' => $this->email,
            'telefono' => $this->telefono,
            'estado' => $this->estado,
            'inicio' => $this->franjaTurno?->inicio?->format('Y-m-d H:i'),
            'fin' => $this->franjaTurno?->fin?->format('Y-m-d H:i'),
            'servicio' => $this->servicio?->nombre ?? $this->franjaTurno?->servicio?->nombre,
            'confirmada_at' => $this->confirmada_at?->format('Y-m-d H:i'),
            'updated_at' => (new \DateTime($this->updated_at))->format('Y-m-d H:i:s'),
        ];
    }
}
