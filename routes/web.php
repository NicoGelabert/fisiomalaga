<?php

use App\Http\Controllers\ArticuloController;
use App\Http\Controllers\CertificacionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FranjaTurnoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\TallerController;
use App\Http\Controllers\TurnosPublicController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', HomeController::class)->name('home');
Route::get('/turnos', TurnosPublicController::class)->name('turnos');

Route::get('/laravel', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'fisiomalagaVersion' => config('app.version'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('servicios', ServicioController::class);
    Route::resource('articulos', ArticuloController::class);
    Route::resource('talleres', TallerController::class);
    Route::resource('certificaciones', CertificacionController::class);
    Route::resource('franjas-turno', FranjaTurnoController::class);
    Route::get('reservas', [ReservaController::class, 'index'])->name('reservas.index');
    Route::get('reservas/{id}', [ReservaController::class, 'show'])->name('reservas.show');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
