<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class FranjaTurnoController extends Controller
{
    public function index()
    {
        return Inertia::render('FranjasTurno/Index');
    }

    public function create()
    {
        return Inertia::render('FranjasTurno/Create');
    }

    public function edit(int $id)
    {
        return Inertia::render('FranjasTurno/Edit', ['id' => $id]);
    }

    public function store()
    {
        return redirect()->route('franjas-turno.index');
    }
}
