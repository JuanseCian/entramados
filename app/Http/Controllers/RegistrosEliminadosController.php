<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegistrosEliminados;

class RegistrosEliminadosController extends Controller
{
    public function index()
    {
        
        $registrosEliminados = RegistrosEliminados::all()->map(function ($registro) {
         
            $datosRegistro = json_decode($registro->registro);

            $registro->dni = $datosRegistro->dni ?? 'N/A'; 
            $registro->nombre = $datosRegistro->nombre ?? 'N/A';
            $registro->apellido = $datosRegistro->apellido ?? 'N/A';

            return $registro;
        });
        

        return view('registros_eliminados.index', compact('registrosEliminados'));
    }

    public function show($id)
    {

        $registro = RegistrosEliminados::findOrFail($id);

        return view('registros_eliminados.show', compact('registro'));
    }

    public function destroy($id)
    {
        
        $registroEliminado = RegistrosEliminados::findOrFail($id);
    
        $nombreTabla = $registroEliminado->tabla;
        $registroId = json_decode($registroEliminado->registro)->id; 

        $modelo = 'App\\Models\\' . ucfirst($nombreTabla); 
        if (class_exists($modelo)) {
            $modelo::where('id', $registroId)->delete();
        }

        $registroEliminado->delete();
    
        return redirect()->route('registros_eliminados.index')->with('success', 'Registro eliminado permanentemente de todas las tablas.');
    }
    
}
