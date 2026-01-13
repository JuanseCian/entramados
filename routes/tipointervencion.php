<?php
use App\Http\Controllers\TipoIntervencionController;

Route::resource('tipo_intervencion', TipoIntervencionController::class)
    ->except(['show']);