<?php
use App\Http\Controllers\EstadisticaController;


Route::get('/estadisticas', [EstadisticaController::class, 'index'])
    ->name('estadistica.index');

Route::get('/estadisticas/legajos', [EstadisticaController::class, 'legajos'])
    ->name('estadistica.legajos');

Route::get('/estadisticas/intervenciones', [EstadisticaController::class, 'intervenciones'])
    ->name('estadistica.intervenciones');

//Descargar estadisticas
Route::get('/estadistica/intervenciones/export', [EstadisticaController::class, 'exportIntervenciones'])
    ->name('estadistica.intervenciones.export');