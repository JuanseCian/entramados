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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

class LegajoController extends Controller
{
    public function create(Request $request)
    {
        $encargados = DB::table('encargado')->whereNull('deleted_by')->get();
        $problemas = DB::table('problematica')->whereNull('deleted_by')->get();
        $subProblematicas = DB::table('sub_problematica')->whereNull('deleted_by')->get();
        $localidades = Localidad::all();
        $generos = Genero::all();
        $causaPenal = DB::table('causa_penal')
    ->orderBy('nombre')
    ->get();

        return view('legajo.create', compact(
            'localidades',
            'encargados',
            'problemas',
            'subProblematicas',
            'generos',
            'causaPenal'
        ));
    }

    public function getBarrios($localidad_id)
    {
        $barrios = Barrio::where('id_localidad', $localidad_id)->get();
        return response()->json($barrios);
    }

    public function getSubProblematicas($problematica_id)
    {
        $sub = SubProblematica::where('id_problematica', $problematica_id)->get();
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

    public function index()
    {
        $legajos = Legajo::all();
        return view('legajo.index', compact('legajos'));
    }

public function store(Request $request)
{
    // =========================
    // VALIDACIÓN
    // =========================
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
        // 👇 CAUSAS PENALES
        'causas_penales' => 'nullable|array',
        'causas_penales.*' => 'exists:causa_penal,id',
    ]);

    // =========================
    // DUPLICADOS
    // =========================
    $exists = DB::table('legajo')
        ->where('numero', $request->numero)
        ->orWhere('dni', $request->dni)
        ->exists();

    if ($exists) {
        return redirect()->back()
            ->withErrors(['numero' => 'El número de legajo o el DNI ya están registrados.'])
            ->withInput();
    }
    dd($request->causas_penales);
    // =========================
    // CREAR LEGAJO
    // =========================
    $legajo = Legajo::create($request->except([
        '_token',
        'causas_penales'
    ]));

    // =========================
    // GUARDAR CAUSAS PENALES
    // =========================
    if ($request->filled('causas_penales')) {
        $legajo->causasPenales()->sync($request->causas_penales);
    }

    // =========================
    // CARPETA DEL LEGAJO
    // =========================
    $carpetaLegajo = public_path('archivos/legajo_' . $legajo->id);

    if (!File::exists($carpetaLegajo)) {
        File::makeDirectory($carpetaLegajo, 0755, true);
    }

    // =========================
    // GENERAR WORD
    // =========================
    $phpWord = new PhpWord();
    $section = $phpWord->addSection();

    $section->addText(
        'LEGAJO N° ' . $legajo->numero,
        ['bold' => true, 'size' => 16]
    );

    $section->addTextBreak(1);
    $section->addText('Apellido y Nombre: ' . $legajo->apellido . ', ' . $legajo->nombre);
    $section->addText('DNI: ' . $legajo->dni);
    $section->addText('Fecha de nacimiento: ' . $legajo->fecha_nacimiento);
    $section->addText('Género: ' . optional($legajo->genero)->nombre);

    $section->addTextBreak(1);
    $section->addText('Fecha de ingreso: ' . $legajo->fecha_ingreso);
    $section->addText('Motivo de ingreso:', ['bold' => true]);
    $section->addText($legajo->motivo_ingreso);

    $section->addTextBreak(1);
    $section->addText('Dirección: ' . $legajo->direccion);
    $section->addText('Localidad: ' . optional($legajo->localidad)->nombre);
    $section->addText('Barrio: ' . optional($legajo->barrio)->nombre);

    $section->addTextBreak(1);
    $section->addText('Problemática: ' . optional($legajo->problematica)->nombre);

    if ($legajo->subProblematica) {
        $section->addText('Sub-problemática: ' . $legajo->subProblematica->nombre);
    }

    // =========================
    // CAUSAS PENALES EN WORD
    // =========================
    if ($legajo->causasPenales->count()) {
        $section->addTextBreak(1);
        $section->addText('Causas Penales:', ['bold' => true]);

        foreach ($legajo->causasPenales as $causa) {
            $section->addText('- ' . $causa->nombre);
        }
    }

    // =========================
    // GUARDAR WORD
    // =========================
    $nombreWord = 'legajo_' . $legajo->id . '.docx';
    $rutaWord = $carpetaLegajo . '/' . $nombreWord;

    IOFactory::createWriter($phpWord, 'Word2007')->save($rutaWord);

    // =========================
    // REGISTRAR ACTA
    // =========================
    Acta::create([
        'nombre' => $nombreWord,
        'id_legajo' => $legajo->id,
        'ruta' => 'archivos/legajo_' . $legajo->id . '/' . $nombreWord,
    ]);

    // =========================
    // REDIRECCIÓN
    // =========================
    return redirect()
        ->route('legajo.index')
        ->with('success', 'Legajo creado y acta generada correctamente.');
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

        $legajo->update($request->except('_token'));

        return redirect()
            ->route('legajo.index')
            ->with('success', 'Legajo actualizado con éxito');
    }

    public function destroy($id)
    {
        $legajo = Legajo::findOrFail($id);
        $legajo->delete();

        return redirect()
            ->route('legajo.index')
            ->with('success', 'Legajo eliminado con éxito');
    }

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
