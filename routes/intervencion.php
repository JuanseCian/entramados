<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IntervencionController;

Route::get('/intervencion/create/{legajo}', [IntervencionController::class, 'create'])
    ->name('intervencion.create');

Route::post('/intervencion/store', [IntervencionController::class, 'store'])
    ->name('intervencion.store');

Route::get('/intervenciones/{intervencion}/edit', 
        [IntervencionController::class, 'edit']
    )->name('intervenciones.edit');

    Route::put('/intervenciones/{intervencion}', 
        [IntervencionController::class, 'update']
    )->name('intervenciones.update');
