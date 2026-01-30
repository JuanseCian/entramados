<?php


namespace App\Http\Controllers;

use App\Models\ReferenteFamiliar;
use App\Models\Provincia; 
use App\Models\Legajo; 
use App\Models\Localidad;

use Illuminate\Http\Request;

class ReferenteFamiliarController extends Controller
{

    public function create()
    {
        $provincias = Provincia::all();
        $localidades = Localidad::all();
        $legajo_id = $request->legajo_id;

        return view('referente_familiar.create', compact('provincias', 'localidades', 'legajo_id'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'telefono_ref' => preg_replace('/[^0-9+]/', '', $request->telefono_ref),
            'dni_ref'      => preg_replace('/[^0-9]/', '', $request->dni_ref),
        ]);

        $validated = $request->validate([
            'nombre_ref'        => 'required|string|max:20',
            'apellido_ref'      => 'required|string|max:20',
            'telefono_ref'      => 'required|string|max:20',
            'dni_ref'           => 'required|string|max:15',
            'edad_ref'          => 'nullable|integer',
            'estado_civil_ref'  => 'nullable|string|max:20',
            'representante_ref' => 'required|boolean',
            'direccion_ref'     => 'required|string|max:20',
            'relacion_ref'      => 'nullable|string|max:20',
            'id_localidad_ref'  => 'required|exists:localidad,id',
            'legajo_id'         => 'required|exists:legajo,id',
        ]);

        // Crear referente
        $referente = ReferenteFamiliar::create([
            'nombre'        => $validated['nombre_ref'],
            'apellido'      => $validated['apellido_ref'],
            'telefono'      => $validated['telefono_ref'],
            'dni'           => $validated['dni_ref'],
            'edad'          => $validated['edad_ref'] ?? null,
            'estado_civil'  => $validated['estado_civil_ref'] ?? null,
            'representante' => $validated['representante_ref'],
            'direccion'     => $validated['direccion_ref'],
            'relacion'      => $validated['relacion_ref'] ?? null,
            'id_localidad'  => $validated['id_localidad_ref'],
        ]);

        // Asociar al legajo
        $legajo = Legajo::findOrFail($validated['legajo_id']);
        $legajo->referentesFamiliares()->attach($referente->id);

        return response()->json([
            'success' => true,
            'message' => 'Referente familiar agregado correctamente',
            'referente_id' => $referente->id
        ]);
    }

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

        $referenteFamiliar->update($request->all());

        return redirect()->route('referente_familiar.index')->with('success', 'Referente Familiar actualizado con éxito');
    }

public function getLocalidades($provincia_id)
{
    $localidades = Localidad::where('id_provincia', $provincia_id)->get();
    return response()->json($localidades);
}
public function index()
{
    $referentes = ReferenteFamiliar::all();

    return view('referente_familiar.index', compact('referentes'));
}


}
