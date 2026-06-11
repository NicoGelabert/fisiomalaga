<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TallerRequest;
use App\Http\Resources\TallerListResource;
use App\Http\Resources\TallerResource;
use App\Models\Taller;
use App\Models\TallerImagen;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TallerController extends Controller
{
    public function index()
    {
        $perPage = request('per_page', 10);
        $search = request('search', '');
        $sortField = request('sort_field', 'created_at');
        $sortDirection = request('sort_direction', 'desc');

        $query = Taller::query()
            ->where('nombre', 'like', "%{$search}%")
            ->orderBy($sortField, $sortDirection)
            ->paginate($perPage);

        return TallerListResource::collection($query);
    }

    public function store(TallerRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('imagen')) {
            $data = array_merge($data, $this->saveImagen($request->file('imagen')));
        }

        $taller = Taller::create($data);

        if ($request->hasFile('imagenes')) {
            $this->saveGaleria($taller, $request->file('imagenes'));
        }

        return new TallerResource($taller->load(['imagenes']));
    }

    public function show(Taller $taller)
    {
        return new TallerResource($taller->load(['imagenes']));
    }

    public function update(TallerRequest $request, Taller $taller)
    {
        $data = $request->validated();

        if ($request->hasFile('imagen')) {
            if ($taller->imagen) {
                Storage::disk('public')->delete($taller->imagen);
            }
            $data = array_merge($data, $this->saveImagen($request->file('imagen')));
        }

        $taller->update($data);

        if ($request->hasFile('imagenes')) {
            $this->saveGaleria($taller, $request->file('imagenes'));
        }

        return new TallerResource($taller->load(['imagenes']));
    }

    public function destroy(Taller $taller)
    {
        if ($taller->imagen) {
            Storage::disk('public')->delete($taller->imagen);
        }

        foreach ($taller->imagenes as $imagen) {
            Storage::disk('public')->delete($imagen->ruta);
        }

        $taller->delete();

        return response()->noContent();
    }

    private function saveImagen(UploadedFile $file): array
    {
        $path = 'talleres/imagenes/' . Str::random(10);
        Storage::disk('public')->makeDirectory($path);
        $filename = $file->getClientOriginalName();
        Storage::disk('public')->putFileAs($path, $file, $filename);

        return [
            'imagen' => $path . '/' . $filename,
            'imagen_mime' => $file->getClientMimeType(),
            'imagen_size' => $file->getSize(),
        ];
    }

    private function saveGaleria(Taller $taller, array $files): void
    {
        foreach ($files as $index => $file) {
            $path = 'talleres/' . $taller->id . '/galeria/' . Str::random(10);
            Storage::disk('public')->makeDirectory($path);
            $filename = $file->getClientOriginalName();
            Storage::disk('public')->putFileAs($path, $file, $filename);

            TallerImagen::create([
                'taller_id' => $taller->id,
                'ruta' => $path . '/' . $filename,
                'mime' => $file->getClientMimeType(),
                'size' => $file->getSize(),
                'orden' => $index,
            ]);
        }
    }
}
