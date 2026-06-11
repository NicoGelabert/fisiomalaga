<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServicioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:100', Rule::unique('servicios', 'slug')->ignore($this->route('servicio'))],
            'descripcion' => ['nullable', 'string'],
            'duracion_minutos' => ['nullable', 'integer', 'min:1', 'max:480'],
            'precio' => ['nullable', 'numeric', 'min:0'],
            'activo' => ['required', 'boolean'],
            'especialidad_id' => ['required', 'exists:especialidades,id'],
            'imagen' => ['nullable', 'mimes:jpg,jpeg,png,gif,webp,svg', 'max:2048'],
            'imagenes' => ['nullable', 'array'],
            'imagenes.*' => ['mimes:jpg,jpeg,png,gif,webp,svg', 'max:2048'],
        ];
    }
}
