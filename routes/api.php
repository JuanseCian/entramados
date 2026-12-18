<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LegajoPenalController;
use App\Http\Controllers\LegajoController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Autocompletado de datos personales (lo usa Género al cargar una persona): sin clave, con límite.
Route::middleware('throttle:30,1')->get('/legajo/{dni}', [LegajoController::class, 'buscarPorDni']);

// Qué DNIs tienen legajo en Entramados: exige la clave en el encabezado API-KEY.
Route::middleware(['api.key', 'throttle:60,1'])->post('/legajos/batch', [LegajoController::class, 'buscarVariosDni']);

// Resumen penal juvenil para sistemas vinculados (Prodenya). Exige la clave en el encabezado API-KEY.
Route::middleware(['api.key', 'throttle:120,1'])->group(function () {
    Route::get('/penal', [LegajoPenalController::class, 'show']);
    Route::post('/penal/{id}/prodenya', [LegajoPenalController::class, 'vincularProdenya'])->whereNumber('id');
});
