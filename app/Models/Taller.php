<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Taller extends Model
{
    protected $table = 'talleres';

    protected $fillable = [
        'nombre',
        'slug',
        'descripcion',
        'fecha',
        'lugar',
        'capacidad_maxima',
        'url_inscripcion',
        'precio',
        'activo',
        'imagen',
        'imagen_mime',
        'imagen_size',
    ];

    protected $casts = [
        'fecha' => 'datetime',
        'precio' => 'decimal:2',
        'activo' => 'boolean',
    ];

    public function imagenes()
    {
        return $this->hasMany(TallerImagen::class)->orderBy('orden');
    }
}
