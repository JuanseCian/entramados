<?php

namespace App\Http\Controllers;

use App\Models\Legajo;
use App\Models\Localidad;
use App\Models\Barrio;
use App\Models\Cud;
use App\Models\Encargado;
use App\Models\Genero;
use App\Models\Problematica;
use App\Models\Organismo;
use App\Models\SubProblematica;
use App\Models\ReferenteFamiliar;
use App\Models\CausaPenal;
use App\Models\Acta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

class LegajoController extends Controller
{
    public function create(Request $request)
    {
        $encargados = DB::table('encargado')->whereNull('deleted_by')->get();
        $problemas = DB::table('problematica')->whereNull('deleted_by')->get();
        $subProblematicas = DB::table('sub_problematica')->whereNull('deleted_by')->get();
        $localidades = Localidad::orderBy('nombre')->get();
        $generos = Genero::all();
        $organismos = Organismo::all();
        $causaPenal = DB::table('causa_penal')
            ->orderBy('nombre')
            ->get();

        return view('legajo.create', compact(
            'localidades',
            'encargados',
            'problemas',
            'subProblematicas',
            'generos',
            'organismos',
            'causaPenal'
        ));
    }

    public function getBarrios($localidad_id)
    {
        $barrios = Barrio::where('id_localidad', $localidad_id)
                    ->orderBy('nombre')
                    ->get();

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
            ->orWhereHas('causasPenales', function ($query) use ($q) {
                $query->where('legajo_causa_penal.IPP', 'LIKE', "%$q%");
            })
            ->orderBy('apellido')
            ->paginate(10);

        return view('legajo.index', compact('legajos', 'q'));
    }

    public function index()
    {
        $legajos = Legajo::with(['problematica', 'causasPenales'])
            ->orderBy('id', 'desc')
            ->Paginate(20);

        $dnis = $legajos->pluck('dni')->filter()->values()->toArray();

        $personasDG = [];
        $areasDG = [];

        if (!empty($dnis)) {
            try {
                $response = Http::withHeaders(['API-KEY' => (string) config('services.api.key')])
                    ->timeout(3)
                    ->post(
                        env('DIRECCION_GENERO_API_URL') . '/personas/buscar-varios',
                        ['dnis' => $dnis]
                    );

                if ($response->ok()) {

                    foreach ($response->json('data') as $persona) {

                        $personasDG[$persona['dni']] = $persona['id'];
                        $areasDG[$persona['dni']] = $persona['areas'] ?? [];
                    }
                }

            } catch (\Exception $e) {
                // opcional log
            }
        }

        return view('legajo.index', compact('legajos', 'personasDG', 'areasDG'));
    }

    public function buscarPorDni($dni)
    {
        $legajo = Legajo::with([
            'genero',
            'localidad',
            'barrio'
        ])->where('dni', $dni)->first();

        if (!$legajo) {
            return response()->json([
                'existe' => false
            ]);
        }

        return response()->json([
            'existe' => true,
            'data' => [
                'dni' => $legajo->dni,
                'nombre' => $legajo->nombre,
                'apellido' => $legajo->apellido,
                'fecha_nacimiento' => $legajo->fecha_nacimiento,
                'telefono' => $legajo->telefono,
                'direccion' => $legajo->direccion,
                'genero' => optional($legajo->genero)->descripcion,
                'localidad' => optional($legajo->localidad)->nombre,
                'barrio' => optional($legajo->barrio)->nombre,
            ]
        ]);
    }

    public function buscarVariosDni(Request $request)
    {
        $dnis = $request->input('dnis', []);

        if (!is_array($dnis) || empty($dnis)) {
            return response()->json([
                'dnis' => []
            ]);
        }

        $legajos = Legajo::whereIn('dni', $dnis)->get(['id', 'dni']);

        return response()->json([
            'data' => $legajos
        ]);
    }

