<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class ReservaController extends Controller
{
    public function index()
    {
        return Inertia::render('Reservas/Index');
    }

    public function show(int $id)
    {
        return Inertia::render('Reservas/Show', ['id' => $id]);
    }
}
