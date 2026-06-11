<?php

namespace App\Http\Requests;

use App\Models\FranjaTurno;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ReservaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'franja_turno_id' => ['required', 'exists:franja_turnos,id'],
            'servicio_id' => ['nullable', 'exists:servicios,id'],
            'nombre' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'telefono' => ['required', 'string', 'max:30'],
            'notas' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $franja = FranjaTurno::query()->find($this->input('franja_turno_id'));

            if (! $franja || ! $franja->estaDisponible()) {
                $validator->errors()->add('franja_turno_id', 'Este turno ya no está disponible.');
            }
        });
    }
}
