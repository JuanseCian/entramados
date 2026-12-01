<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarrioController;
use App\Http\Controllers\CudController;
use App\Http\Controllers\EditRefController;
use App\Http\Controllers\EncargadoController;
use App\Http\Controllers\LegajoController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\ProblematicaController;
use App\Http\Controllers\ReferenteFamiliarController;
use App\Http\Controllers\RegistrosEliminadosController;
use App\Http\Controllers\SubProblematicaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// 1. Redirección automática al abrir el proyecto
Route::get('/', function () {
    return redirect()->route('login');
});

// 2. Asegúrate de que tus funciones de vista apunten al archivo donde hiciste la "carta"
// Si unificaste login y register en un solo archivo (ej: auth.blade.php), cámbialo aquí:
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::get('/registro', [AuthController::class, 'showRegistrationForm'])->name('registro');

Route::get('/home', function () {
    return view('home');
})->name('home')->middleware('auth', 'role:2,3,4');
Route::get('/search', [LegajoController::class, 'search'])->name('search')->middleware('auth', 'role:2,3,4');

Route::get('/registro', [AuthController::class, 'showRegistrationForm'])->name('registro');
Route::post('/registro', [AuthController::class, 'register'])->name('registro.submit');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit')->withoutMiddleware('auth', 'role');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->withoutMiddleware('auth', 'role');

Route::middleware('auth')->group(function () {
    Route::middleware('role:2,4')->group(function () {
        Route::get('/usuarios-pendientes', [AdminController::class, 'usuariosPendientes'])->name('usuarios.pendientes');
        Route::post('/aprobar-usuario/{id}', [AdminController::class, 'aprobarUsuario'])->name('aprobar.usuario');
        Route::resource('problematicas', ProblematicaController::class);
        Route::resource('subproblematicas', SubProblematicaController::class);
        Route::resource('encargado', EncargadoController::class);
        Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
        Route::get('/usuarios/{id}/editar', [UserController::class, 'edit'])->name('usuarios.edit');
        Route::put('/usuarios/{id}', [UserController::class, 'update'])->name('usuarios.update');
        Route::delete('/usuarios/{id}', [UserController::class, 'destroy'])->name('usuarios.destroy');

    });
});

Route::middleware('auth')->group(function () {
    Route::middleware('role:2,3,4')->group(function () {
        Route::get('/get-localidades/{provincia_id}', [ReferenteFamiliarController::class, 'getLocalidades']);
        Route::resource('referente_familiar', ReferenteFamiliarController::class)->only([
            'create', 'store',
        ]);
        Route::resource('legajo', LegajoController::class)->only([
            'create', 'store',
        ]);
        Route::get('/get-sub-problematicas/{problematica_id}', [LegajoController::class, 'getSubProblematicas']);
    });
    // Ruta para mostrar la lista de legajos (GET)
    Route::get('/legajos', [LegajoController::class, 'index'])->name('legajos.index');
    Route::post('/legajo', [LegajoController::class, 'store'])->name('legajo.store');

});

// Rutas públicas: validaciones del formulario de registro y recuperación de contraseña
Route::post('/validate-username', [AuthController::class, 'validateUsername'])->name('validate.username');
Route::post('/validate-email', [AuthController::class, 'validateEmail'])->name('validate.email');
require __DIR__.'/passreset.php';

// Todo lo demás requiere sesión iniciada y nivel 2, 3 o 4
Route::middleware(['auth', 'role:2,3,4'])->group(function () {

    Route::get('/admin/legajo', [LegajoController::class, 'index'])->name('admin.legajo');

    // routes/web.php
    Route::middleware(['auth'])->group(function () {
        Route::resource('legajo', LegajoController::class);
    });
    Route::get(
        '/legajo/{legajo}/descargar-zip',
        [PdfController::class, 'descargarZipPorLegajo']
    )->name('legajo.descargar.zip');
    Route::get('/legajo/{legajo}/actas', [PdfController::class, 'listarPorLegajo'])
        ->name('actas.listar');
    Route::get('/imagen/descargar', [PdfController::class, 'descargarImagen'])
        ->name('imagen.descargar');

    Route::get('/cud/{id}/descargar', [CudController::class, 'descargar'])
        ->name('cud.descargar');

    Route::get('/actas/{acta}/descargar', [PdfController::class, 'descargarActa'])
        ->name('actas.descargar');

    Route::resource('referente_familiar', ReferenteFamiliarController::class);
    Route::get('referente_familiar/{id}/edit', [ReferenteFamiliarController::class, 'edit'])->name('referente_familiar.edit');

    Route::middleware(['auth'])->group(function () {
        Route::resource('barrio', BarrioController::class);
    });
    Route::get('/get-barrios', [LegajoController::class, 'getBarrios'])->name('getBarrios');

    Route::post('/validate-dni', [LegajoController::class, 'validateDni'])->name('validate.dni');
    Route::post('/validate-numero', [LegajoController::class, 'validateNumero'])->name('validate.numero');
    Route::delete('/problematicas/check/{id}', [ProblematicaController::class, 'checkDeletable']);

    Route::resource('registros_eliminados', RegistrosEliminadosController::class);

    // Rutas para CUD
    Route::get('/cud/create', [CudController::class, 'create'])->name('cud.create');
    Route::post('/cud', [CudController::class, 'store'])->name('cud.store');
    Route::get('/legajo/{id}', [LegajoController::class, 'show']);
    Route::get('/cud/{id}/edit', [CudController::class, 'edit'])->name('cud.edit');
    Route::put('/cud/{id}/update', [CudController::class, 'update'])->name('cud.update');
    Route::patch('/cud/{id}/update', [CudController::class, 'update'])->name('cud.update');
    Route::get('/cud/{id}/edit', [CudController::class, 'edit'])->name('cud.edit');

    // rutas para referente edit

    Route::get('/referente_familiar/{id}/edit', [EditRefController::class, 'edit'])->name('ref.edit');
    Route::get('/legajo/{id}/edit', [LegajoController::class, 'edit'])->name('legajo.edit');
    Route::get('/ref/{id}/edit', [EditRefController::class, 'edit'])->name('ref.edit');

    Route::put('/ref/{id}', [EditRefController::class, 'update'])->name('ref.update');
    Route::get('/referente_familiar', [EditRefController::class, 'index'])->name('ref.index');
    // rutas para barrios
    Route::get('/get-barrios/{localidad_id}', [LegajoController::class, 'getBarrios']);
    Route::get('/get-sub-problematicas/{problematica_id}', [LegajoController::class, 'getSubProblematicas']);
    Route::get('/imagen/ver', [PdfController::class, 'verImagen'])
        ->name('imagen.ver');
    // rutas de Intervencion
    require __DIR__.'/intervencion.php';

    // rutas de TipoIntervencion
    require __DIR__.'/tipointervencion.php';

    // rutas de Derivacion
    require __DIR__.'/derivacion.php';

    // rutas de Derivado (derivaciones recibidas)
    require __DIR__.'/Derivado.php';

    // rutas de Estadistica
    require __DIR__.'/estadistica.php';

    // rutas de Genero
    require __DIR__.'/genero.php';

    // rutas de ZonaBarrio
    require __DIR__.'/zonabarrio.php';

    // rutas de Intervencion
    require __DIR__.'/causa.php';

    // rutas de Organismo
    require __DIR__.'/organismo.php';

    // rutas de Escolaridad
    require __DIR__.'/escolaridades.php';
});
