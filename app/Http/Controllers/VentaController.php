<?php

namespace App\Http\Controllers;

use App\Http\Requests\DevolucionRequest;
use App\Http\Requests\VentaRequest;
use App\Http\Resources\VentaResource;
use App\Http\Responses\ApiResponse;
use App\Models\Prenda;
use App\Models\Venta;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VentaController extends Controller
{
    const RELACIONES = ['cliente', 'detalles.prenda'];

    public function index()
    {
        try {
            return ApiResponse::paginated(
                'Listado de ventas',
                Venta::with(self::RELACIONES)->orderBy('fecha', 'desc')->paginate(15),
                VentaResource::class
            );
        } catch (Exception $e) {
            Log::error('Error al listar ventas', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el listado de ventas', 500);
        }
    }

    public function store(VentaRequest $request)
    {
        try {
            $datos = $request->validated();

            $venta = DB::transaction(function () use ($datos) {
                $ids = collect($datos['items'])->pluck('prenda_id');

                // Bloquea las filas: dos ventas simultáneas no pueden vender la misma existencia
                $prendas = Prenda::whereIn('id', $ids)->lockForUpdate()->get()->keyBy('id');

                foreach ($datos['items'] as $item) {
                    if ($prendas[$item['prenda_id']]->stock < $item['cantidad']) {
                        return null;
                    }
                }

                $venta = Venta::create([
                    'cliente_id' => $datos['cliente_id'],
                    'fecha' => $datos['fecha'],
                    'total' => 0,
                ]);

                $total = 0;
                foreach ($datos['items'] as $item) {
                    $prenda = $prendas[$item['prenda_id']];

                    $venta->detalles()->create([
                        'prenda_id' => $prenda->id,
                        'cantidad' => $item['cantidad'],
                        'precio_unitario' => $prenda->precio,
                    ]);

                    $prenda->decrement('stock', $item['cantidad']);
                    $total += $prenda->precio * $item['cantidad'];
                }

                $venta->update(['total' => round($total, 2)]);

                return $venta;
            });

            if ($venta === null) {
                return ApiResponse::error('Una o más prendas no tienen existencias suficientes', 422);
            }

            return ApiResponse::success(
                'Venta registrada correctamente',
                201,
                new VentaResource($venta->load(self::RELACIONES))
            );
        } catch (Exception $e) {
            Log::error('Error al registrar venta', ['exception' => $e]);
            return ApiResponse::error('No se pudo registrar la venta', 500);
        }
    }

    public function show(Venta $venta)
    {
        return ApiResponse::success(
            'Información de la venta',
            200,
            new VentaResource($venta->load(self::RELACIONES))
        );
    }

    // Cancelar una venta: regresa al stock lo que no se había devuelto
    public function destroy(Venta $venta)
    {
        try {
            DB::transaction(function () use ($venta) {
                foreach ($venta->detalles as $d) {
                    $pendiente = $d->cantidad - $d->cantidad_devuelta;
                    if ($pendiente > 0) {
                        Prenda::where('id', $d->prenda_id)->increment('stock', $pendiente);
                    }
                }
                $venta->delete();
            });

            return ApiResponse::success('Venta cancelada correctamente', 200);
        } catch (Exception $e) {
            Log::error('Error al cancelar venta', ['exception' => $e]);
            return ApiResponse::error('No se pudo cancelar la venta', 500);
        }
    }

    // Devolución parcial o total, prenda por prenda
    public function devolucion(DevolucionRequest $request, Venta $venta)
    {
        try {
            $datos = $request->validated();

            $correcto = DB::transaction(function () use ($venta, $datos) {
                foreach ($datos['items'] as $item) {
                    $detalle = $venta->detalles()
                        ->where('prenda_id', $item['prenda_id'])
                        ->lockForUpdate()
                        ->first();

                    $pendiente = $detalle->cantidad - $detalle->cantidad_devuelta;
                    if ($item['cantidad'] > $pendiente) {
                        return false;
                    }

                    $detalle->increment('cantidad_devuelta', $item['cantidad']);

                    if (array_key_exists('observaciones', $datos)) {
                        $detalle->update(['observaciones' => $datos['observaciones']]);
                    }

                    Prenda::where('id', $item['prenda_id'])->increment('stock', $item['cantidad']);
                }

                return true;
            });

            if (! $correcto) {
                return ApiResponse::error('La cantidad a devolver es mayor a la comprada', 422);
            }

            return ApiResponse::success(
                'Devolución registrada correctamente',
                200,
                new VentaResource($venta->refresh()->load(self::RELACIONES))
            );
        } catch (Exception $e) {
            Log::error('Error al registrar devolución', ['exception' => $e]);
            return ApiResponse::error('No se pudo registrar la devolución', 500);
        }
    }
}