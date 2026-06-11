<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TallerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:100', Rule::unique('talleres', 'slug')->ignore($this->route('taller'))],
            'descripcion' => ['nullable', 'string'],
            'fecha' => ['required', 'date'],
            'lugar' => ['nullable', 'string', 'max:255'],
            'capacidad_maxima' => ['nullable', 'integer', 'min:1'],
            'url_inscripcion' => ['nullable', 'url', 'max:255'],
            'precio' => ['nullable', 'numeric', 'min:0'],
            'activo' => ['required', 'boolean'],
            'imagen' => ['nullable', 'mimes:jpg,jpeg,png,gif,webp,svg', 'max:2048'],
            'imagenes' => ['nullable', 'array'],
            'imagenes.*' => ['mimes:jpg,jpeg,png,gif,webp,svg', 'max:2048'],
        ];
    }
}
