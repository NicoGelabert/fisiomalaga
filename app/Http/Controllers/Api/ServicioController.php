<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServicioRequest;
use App\Http\Resources\ServicioListResource;
use App\Http\Resources\ServicioResource;
use App\Models\Servicio;
use App\Models\ServicioImagen;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServicioController extends Controller
{
    public function index()
    {
        $perPage = request('per_page', 10);
        $search = request('search', '');
        $sortField = request('sort_field', 'created_at');
        $sortDirection = request('sort_direction', 'desc');

        $query = Servicio::query()
            ->with('especialidad')
            ->where('nombre', 'like', "%{$search}%");

        if (request()->boolean('activo')) {
            $query->where('activo', true);
        }

        $query->orderBy($sortField, $sortDirection);

        return ServicioListResource::collection($query->paginate($perPage));
    }

    public function store(ServicioRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('imagen')) {
            $data = array_merge($data, $this->saveImagen($request->file('imagen')));
        }

        $servicio = Servicio::create($data);

        if ($request->hasFile('imagenes')) {
            $this->saveGaleria($servicio, $request->file('imagenes'));
        }

        return new ServicioResource($servicio->load(['especialidad', 'imagenes']));
    }

    public function show(Servicio $servicio)
    {
        return new ServicioResource($servicio->load(['especialidad', 'imagenes']));
    }

    public function update(ServicioRequest $request, Servicio $servicio)
    {
        $data = $request->validated();

        if ($request->hasFile('imagen')) {
            if ($servicio->imagen) {
                Storage::disk('public')->delete($servicio->imagen);
            }
            $data = array_merge($data, $this->saveImagen($request->file('imagen')));
        }

        $servicio->update($data);

        if ($request->hasFile('imagenes')) {
            $this->saveGaleria($servicio, $request->file('imagenes'));
        }

        return new ServicioResource($servicio->load(['especialidad', 'imagenes']));
    }

    public function destroy(Servicio $servicio)
    {
        if ($servicio->imagen) {
            Storage::disk('public')->delete($servicio->imagen);
        }

        foreach ($servicio->imagenes as $imagen) {
            Storage::disk('public')->delete($imagen->ruta);
        }

        $servicio->delete();

        return response()->noContent();
    }

    private function saveImagen(UploadedFile $file): array
    {
        $path = 'servicios/imagenes/' . Str::random(10);
        Storage::disk('public')->makeDirectory($path);
        $filename = $file->getClientOriginalName();
        Storage::disk('public')->putFileAs($path, $file, $filename);

        return [
            'imagen' => $path . '/' . $filename,
            'imagen_mime' => $file->getClientMimeType(),
            'imagen_size' => $file->getSize(),
        ];
    }

    private function saveGaleria(Servicio $servicio, array $files): void
    {
        foreach ($files as $index => $file) {
            $path = 'servicios/' . $servicio->id . '/galeria/' . Str::random(10);
            Storage::disk('public')->makeDirectory($path);
            $filename = $file->getClientOriginalName();
            Storage::disk('public')->putFileAs($path, $file, $filename);

            ServicioImagen::create([
                'servicio_id' => $servicio->id,
                'ruta' => $path . '/' . $filename,
                'mime' => $file->getClientMimeType(),
                'size' => $file->getSize(),
                'orden' => $index,
            ]);
        }
    }
}
