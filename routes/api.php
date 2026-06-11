<?php

use App\Http\Controllers\Api\ArticuloController;
use App\Http\Controllers\Api\CertificacionController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\EspecialidadController;
use App\Http\Controllers\Api\FranjaTurnoController;
use App\Http\Controllers\Api\ReservaController;
use App\Http\Controllers\Api\ServicioController;
use App\Http\Controllers\Api\TallerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('especialidades', EspecialidadController::class)->only(['index']);

Route::get('servicios', [ServicioController::class, 'index'])->name('api.servicios.index');
Route::get('servicios/{servicio}', [ServicioController::class, 'show'])->name('api.servicios.show');
Route::post('servicios', [ServicioController::class, 'store'])->name('api.servicios.store');
Route::put('servicios/{servicio}', [ServicioController::class, 'update'])->name('api.servicios.update');
Route::delete('servicios/{servicio}', [ServicioController::class, 'destroy'])->name('api.servicios.destroy');

Route::get('articulos', [ArticuloController::class, 'index'])->name('api.articulos.index');
Route::get('articulos/{articulo}', [ArticuloController::class, 'show'])->name('api.articulos.show');
Route::post('articulos', [ArticuloController::class, 'store'])->name('api.articulos.store');
Route::put('articulos/{articulo}', [ArticuloController::class, 'update'])->name('api.articulos.update');
Route::delete('articulos/{articulo}', [ArticuloController::class, 'destroy'])->name('api.articulos.destroy');

Route::get('certificaciones', [CertificacionController::class, 'index'])->name('api.certificaciones.index');
Route::get('certificaciones/{certificacion}', [CertificacionController::class, 'show'])->name('api.certificaciones.show');
Route::post('certificaciones', [CertificacionController::class, 'store'])->name('api.certificaciones.store');
Route::put('certificaciones/{certificacion}', [CertificacionController::class, 'update'])->name('api.certificaciones.update');
Route::delete('certificaciones/{certificacion}', [CertificacionController::class, 'destroy'])->name('api.certificaciones.destroy');

Route::get('talleres', [TallerController::class, 'index'])->name('api.talleres.index');
Route::get('talleres/{taller}', [TallerController::class, 'show'])->name('api.talleres.show');
Route::post('talleres', [TallerController::class, 'store'])->name('api.talleres.store');
Route::put('talleres/{taller}', [TallerController::class, 'update'])->name('api.talleres.update');
Route::delete('talleres/{taller}', [TallerController::class, 'destroy'])->name('api.talleres.destroy');

Route::get('franjas-turno/calendario', [FranjaTurnoController::class, 'calendario'])->name('api.franjas-turno.calendario');
Route::get('franjas-turno/disponibles', [FranjaTurnoController::class, 'disponibles'])->name('api.franjas-turno.disponibles');
Route::get('franjas-turno', [FranjaTurnoController::class, 'index'])->name('api.franjas-turno.index');
Route::get('franjas-turno/{franja_turno}', [FranjaTurnoController::class, 'show'])->name('api.franjas-turno.show');
Route::post('franjas-turno', [FranjaTurnoController::class, 'store'])->name('api.franjas-turno.store');
Route::put('franjas-turno/{franja_turno}', [FranjaTurnoController::class, 'update'])->name('api.franjas-turno.update');
Route::delete('franjas-turno/{franja_turno}', [FranjaTurnoController::class, 'destroy'])->name('api.franjas-turno.destroy');

Route::get('reservas', [ReservaController::class, 'index'])->name('api.reservas.index');
Route::get('reservas/{reserva}', [ReservaController::class, 'show'])->name('api.reservas.show');
Route::post('reservas', [ReservaController::class, 'store'])->name('api.reservas.store');
Route::patch('reservas/{reserva}/confirmar', [ReservaController::class, 'confirmar'])->name('api.reservas.confirmar');
Route::patch('reservas/{reserva}/rechazar', [ReservaController::class, 'rechazar'])->name('api.reservas.rechazar');
Route::patch('reservas/{reserva}/cancelar', [ReservaController::class, 'cancelar'])->name('api.reservas.cancelar');

Route::post('chat', ChatController::class);
