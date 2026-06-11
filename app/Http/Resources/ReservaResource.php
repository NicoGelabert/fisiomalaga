<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'franja_turno_id' => $this->franja_turno_id,
            'servicio_id' => $this->servicio_id,
            'servicio' => $this->servicio?->nombre,
            'nombre' => $this->nombre,
            'email' => $this->email,
            'telefono' => $this->telefono,
            'notas' => $this->notas,
            'estado' => $this->estado,
            'confirmada_at' => $this->confirmada_at?->format('Y-m-d H:i'),
            'franja' => $this->franjaTurno ? [
                'inicio' => $this->franjaTurno->inicio->format('Y-m-d H:i'),
                'fin' => $this->franjaTurno->fin->format('Y-m-d H:i'),
                'servicio' => $this->franjaTurno->servicio?->nombre,
            ] : null,
            'created_at' => (new \DateTime($this->created_at))->format('Y-m-d H:i:s'),
            'updated_at' => (new \DateTime($this->updated_at))->format('Y-m-d H:i:s'),
        ];
    }
}
