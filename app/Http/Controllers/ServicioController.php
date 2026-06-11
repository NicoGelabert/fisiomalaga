<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class ServicioController extends Controller
{
    public function index()
    {
        return Inertia::render('Servicios/Index');
    }

    public function create()
    {
        return Inertia::render('Servicios/Create');
    }

    public function edit(int $id)
    {
        return Inertia::render('Servicios/Edit', ['id' => $id]);
    }

    public function store()
    {
        return redirect()->route('servicios.index');
    }
}
