<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReservaRequest;
use App\Http\Resources\ReservaListResource;
use App\Http\Resources\ReservaResource;
use App\Models\Reserva;

class ReservaController extends Controller
{
    public function index()
    {
        $perPage = request('per_page', 10);
        $search = request('search', '');
        $estado = request('estado', '');
        $sortField = request('sort_field', 'created_at');
        $sortDirection = request('sort_direction', 'desc');

        $query = Reserva::query()->with(['franjaTurno.servicio', 'servicio']);

        if ($estado !== '') {
            $query->where('estado', $estado);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('telefono', 'like', "%{$search}%");
            });
        }

        $query->orderBy($sortField, $sortDirection);

        return ReservaListResource::collection($query->paginate($perPage));
    }

    public function store(ReservaRequest $request)
    {
        $reserva = Reserva::create([
            ...$request->validated(),
            'estado' => 'pendiente',
        ]);

        return (new ReservaResource($reserva->load(['franjaTurno.servicio', 'servicio'])))
            ->additional(['message' => 'Tu solicitud fue enviada. Te confirmaremos el turno a la brevedad.']);
    }

    public function show(Reserva $reserva)
    {
        return new ReservaResource($reserva->load(['franjaTurno.servicio', 'servicio']));
    }

    public function confirmar(Reserva $reserva)
    {
        if ($reserva->estado !== 'pendiente') {
            return response()->json(['message' => 'Solo se pueden confirmar reservas pendientes.'], 422);
        }

        $reserva->update([
            'estado' => 'confirmada',
            'confirmada_at' => now(),
        ]);

        return new ReservaResource($reserva->load(['franjaTurno.servicio', 'servicio']));
    }

    public function rechazar(Reserva $reserva)
    {
        if ($reserva->estado !== 'pendiente') {
            return response()->json(['message' => 'Solo se pueden rechazar reservas pendientes.'], 422);
        }

        $reserva->update([
            'estado' => 'rechazada',
            'confirmada_at' => null,
        ]);

        return new ReservaResource($reserva->load(['franjaTurno.servicio', 'servicio']));
    }

    public function cancelar(Reserva $reserva)
    {
        if (! in_array($reserva->estado, ['pendiente', 'confirmada'], true)) {
            return response()->json(['message' => 'Esta reserva no puede cancelarse.'], 422);
        }

        $reserva->update([
            'estado' => 'cancelada',
            'confirmada_at' => null,
        ]);

        return new ReservaResource($reserva->load(['franjaTurno.servicio', 'servicio']));
    }
}