    public function store(Request $request)
    {
        $numeroNormalizado = strtoupper(ltrim($request->numero, '0'));

        $request->merge([
            'numero' => $numeroNormalizado,
        ]);
        $data = $request->validate([
            'numero' => 'required|string|max:50',
            'nombre' => 'required|string|max:30',
            'apellido' => 'required|string|max:30',
            'dni' => 'nullable|integer',
            'id_genero' => 'required|exists:genero,id',
            'fecha_ingreso' => 'required|date',
            'motivo_ingreso' => 'required|string',
            'id_referente_familiar' => 'nullable|integer',
            'id_cud' => 'nullable|integer', 
            'id_encargado' => 'required|integer',
            'id_localidad' => 'required|integer',
            'organismo_id' => 'required|integer',
            'fase' => 'nullable|string',
            'detenido' => 'nullable|boolean',
            'continua_proceso_penal' => 'nullable|boolean',
            'fecha_aprehension' => 'nullable|date',
            'fecha_nacimiento' => 'nullable|date',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:70',
            'id_barrio' => 'nullable|integer',
            'id_problematica' => 'nullable|integer',
            'id_sub' => 'nullable|integer',
        ]);

        $data['detenido'] = $request->boolean('detenido');
        $data['continua_proceso_penal'] = $request->boolean('continua_proceso_penal');

        $errores = [];

        if (Legajo::where('numero', $data['numero'])->exists()) {
            $errores['numero'] = ['El número de legajo ya está registrado.'];
        }

        if ($data['dni'] && Legajo::where('dni', $data['dni'])->exists()) {
            $errores['dni'] = ['El DNI ya está registrado.'];
        }

        if (!empty($errores)) {
            return response()->json([
                'errors' => $errores
            ], 422);
        }


        $legajo = Legajo::create($data);

        $carpetaLegajo = public_path("archivos/legajo_{$legajo->id}");
        File::ensureDirectoryExists($carpetaLegajo, 0755, true);

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        $section->addText("LEGAJO N° {$legajo->numero}", ['bold' => true, 'size' => 16]);
        $section->addTextBreak();

        $section->addText("Apellido y Nombre: {$legajo->apellido}, {$legajo->nombre}");
        $section->addText("DNI: {$legajo->dni}");
        $section->addText("Fecha de nacimiento: {$legajo->fecha_nacimiento}");
        $section->addText('Género: ' . optional($legajo->genero)->nombre);

        $section->addTextBreak();
        $section->addText("Fecha de ingreso: {$legajo->fecha_ingreso}");
        $section->addText('Motivo de ingreso:', ['bold' => true]);
        $section->addText($legajo->motivo_ingreso);

        $section->addTextBreak();
        $section->addText("Dirección: {$legajo->direccion}");
        $section->addText("Telefono: {$legajo->telefono}");
        $section->addText('Localidad: ' . optional($legajo->localidad)->nombre);
        $section->addText('Barrio: ' . optional($legajo->barrio)->nombre);

        $section->addTextBreak();
        $section->addText('Problemática: ' . optional($legajo->problematica)->nombre);

        if ($legajo->subProblematica) {
            $section->addText('Sub-problemática: ' . $legajo->subProblematica->nombre);
        }

        $nombreWord = "legajo_{$legajo->id}.docx";
        $rutaWord = "{$carpetaLegajo}/{$nombreWord}";

        IOFactory::createWriter($phpWord, 'Word2007')->save($rutaWord);

        Acta::create([
            'nombre' => $nombreWord,
            'id_legajo' => $legajo->id,
            'ruta' => "archivos/legajo_{$legajo->id}/{$nombreWord}",
        ]);

        
        return redirect()
            ->route('legajo.index')
            ->with('success', 'Legajo creado y acta generada correctamente.');
    }

    public function edit($id)
    {
        $legajo = Legajo::with([
            'referentesFamiliares',
            'intervenciones',
            'causasPenales'
        ])->findOrFail($id);

        $barrios = Barrio::where('id_localidad', $legajo->id_localidad)
            ->orderBy('nombre', 'asc')
            ->get();
        $localidades = Localidad::all();
        $cuds = Cud::all();
        $encargados = Encargado::all();
        $problematicas = Problematica::all();
        $subProblematicas = SubProblematica::all();
        $generos = Genero::all();
        $organismos = Organismo::all();

        return view('legajo.edit', compact(
            'legajo',
            'localidades',
            'barrios',
            'cuds',
            'encargados',
            'problematicas',
            'subProblematicas',
            'generos',
            'organismos'
        ));
    }

    public function update(Request $request, $id)
    {
        $legajo = Legajo::findOrFail($id);
        

        $numeroNormalizado = strtoupper(ltrim($request->numero, '0'));

        $request->merge([
            'numero' => $numeroNormalizado,
        ]);

        $request->validate([
            'numero' => 'required|string|max:50',
            'nombre' => 'required|string|max:30',
            'apellido' => 'required|string|max:30',
            'id_genero' => 'required|exists:genero,id',
            'dni' => 'nullable|integer',
            'fecha_ingreso' => 'required|date',
            'motivo_ingreso' => 'required|string',
            'fase' => 'nullable|string|max:50',
            'detenido' => 'nullable|boolean',
            'continua_proceso_penal' => 'nullable|boolean',
            'fecha_aprehension' => 'nullable|date',
            'id_referente_familiar' => 'nullable|integer',
            'id_encargado' => 'required|integer',
            'id_localidad' => 'required|integer',
            'fecha_nacimiento' => 'nullable|date',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'required|string|max:70',
            'id_barrio' => 'nullable|integer',
            'id_problematica' => 'required|integer',
            'organismo_id' => 'required|integer',
            'id_sub' => 'nullable|integer',
        ]);

        $existe = Legajo::where(function ($q) use ($request) {
                $q->where('numero', $request->numero);

                if ($request->filled('dni')) {
                    $q->orWhere('dni', $request->dni);
                }
            })
            ->where('id', '!=', $legajo->id)
            ->exists();

        if ($existe) {
            return back()
                ->withErrors(['numero' => 'El número de legajo o el DNI ya pertenecen a otro legajo.'])
                ->withInput();
        }
        
        $legajo->update(array_merge(
            $request->except('_token', 'page'),
            [
                'detenido' => $request->boolean('detenido'),
                'continua_proceso_penal' => $request->boolean('continua_proceso_penal'),
            ]
        ));

        return redirect()
            ->route('legajo.index', ['page' => $request->input('page')])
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
