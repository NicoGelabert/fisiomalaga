<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class TurnosPublicController extends Controller
{
    public function __invoke()
    {
        return Inertia::render('Turnos/Reservar');
    }
}
