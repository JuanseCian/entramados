<?php


namespace App\Http\Controllers;

use App\Models\ReferenteFamiliar;
use App\Models\Provincia; 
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
    // Normalizar teléfono (solo números y +)
    $request->merge([
        'telefono_ref' => preg_replace('/[^0-9+]/', '', $request->telefono_ref)
    ]);

    // Validación
    $validator = Validator::make($request->all(), [
        'nombre_ref'        => 'required|string|max:20',
        'apellido_ref'      => 'required|string|max:20',
        'telefono_ref'      => 'required|string|max:20',
        'dni_ref'           => 'required|string|max:10',
        'edad_ref'          => 'nullable|integer',
        'estado_civil_ref'  => 'nullable|string|max:20',
        'representante'     => 'required|in:0,1',
        'direccion_ref'     => 'required|string|max:20',
        'relacion_ref'      => 'nullable|string|max:20',
        'id_localidad_ref'  => 'required|exists:localidades,id',
        'legajo_id'         => 'nullable|integer',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors'  => $validator->errors(),
        ], 422);
    }

    DB::beginTransaction();

    try {
        // Crear referente familiar
        $referente = ReferenteFamiliar::create([
            'nombre'        => $request->nombre_ref,
            'apellido'      => $request->apellido_ref,
            'telefonoref'   => $request->telefono_ref,
            'dni'           => $request->dni_ref,
            'edad'          => $request->edad_ref,
            'estado_civil'  => $request->estado_civil_ref,
            'direccion'     => $request->direccion_ref,
            'relacion'      => $request->relacion_ref,
            'id_localidad'  => $request->id_localidad_ref,
            'representante' => $request->representante,
        ]);

        // Asociar al legajo si corresponde
        if ($request->legajo_id) {
            $legajo = Legajo::find($request->legajo_id);
            if ($legajo) {
                $legajo->id_referente_familiar = $referente->id;
                $legajo->save();
            }
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'id'      => $referente->id,
        ]);

    } catch (\Exception $e) {
        DB::rollBack();

        return response()->json([
            'success' => false,
            'message' => 'Error al guardar el referente familiar',
        ], 500);
    }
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
            'nombre_ref' => 'required|string|max:20',
            'apellido_ref' => 'required|string|max:20',
            'telefono_ref' => 'required|string|max:20',
            'dni_ref' => 'required|integer',
            'edad_ref' => 'nullable|integer',
            'estado_civil_ref' => 'nullable|string|max:20',
            'representante' => 'required|boolean',
            'direccion_ref' => 'required|string|max:20',
            'relacion_ref' => 'nullable|string|max:20',
            'id_localidad_ref' => 'required|integer',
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
