<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FranjaTurnoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'servicio_id' => $this->servicio_id,
            'servicio' => $this->servicio?->nombre,
            'inicio' => $this->inicio->format('Y-m-d\TH:i'),
            'fin' => $this->fin->format('Y-m-d\TH:i'),
            'activo' => (bool) $this->activo,
            'disponible' => $this->estaDisponible(),
            'reserva_activa' => $this->reservaActiva ? new ReservaResource($this->reservaActiva) : null,
            'created_at' => (new \DateTime($this->created_at))->format('Y-m-d H:i:s'),
            'updated_at' => (new \DateTime($this->updated_at))->format('Y-m-d H:i:s'),
        ];
    }
}
