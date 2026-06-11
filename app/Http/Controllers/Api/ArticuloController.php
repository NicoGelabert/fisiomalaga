<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArticuloRequest;
use App\Http\Resources\ArticuloListResource;
use App\Http\Resources\ArticuloResource;
use App\Models\Articulo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticuloController extends Controller
{
    public function index()
    {
        $perPage = request('per_page', 10);
        $search = request('search', '');
        $sortField = request('sort_field', 'created_at');
        $sortDirection = request('sort_direction', 'desc');

        $query = Articulo::query()
            ->where('titulo', 'like', "%{$search}%")
            ->orderBy($sortField, $sortDirection)
            ->paginate($perPage);

        return ArticuloListResource::collection($query);
    }

    public function store(ArticuloRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('imagen')) {
            $data = array_merge($data, $this->saveImagen($request->file('imagen')));
        }

        $articulo = Articulo::create($data);

        return new ArticuloResource($articulo);
    }

    public function show(Articulo $articulo)
    {
        return new ArticuloResource($articulo);
    }

    public function update(ArticuloRequest $request, Articulo $articulo)
    {
        $data = $request->validated();

        if ($request->hasFile('imagen')) {
            if ($articulo->imagen) {
                Storage::disk('public')->delete($articulo->imagen);
            }
            $data = array_merge($data, $this->saveImagen($request->file('imagen')));
        }

        $articulo->update($data);

        return new ArticuloResource($articulo);
    }

    public function destroy(Articulo $articulo)
    {
        if ($articulo->imagen) {
            Storage::disk('public')->delete($articulo->imagen);
        }

        $articulo->delete();

        return response()->noContent();
    }

    private function saveImagen(UploadedFile $file): array
    {
        $path = 'articulos/imagen/' . Str::random(10);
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
