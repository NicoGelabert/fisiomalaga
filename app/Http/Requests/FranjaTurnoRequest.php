<?php

namespace App\Http\Requests;

use App\Models\FranjaTurno;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class FranjaTurnoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'inicio' => ['required', 'date', 'after:now'],
            'servicio_id' => ['nullable', 'exists:servicios,id'],
            'activo' => ['required', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $inicio = $this->date('inicio');
            $fin = $inicio->copy()->addHour();
            $franjaId = $this->route('franja_turno')?->id;

            $solapa = FranjaTurno::query()
                ->when($franjaId, fn ($q) => $q->where('id', '!=', $franjaId))
                ->where('activo', true)
                ->where('inicio', '<', $fin)
                ->where('fin', '>', $inicio)
                ->exists();

            if ($solapa) {
                $validator->errors()->add('inicio', 'Ya existe una franja horaria que se superpone con este horario.');
            }
        });
    }
}
