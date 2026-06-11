<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Articulo extends Model
{
    protected $table = 'articulos';

    protected $fillable = [
        'titulo',
        'slug',
        'contenido',
        'area',
        'orden',
        'activo',
        'imagen',
        'imagen_mime',
        'imagen_size',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];
}
