<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class TallerController extends Controller
{
    public function index()
    {
        return Inertia::render('Talleres/Index');
    }

    public function create()
    {
        return Inertia::render('Talleres/Create');
    }

    public function edit(int $id)
    {
        return Inertia::render('Talleres/Edit', ['id' => $id]);
    }

    public function store()
    {
        return redirect()->route('talleres.index');
    }
}
