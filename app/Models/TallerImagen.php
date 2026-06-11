<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TallerImagen extends Model
{
    protected $table = 'taller_imagenes';

    protected $fillable = [
        'taller_id',
        'ruta',
        'mime',
        'size',
        'orden',
    ];

    public function taller()
    {
        return $this->belongsTo(Taller::class);
    }
}
