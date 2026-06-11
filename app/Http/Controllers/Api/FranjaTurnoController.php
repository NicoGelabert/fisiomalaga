<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\FranjaTurnoRequest;
use App\Http\Resources\FranjaTurnoListResource;
use App\Http\Resources\FranjaTurnoResource;
use App\Models\FranjaTurno;
use Carbon\Carbon;

class FranjaTurnoController extends Controller
{
    public function index()
    {
        $perPage = request('per_page', 10);
        $search = request('search', '');
        $sortField = request('sort_field', 'inicio');
        $sortDirection = request('sort_direction', 'asc');
        $soloDisponibles = request()->boolean('disponibles');

        $query = FranjaTurno::query()
            ->with(['servicio', 'reservaActiva']);

        if ($soloDisponibles) {
            $query->disponibles();
        }

        if ($search !== '') {
            $query->whereHas('servicio', fn ($q) => $q->where('nombre', 'like', "%{$search}%"));
        }

        $query->orderBy($sortField, $sortDirection);

        return FranjaTurnoListResource::collection($query->paginate($perPage));
    }

    public function calendario()
    {
        $desde = request('desde');
        $hasta = request('hasta');

        if (! $desde || ! $hasta) {
            return response()->json(['message' => 'Parámetros desde y hasta requeridos.'], 422);
        }

        $franjas = FranjaTurno::query()
            ->with(['servicio', 'reservaActiva'])
            ->whereBetween('inicio', [
                Carbon::parse($desde)->startOfDay(),
                Carbon::parse($hasta)->endOfDay(),
            ])
            ->orderBy('inicio')
            ->get();

        return FranjaTurnoListResource::collection($franjas);
    }

    public function disponibles()
    {
        $servicioId = request('servicio_id');

        $query = FranjaTurno::query()
            ->disponibles()
            ->with('servicio')
            ->orderBy('inicio');

        if ($servicioId) {
            $query->where(function ($q) use ($servicioId) {
                $q->where('servicio_id', $servicioId)
                    ->orWhereNull('servicio_id');
            });
        }

        $franjas = $query->take(50)->get();

        return FranjaTurnoListResource::collection($franjas);
    }

    public function store(FranjaTurnoRequest $request)
    {
        $inicio = Carbon::parse($request->validated('inicio'));

        $franja = FranjaTurno::create([
            'servicio_id' => $request->validated('servicio_id'),
            'inicio' => $inicio,
            'fin' => $inicio->copy()->addHour(),
            'activo' => $request->validated('activo'),
        ]);

        return new FranjaTurnoResource($franja->load(['servicio', 'reservaActiva']));
    }

    public function show(FranjaTurno $franjaTurno)
    {
        return new FranjaTurnoResource($franjaTurno->load(['servicio', 'reservaActiva']));
    }

    public function update(FranjaTurnoRequest $request, FranjaTurno $franjaTurno)
    {
        if ($franjaTurno->reservas()->whereIn('estado', ['pendiente', 'confirmada'])->exists()) {
            return response()->json([
                'message' => 'No se puede modificar una franja con reservas activas.',
            ], 422);
        }

        $inicio = Carbon::parse($request->validated('inicio'));

        $franjaTurno->update([
            'servicio_id' => $request->validated('servicio_id'),
            'inicio' => $inicio,
            'fin' => $inicio->copy()->addHour(),
            'activo' => $request->validated('activo'),
        ]);

        return new FranjaTurnoResource($franjaTurno->load(['servicio', 'reservaActiva']));
    }

    public function destroy(FranjaTurno $franjaTurno)
    {
        if ($franjaTurno->reservas()->whereIn('estado', ['pendiente', 'confirmada'])->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar una franja con reservas activas.',
            ], 422);
        }

        $franjaTurno->delete();

        return response()->noContent();
    }
}
