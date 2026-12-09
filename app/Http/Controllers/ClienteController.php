<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClienteRequest;
use App\Http\Resources\ClienteResource;
use App\Http\Responses\ApiResponse;
use App\Models\Cliente;
use Exception;
use Illuminate\Support\Facades\Log;

class ClienteController extends Controller
{
    public function index()
    {
        try {
            return ApiResponse::paginated(
                'Listado de clientes',
                Cliente::orderBy('nombre')->paginate(15),
                ClienteResource::class
            );
        } catch (Exception $e) {
            Log::error('Error al listar clientes', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el listado de clientes', 500);
        }
    }

    public function store(ClienteRequest $request)
    {
        try {
            $cliente = Cliente::create($request->validated())->refresh();
            return ApiResponse::success('Cliente creado correctamente', 201, new ClienteResource($cliente));
        } catch (Exception $e) {
            Log::error('Error al crear cliente', ['exception' => $e]);
            return ApiResponse::error('No se pudo crear el cliente', 500);
        }
    }

    public function show(Cliente $cliente)
    {
        return ApiResponse::success('Información del cliente', 200, new ClienteResource($cliente->load('ventas')));
    }

    public function update(ClienteRequest $request, Cliente $cliente)
    {
        try {
            $cliente->update($request->validated());
            return ApiResponse::success('Cliente actualizado correctamente', 200, new ClienteResource($cliente->refresh()));
        } catch (Exception $e) {
            Log::error('Error al actualizar cliente', ['exception' => $e]);
            return ApiResponse::error('No se pudo actualizar el cliente', 500);
        }
    }

    public function destroy(Cliente $cliente)
    {
        try {
            if ($cliente->ventas()->exists()) {
                return ApiResponse::error('No se puede eliminar un cliente con ventas registradas', 409);
            }

            $cliente->delete();
            return ApiResponse::success('Cliente eliminado correctamente', 200);
        } catch (Exception $e) {
            Log::error('Error al eliminar cliente', ['exception' => $e]);
            return ApiResponse::error('No se pudo eliminar el cliente', 500);
        }
    }
}