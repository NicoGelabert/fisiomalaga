<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $table = 'reservas';

    protected $fillable = [
        'franja_turno_id',
        'servicio_id',
        'nombre',
        'email',
        'telefono',
        'notas',
        'estado',
        'confirmada_at',
    ];

    protected $casts = [
        'confirmada_at' => 'datetime',
    ];

    public function franjaTurno()
    {
        return $this->belongsTo(FranjaTurno::class);
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class);
    }

    public function esActiva(): bool
    {
        return in_array($this->estado, ['pendiente', 'confirmada'], true);
    }
}
