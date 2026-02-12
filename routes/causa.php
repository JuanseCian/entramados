<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CausaController;

Route::get('/causa/create/{legajo}', [CausaController::class, 'create'])
    ->name('causa.create');

Route::get('/causas/{legajo}/{causa}/edit-front', [CausaController::class, 'editFront'])
    ->name('causas.editfront');

Route::put('/causas/{legajo}/{causa}/updatefront',
    [CausaController::class, 'updateFront']
)->name('causas.updatefront');


Route::post('/causa', [CausaController::class, 'store'])->name('causa.store');

Route::prefix('admin/causas')->group(function () {
    Route::get('/', [CausaController::class, 'index'])->name('causas.index');
    Route::get('/create', [CausaController::class, 'createAdmin'])->name('causas.create');
    Route::post('/', [CausaController::class, 'storeAdmin'])->name('causas.store');
    Route::get('/{causa}/edit', [CausaController::class, 'edit'])->name('causas.edit');
    Route::put('/{causa}', [CausaController::class, 'update'])->name('causas.update');
    Route::delete('/{causa}', [CausaController::class, 'destroy'])->name('causas.destroy');
});
