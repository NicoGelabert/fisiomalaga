<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class CertificacionController extends Controller
{
    public function index()
    {
        return Inertia::render('Certificaciones/Index');
    }

    public function create()
    {
        return Inertia::render('Certificaciones/Create');
    }

    public function edit(int $id)
    {
        return Inertia::render('Certificaciones/Edit', ['id' => $id]);
    }

    public function store()
    {
        return redirect()->route('certificaciones.index');
    }
}
