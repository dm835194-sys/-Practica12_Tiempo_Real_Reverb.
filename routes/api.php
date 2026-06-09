<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PedidoController; // <-- Aquí está la nueva importación
use App\Http\Controllers\CategoriaController; // Importación para categorías
use Illuminate\Support\Facades\Broadcast;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Rutas públicas de autenticación
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rutas públicas para ver el catálogo
Route::get('/productos', [ProductoController::class, 'index']);
Route::get('/productos/{producto}', [ProductoController::class, 'show']);

// Rutas para consultar categorías y filtrar productos
Route::apiResource('categorias', CategoriaController::class)->only(['index']);
Route::get('categorias/{categoria}/productos', [CategoriaController::class, 'productos']);

// Rutas protegidas (requieren estar logueado con Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Rutas protegidas de productos
    Route::post('/productos', [ProductoController::class, 'store']);
    Route::put('/productos/{producto}', [ProductoController::class, 'update']);
    Route::delete('/productos/{producto}', [ProductoController::class, 'destroy']);
    
    // Para crear el pedido
    Route::post('/pedidos', [PedidoController::class, 'store']);
    // Para el polling (consultar el estado)
    Route::get('/pedidos/{pedido}', [PedidoController::class, 'show']);
    
    // Autorizar WebSockets mediante la API y Sanctum
Broadcast::routes(['middleware' => ['auth:sanctum']]);
});