<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class FranjaTurno extends Model
{
    protected $table = 'franja_turnos';

    protected $fillable = [
        'servicio_id',
        'inicio',
        'fin',
        'activo',
    ];

    protected $casts = [
        'inicio' => 'datetime',
        'fin' => 'datetime',
        'activo' => 'boolean',
    ];

    public function servicio()
    {
        return $this->belongsTo(Servicio::class);
    }

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }

    public function reservaActiva()
    {
        return $this->hasOne(Reserva::class)->whereIn('estado', ['pendiente', 'confirmada']);
    }

    public function scopeDisponibles(Builder $query): Builder
    {
        return $query
            ->where('activo', true)
            ->where('inicio', '>', now())
            ->whereDoesntHave('reservas', function (Builder $q) {
                $q->whereIn('estado', ['pendiente', 'confirmada']);
            });
    }

    public function estaDisponible(): bool
    {
        if (! $this->activo || $this->inicio->isPast()) {
            return false;
        }

        return ! $this->reservas()
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->exists();
    }
}
