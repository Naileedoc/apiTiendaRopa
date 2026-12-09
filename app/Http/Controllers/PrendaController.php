<?php

namespace App\Http\Controllers;

use App\Http\Requests\PrendaRequest;
use App\Http\Resources\PrendaResource;
use App\Http\Responses\ApiResponse;
use App\Models\Prenda;
use Exception;
use Illuminate\Support\Facades\Log;

class PrendaController extends Controller
{
    public function index()
    {
        try {
            return ApiResponse::paginated(
                'Listado de prendas',
                Prenda::orderBy('sku')->paginate(15),
                PrendaResource::class
            );
        } catch (Exception $e) {
            Log::error('Error al listar prendas', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el listado de prendas', 500);
        }
    }

    public function store(PrendaRequest $request)
    {
        try {
            $prenda = Prenda::create($request->validated())->refresh();
            return ApiResponse::success('Prenda creada correctamente', 201, new PrendaResource($prenda));
        } catch (Exception $e) {
            Log::error('Error al crear prenda', ['exception' => $e]);
            return ApiResponse::error('No se pudo crear la prenda', 500);
        }
    }

    public function show(Prenda $prenda)
    {
        return ApiResponse::success('Información de la prenda', 200, new PrendaResource($prenda));
    }

    public function update(PrendaRequest $request, Prenda $prenda)
    {
        try {
            $prenda->update($request->validated());
            return ApiResponse::success('Prenda actualizada correctamente', 200, new PrendaResource($prenda->refresh()));
        } catch (Exception $e) {
            Log::error('Error al actualizar prenda', ['exception' => $e]);
            return ApiResponse::error('No se pudo actualizar la prenda', 500);
        }
    }

    public function destroy(Prenda $prenda)
    {
        try {
            if ($prenda->detalles()->exists()) {
                return ApiResponse::error('No se puede eliminar una prenda con ventas registradas', 409);
            }

            $prenda->delete();
            return ApiResponse::success('Prenda eliminada correctamente', 200);
        } catch (Exception $e) {
            Log::error('Error al eliminar prenda', ['exception' => $e]);
            return ApiResponse::error('No se pudo eliminar la prenda', 500);
        }
    }
}