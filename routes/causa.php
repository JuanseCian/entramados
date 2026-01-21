<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CausaController;

Route::get('/causa/create/{legajo}', [CausaController::class, 'create'])
    ->name('causa.create');

Route::post('/causa', [CausaController::class, 'store'])->name('causa.store');