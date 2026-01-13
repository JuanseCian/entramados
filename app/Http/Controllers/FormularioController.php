<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Legajo; // Asegúrate de tener un modelo para `legajo`

class FormularioController extends Controller
{
    public function index()
    {
        $legajos = Legajo::all(); // Obtener todos los registros de la tabla `legajo`
        return view('formulario.index', compact('legajos')); // Pasar los datos a la vista `index.blade.php` en la carpeta `formulario`
    }
    
    public function show($id)
    {
        $legajo = Legajo::find($id); // Buscar el registro por ID
        return view('formulario.show', compact('legajo')); // Pasar el dato a la vista `show.blade.php`
    }
}
