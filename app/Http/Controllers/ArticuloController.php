<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class ArticuloController extends Controller
{
    public function index()
    {
        return Inertia::render('Articulos/Index');
    }

    public function create()
    {
        return Inertia::render('Articulos/Create');
    }

    public function edit(int $id)
    {
        return Inertia::render('Articulos/Edit', ['id' => $id]);
    }

    public function store()
    {
        return redirect()->route('articulos.index');
    }
}
