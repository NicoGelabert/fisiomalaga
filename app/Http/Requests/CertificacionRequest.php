<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CertificacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'link' => ['nullable', 'url', 'max:500'],
            'orden' => ['nullable', 'integer', 'min:0'],
            'activo' => ['required', 'boolean'],
            'imagen' => ['nullable', 'mimes:jpg,jpeg,png,gif,webp,svg', 'max:2048'],
        ];
    }
}
