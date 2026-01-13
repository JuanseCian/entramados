<?php

namespace App\Http\Controllers;

use App\Models\ReferenteFamiliar;
use App\Models\Provincia;
use App\Models\Localidad;
use Illuminate\Http\Request;

class EditRefController extends Controller
{

    

public function index()
{
    $referentes = ReferenteFamiliar::all();
    return view('referente_familiar.index', compact('referentes'));
}

    public function edit($id)
    {
        $referente = ReferenteFamiliar::findOrFail($id);
        $provincias = Provincia::all();
        $localidades = Localidad::where('id_provincia', $referente->localidad->id_provincia ?? 0)->get();

        return view('ref.edit', compact('referente', 'provincias', 'localidades'));
    }

   


public function update(Request $request, $id)
{
    $referente = ReferenteFamiliar::findOrFail($id);

    $request->validate([
        'nombre' => 'required|string|max:20',
        'apellido' => 'required|string|max:20',
        'telefono' => 'required|integer',
        'dni' => 'required|integer',
        'edad' => 'nullable|integer',
        'estado_civil' => 'nullable|string|max:20',
        'representante' => 'required|boolean',
        'direccion' => 'required|string|max:50',
        'relacion' => 'nullable|string|max:20',
        'id_localidad' => 'required|integer',
    ]);

    $referente->update($request->all());

    // Redirigir a la página de edición con un mensaje de éxito
    return redirect()->route('ref.edit', $referente->id)->with('success', 'Referente Familiar actualizado con éxito');
}



}
