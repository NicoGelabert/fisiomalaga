<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\FranjaTurno;
use App\Models\Reserva;
use App\Models\Servicio;
use App\Models\Taller;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return Inertia::render('Dashboard', [
            'stats' => [
                ['titulo' => 'Servicios', 'total' => Servicio::count()],
                ['titulo' => 'Talleres', 'total' => Taller::count()],
                ['titulo' => 'Artículos', 'total' => Articulo::count()],
                ['titulo' => 'Franjas de turno', 'total' => FranjaTurno::count()],
                ['titulo' => 'Reservas pendientes', 'total' => Reserva::where('estado', 'pendiente')->count()],
            ],
        ]);
    }
}
