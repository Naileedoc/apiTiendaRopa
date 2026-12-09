<?php

namespace App\Http\Controllers;

use App\Http\Requests\PromocionRequest;
use App\Http\Resources\PromocionResource;
use App\Http\Responses\ApiResponse;
use App\Models\Promocion;
use Exception;
use Illuminate\Support\Facades\Log;

class PromocionController extends Controller
{
    public function index()
    {
        try {
            return ApiResponse::paginated(
                'Listado de promociones',
                Promocion::orderBy('fecha', 'desc')->paginate(15),
                PromocionResource::class
            );
        } catch (Exception $e) {
            Log::error('Error al listar promociones', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el listado de promociones', 500);
        }
    }

    public function store(PromocionRequest $request)
    {
        try {
            $promocion = Promocion::create($request->validated())->refresh();
            return ApiResponse::success('Promoción creada correctamente', 201, new PromocionResource($promocion));
        } catch (Exception $e) {
            Log::error('Error al crear promoción', ['exception' => $e]);
            return ApiResponse::error('No se pudo crear la promoción', 500);
        }
    }

    public function show(Promocion $promocion)
    {
        return ApiResponse::success('Información de la promoción', 200, new PromocionResource($promocion));
    }

    public function update(PromocionRequest $request, Promocion $promocion)
    {
        try {
            $promocion->update($request->validated());
            return ApiResponse::success('Promoción actualizada correctamente', 200, new PromocionResource($promocion->refresh()));
        } catch (Exception $e) {
            Log::error('Error al actualizar promoción', ['exception' => $e]);
            return ApiResponse::error('No se pudo actualizar la promoción', 500);
        }
    }

    public function destroy(Promocion $promocion)
    {
        try {
            $promocion->delete();
            return ApiResponse::success('Promoción eliminada correctamente', 200);
        } catch (Exception $e) {
            Log::error('Error al eliminar promoción', ['exception' => $e]);
            return ApiResponse::error('No se pudo eliminar la promoción', 500);
        }
    }
}