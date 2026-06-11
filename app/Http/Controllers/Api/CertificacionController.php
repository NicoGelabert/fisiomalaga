<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CertificacionRequest;
use App\Http\Resources\CertificacionListResource;
use App\Http\Resources\CertificacionResource;
use App\Models\Certificacion;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CertificacionController extends Controller
{
    public function index()
    {
        $perPage = request('per_page', 10);
        $search = request('search', '');
        $sortField = request('sort_field', 'orden');
        $sortDirection = request('sort_direction', 'asc');

        $query = Certificacion::query()
            ->where('nombre', 'like', "%{$search}%");

        if (request()->boolean('activo')) {
            $query->where('activo', true);
        }

        $query->orderBy($sortField, $sortDirection)
            ->orderBy('nombre');

        return CertificacionListResource::collection($query->paginate($perPage));
    }

    public function store(CertificacionRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('imagen')) {
            $data = array_merge($data, $this->saveImagen($request->file('imagen')));
        }

        $certificacion = Certificacion::create($data);

        return new CertificacionResource($certificacion);
    }

    public function show(Certificacion $certificacion)
    {
        return new CertificacionResource($certificacion);
    }

    public function update(CertificacionRequest $request, Certificacion $certificacion)
    {
        $data = $request->validated();

        if ($request->hasFile('imagen')) {
            if ($certificacion->imagen) {
                Storage::disk('public')->delete($certificacion->imagen);
            }
            $data = array_merge($data, $this->saveImagen($request->file('imagen')));
        }

        $certificacion->update($data);

        return new CertificacionResource($certificacion);
    }

    public function destroy(Certificacion $certificacion)
    {
        if ($certificacion->imagen) {
            Storage::disk('public')->delete($certificacion->imagen);
        }

        $certificacion->delete();

        return response()->noContent();
    }

    private function saveImagen(UploadedFile $file): array
    {
        $path = 'certificaciones/imagenes/' . Str::random(10);
        Storage::disk('public')->makeDirectory($path);
        $filename = $file->getClientOriginalName();
        Storage::disk('public')->putFileAs($path, $file, $filename);

        return [
            'imagen' => $path . '/' . $filename,
            'imagen_mime' => $file->getClientMimeType(),
            'imagen_size' => $file->getSize(),
        ];
    }
}
