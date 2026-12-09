<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PrendaController;
use App\Http\Controllers\PromocionController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

Route::apiResource('/promocion', PromocionController::class);
Route::apiResource('/cliente', ClienteController::class);
Route::apiResource('/prenda', PrendaController::class);
Route::apiResource('venta', VentaController::class)
    ->only(['index', 'show', 'store', 'destroy'])
    ->parameters(['venta' => 'venta']);
Route::post('venta/{venta}/devolucion', [VentaController::class, 'devolucion']);