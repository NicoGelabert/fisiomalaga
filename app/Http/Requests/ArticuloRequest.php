<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArticuloRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:150', Rule::unique('articulos', 'slug')->ignore($this->route('articulo'))],
            'contenido' => ['required', 'string'],
            'area' => ['required', 'string', Rule::in(['preventiva', 'deportiva', 'postoperatoria', 'bienestar', 'general'])],
            'orden' => ['required', 'integer', 'min:0'],
            'activo' => ['required', 'boolean'],
            'imagen' => ['nullable', 'mimes:jpg,jpeg,png,gif,webp,svg', 'max:2048'],
        ];
    }
}
