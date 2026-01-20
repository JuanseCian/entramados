<?php
use App\Http\Controllers\EstadisticaController;

//no prestar atencion a esta ruta
Route::get('/estadisticas', [EstadisticaController::class, 'index'])
    ->name('estadistica.index');

//Ruta para estadisticas de legajos
Route::get('/estadisticas/legajos', [EstadisticaController::class, 'legajos'])
    ->name('estadistica.legajos');

//Descargar estadisticas de legajos
Route::get('/estadistica/legajos/export', [EstadisticaController::class, 'exportLegajos'])
    ->name('estadistica.legajos.export');

//ruta poara estadisticas de intervenciones
Route::get('/estadisticas/intervenciones', [EstadisticaController::class, 'intervenciones'])
    ->name('estadistica.intervenciones');

//Descargar estadisticas de intervenciones
Route::get('/estadistica/intervenciones/export', [EstadisticaController::class, 'exportIntervenciones'])
    ->name('estadistica.intervenciones.export');

    
Route::post('/estadisticas/legajos/export', [EstadisticaController::class, 'exportLegajos'])
    ->name('estadistica.exportLegajos');