<?php
use App\Http\Controllers\DerivadoController;

Route::resource('derivado', DerivadoController::class)->except(['show']);
