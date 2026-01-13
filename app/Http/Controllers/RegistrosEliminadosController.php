<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegistrosEliminados;

class RegistrosEliminadosController extends Controller
{
    public function index()
    {
        // Obtiene todos los registros eliminados
        $registrosEliminados = RegistrosEliminados::all()->map(function ($registro) {
            // Decodifica el JSON del campo 'registro'
            $datosRegistro = json_decode($registro->registro);
            
            // Extrae los datos que necesitas: dni, nombre, apellido
            $registro->dni = $datosRegistro->dni ?? 'N/A'; // Usa 'N/A' si no existe el campo
            $registro->nombre = $datosRegistro->nombre ?? 'N/A';
            $registro->apellido = $datosRegistro->apellido ?? 'N/A';

            return $registro;
        });
        
        // Retorna la vista con los registros eliminados procesados
        return view('registros_eliminados.index', compact('registrosEliminados'));
    }

    public function show($id)
    {
        // Encuentra un registro eliminado por su ID
        $registro = RegistrosEliminados::findOrFail($id);

        // Retorna la vista con la información del registro eliminado
        return view('registros_eliminados.show', compact('registro'));
    }

    // Método para eliminar permanentemente un registro eliminado
    public function destroy($id)
    {
        // Encuentra el registro eliminado por su ID
        $registroEliminado = RegistrosEliminados::findOrFail($id);
    
        // Obtiene el nombre de la tabla y el registro que se desea eliminar
        $nombreTabla = $registroEliminado->tabla;
        $registroId = json_decode($registroEliminado->registro)->id; // Suponiendo que el registro está en formato JSON
    
        // Elimina el registro de la tabla correspondiente
        $modelo = 'App\\Models\\' . ucfirst($nombreTabla); // Crea el nombre del modelo a partir del nombre de la tabla
        if (class_exists($modelo)) {
            $modelo::where('id', $registroId)->delete();
        }
    
        // Elimina el registro de la tabla de registros eliminados
        $registroEliminado->delete();
    
        return redirect()->route('registros_eliminados.index')->with('success', 'Registro eliminado permanentemente de todas las tablas.');
    }
    
}
