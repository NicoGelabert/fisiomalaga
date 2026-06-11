<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FranjaTurnoListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'inicio' => $this->inicio->format('Y-m-d H:i'),
            'fin' => $this->fin->format('Y-m-d H:i'),
            'servicio' => $this->servicio?->nombre,
            'activo' => (bool) $this->activo,
            'disponible' => $this->estaDisponible(),
            'estado_reserva' => $this->reservaActiva?->estado,
            'paciente' => $this->reservaActiva?->nombre,
            'updated_at' => (new \DateTime($this->updated_at))->format('Y-m-d H:i:s'),
        ];
    }
}
