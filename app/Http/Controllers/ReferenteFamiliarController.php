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
            'legajo_id' => 'nullable|integer'
        ]);

        $referente = ReferenteFamiliar::create($request->only([
            'nombre','apellido','telefono','dni','edad','estado_civil',
            'direccion','relacion','id_localidad','representante'
        ]));

        if ($request->legajo_id) {
            $legajo = \App\Models\Legajo::find($request->legajo_id);
            if ($legajo) {
                $legajo->id_referente_familiar = $referente->id;
                $legajo->save();
            }
        }

        return response()->json([
            'success' => true,
            'id' => $referente->id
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
