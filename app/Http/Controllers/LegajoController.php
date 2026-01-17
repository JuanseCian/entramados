<?php

namespace App\Http\Controllers;

use App\Models\Legajo; 
use App\Models\Localidad; 
use App\Models\Barrio; 
use App\Models\Cud;
use App\Models\Encargado;
use App\Models\Genero;
use App\Models\Problematica;
use App\Models\SubProblematica;
use App\Models\ReferenteFamiliar;
use App\Models\Acta;
use App\Models\TipoIntervencion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class LegajoController extends Controller
{
    public function create(Request $request)
    {
        $encargados = DB::table('encargado')->whereNull('deleted_by')->get();
        $problemas = DB::table('problematica')->whereNull('deleted_by')->get();
        $subProblematicas = DB::table('sub_problematica')->whereNull('deleted_by')->get();
        $localidades = Localidad::all(); 
        $generos = Genero::all();

        return view('legajo.create', compact('localidades', 'encargados', 'problemas', 'subProblematicas', 'generos'));
    }

    public function getBarrios($localidad_id)
    {
        // Busca los barrios que pertenezcan a esa localidad
        $barrios = \App\Models\Barrio::where('id_localidad', $localidad_id)->get();
        return response()->json($barrios);
    }

    public function getSubProblematicas($problematica_id)
    {
        // Busca las subproblemáticas de la problemática seleccionada
        $sub = \App\Models\SubProblematica::where('id_problematica', $problematica_id)->get();
        return response()->json($sub);
    }

    public function search(Request $request)
    {
        $q = $request->q;

        $legajos = Legajo::where('numero', 'LIKE', "%$q%")
            ->orWhere('dni', 'LIKE', "%$q%")
            ->orWhere('nombre', 'LIKE', "%$q%")
            ->orWhere('apellido', 'LIKE', "%$q%")
            ->orderBy('apellido')
            ->get();

        return view('legajo.index', compact('legajos', 'q'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero' => 'required|string|max:50',
            'nombre' => 'required|string|max:30',
            'apellido' => 'required|string|max:30',
            'dni' => 'required|integer',
            'id_genero' => 'required|exists:genero,id',
            'fecha_ingreso' => 'required|date',
            'motivo_ingreso' => 'required|string',
            'id_referente_familiar' => 'nullable|integer',
            'id_encargado' => 'required|integer',
            'id_localidad' => 'required|integer',
            'fecha_nacimiento' => 'required|date',
            'direccion' => 'required|string|max:70',
            'id_barrio' => 'nullable|integer',
            'id_problematica' => 'required|integer',
            'id_sub' => 'nullable|integer',
        ]);

        $exists = DB::table('legajo')
            ->where('numero', $request->input('numero'))
            ->orWhere('dni', $request->input('dni'))
            ->exists();

        if ($exists) {
            return redirect()->back()->withErrors([
                'numero' => 'El número de legajo o el DNI ya están registrados.'
            ])->withInput();
        }

        DB::table('legajo')->insert($request->except('_token'));

        return redirect()->route('legajo.index')->with('success', 'Legajo creado correctamente.');
    }

    public function index()
    {
        $legajos = Legajo::all();
        return view('legajo.index', compact('legajos')); 
    }

    public function edit($id)
    {
        $legajo = Legajo::findOrFail($id);
        $referenteFamiliar = $legajo->referenteFamiliar;
        $barrios = Barrio::where('id_localidad', $legajo->id_localidad)->get();
        $localidades = Localidad::all();
        $cuds = Cud::all();
        $encargados = Encargado::all();
        $problematicas = Problematica::all();
        $subProblematicas = SubProblematica::all();
        $generos = Genero::all();

        return view('legajo.edit', compact(
            'legajo', 'localidades', 'barrios', 'cuds',
            'encargados', 'problematicas', 'subProblematicas', 'referenteFamiliar', 'generos'
        ));
    }

    public function update(Request $request, $id)
    {
        $legajo = Legajo::findOrFail($id);

        $request->validate([
            'numero' => 'required|string|max:50',
            'nombre' => 'required|string|max:30',
            'apellido' => 'required|string|max:30',
            'id_genero' => 'required|exists:genero,id',
            'dni' => 'required|integer',
            'fecha_ingreso' => 'required|date',
            'motivo_ingreso' => 'required|string',
            'id_referente_familiar' => 'nullable|integer',
            'id_encargado' => 'required|integer',
            'id_localidad' => 'required|integer',
            'fecha_nacimiento' => 'required|date',
            'direccion' => 'required|string|max:70',
            'id_barrio' => 'nullable|integer',
            'id_problematica' => 'required|integer',
            'id_sub' => 'nullable|integer',
        ]);

        $legajo->update($request->except(['_token']));

        return redirect()->route('legajo.index')->with('success', 'Legajo actualizado con éxito');
    }

    public function destroy($id)
    {
        $legajo = Legajo::findOrFail($id); 
        $legajo->delete(); 
        return redirect()->route('legajo.index')->with('success', 'Legajo eliminado con éxito');
    }

    /**
     * ⬇️ DESCARGAR ACTA
     */
    public function downloadActa($id)
    {
        $acta = Acta::findOrFail($id);
        $ruta = public_path($acta->ruta);

        if (!File::exists($ruta)) {
            abort(404, 'Archivo no encontrado');
        }

        return response()->download($ruta, $acta->nombre);
    }
}
