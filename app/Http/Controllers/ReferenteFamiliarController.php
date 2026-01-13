<?php


namespace App\Http\Controllers;

use App\Models\ReferenteFamiliar;
use App\Models\Provincia; // Si tienes un modelo Provincia
use App\Models\Localidad;

use Illuminate\Http\Request;

class ReferenteFamiliarController extends Controller
{
   // ReferenteFamiliarController.php

public function create()
{
    $provincias = Provincia::all(); // Obtener todas las provincias
    $localidades = Localidad::all(); // Obtener todas las localidades (o según la provincia seleccionada)

    return view('referente_familiar.create', compact('provincias', 'localidades'));
}


    public function store(Request $request)
    {
        // Validar los datos del formulario
        $request->validate([
            'nombre' => 'required|string|max:20',
            'apellido' => 'required|string|max:20',
            'telefono' => 'required|integer',
            'dni' => 'required|integer',
            'edad' => 'nullable|integer',
            'estado_civil' => 'nullable|string|max:20',
            'representante' => 'required|boolean',
            'direccion' => 'required|string|max:20',
            'relacion' => 'nullable|string|max:20',
            'id_localidad' => 'required|integer',
        ]);

        // Crear un nuevo referente familiar
        $referente = ReferenteFamiliar::create($request->all());

        // Redirigir con un mensaje de éxito
        return response()->json(['success' => true, 'id' => $referente->id]);

        //return redirect()->route('referente_familiar.index')->with('success', 'Referente Familiar creado con éxito');
    }
   // ReferenteFamiliarController.php

public function edit($id)
{
    $referente = ReferenteFamiliar::findOrFail($id);
    $provincias = Provincia::all();
    $localidades = Localidad::where('provincia_id', $referente->id_provincia)->get();

    return view('referente_familiar.edit', compact('referente', 'provincias', 'localidades'));
}

    

    public function update(Request $request, $id)
    {
        $referenteFamiliar = ReferenteFamiliar::findOrFail($id);

        // Validar los datos del formulario
        $request->validate([
            'nombre' => 'required|string|max:20',
            'apellido' => 'required|string|max:20',
            'telefono' => 'required|integer',
            'dni' => 'required|integer',
            'edad' => 'nullable|integer',
            'estado_civil' => 'nullable|string|max:20',
            'representante' => 'required|boolean',
            'direccion' => 'required|string|max:20',
            'relacion' => 'nullable|string|max:20',
            'id_localidad' => 'required|integer',
        ]);

        // Actualizar el referente familiar
        $referenteFamiliar->update($request->all());

        return redirect()->route('referente_familiar.index')->with('success', 'Referente Familiar actualizado con éxito');
    }
    // ReferenteFamiliarController.php
    // app/Http/Controllers/ReferenteFamiliarController.php
public function getLocalidades($provincia_id)
{
    $localidades = Localidad::where('id_provincia', $provincia_id)->get();
    return response()->json($localidades);
}
public function index()
{
    // Obtener todos los registros de ReferenteFamiliar
    $referentes = ReferenteFamiliar::all();

    // Retornar la vista con los datos
    return view('referente_familiar.index', compact('referentes'));
}


}
