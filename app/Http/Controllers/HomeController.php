<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use App\Models\Taller;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function __invoke()
    {
        $serviciosDestacados = Servicio::query()
            ->where('activo', true)
            ->orderBy('nombre')
            ->limit(3)
            ->get()
            ->map(fn ($servicio) => [
                'id' => $servicio->id,
                'nombre' => $servicio->nombre,
                'duracion_minutos' => $servicio->duracion_minutos,
                'precio' => $servicio->precio,
            ])
            ->values();

        $proximoTaller = Taller::query()
            ->where('activo', true)
            ->where('fecha', '>=', now())
            ->orderBy('fecha')
            ->first();

        return Inertia::render('Home', [
            'serviciosDestacados' => $serviciosDestacados,
            'proximoTaller' => $proximoTaller ? [
                'id' => $proximoTaller->id,
                'nombre' => $proximoTaller->nombre,
                'fecha' => $proximoTaller->fecha->format('Y-m-d H:i'),
                'lugar' => $proximoTaller->lugar,
                'precio' => $proximoTaller->precio,
            ] : null,
        ]);
    }
}
