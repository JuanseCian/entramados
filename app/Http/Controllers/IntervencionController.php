<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Legajo;
use App\Models\Intervencion;
use App\Models\Derivacion;
use App\Models\Problematica;
use App\Models\SubProblematica;
use App\Models\TipoIntervencion;
use App\Models\Acta;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use Illuminate\Support\Facades\File;

class IntervencionController extends Controller
{
    public function create($legajo_id)
    {
        return view('intervencion.create', [
            'legajo' => Legajo::findOrFail($legajo_id),
            'derivaciones' => Derivacion::orderBy('descripcion')->get(),
            'problematicas' => Problematica::orderBy('nombre')->get(),
            'subProblematicas' => SubProblematica::orderBy('nombre')->get(),
            'tiposIntervencion' => TipoIntervencion::orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'legajo_id' => 'required|exists:legajo,id',
            'fecha' => 'required|date',
            'derivacion_id' => 'required|exists:derivacion,id',
            'problematica_id' => 'required|exists:problematica,id',
            'sub_problematica_id' => 'nullable|exists:sub_problematica,id',
            'tipo_intervencion_id' => 'required|exists:tipo_intervencion,id',
            'descripcion' => 'required|string',
            'archivos' => 'nullable|array',
            'archivos.*' => 'mimes:pdf,jpg,jpeg,png|max:4096',
        ]);

        $carpetaLegajo = public_path('archivos/legajo_' . $request->legajo_id);

        if (!File::exists($carpetaLegajo)) {
            File::makeDirectory($carpetaLegajo, 0755, true);
        }

        $intervencion = Intervencion::create($request->only([
            'legajo_id',
            'fecha',
            'derivacion_id',
            'problematica_id',
            'sub_problematica_id',
            'tipo_intervencion_id',
            'descripcion',
        ]));

        if ($request->hasFile('archivos')) {
            foreach ($request->file('archivos') as $archivo) {

                $nombreArchivo = time() . '_' . uniqid() . '.' . $archivo->getClientOriginalExtension();
                $archivo->move($carpetaLegajo, $nombreArchivo);

               Acta::create([
                'nombre' => $archivo->getClientOriginalName(),
                'id_legajo' => $request->legajo_id,
                'ruta' => 'archivos/legajo_' . $request->legajo_id . '/' . $nombreArchivo,
                'intervencion_id' => $intervencion->id 
            ]);
            }
        }

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        $section->addText(
            'Intervención - Legajo N° ' . $intervencion->legajo_id,
            ['bold' => true, 'size' => 16]
        );

        $section->addTextBreak(1);
        $section->addText('Fecha: ' . $intervencion->fecha);
        $section->addText('Derivación: ' . $intervencion->derivacion->descripcion);
        $section->addText('Problemática: ' . $intervencion->problematica->nombre);

        if ($intervencion->subProblematica) {
            $section->addText('Sub-problemática: ' . $intervencion->subProblematica->nombre);
        }

        $section->addText('Tipo de intervención: ' . $intervencion->tipoIntervencion->nombre);
        $section->addTextBreak(1);
        $section->addText('Descripción:', ['bold' => true]);
        $section->addText($intervencion->descripcion);

        $nombreWord = 'intervencion_' . $intervencion->id . '.docx';
        $rutaWord = $carpetaLegajo . '/' . $nombreWord;

        IOFactory::createWriter($phpWord, 'Word2007')->save($rutaWord);

        Acta::create([
            'nombre' => $nombreWord,
            'id_legajo' => $intervencion->legajo_id,
            'ruta' => 'archivos/legajo_' . $request->legajo_id . '/' . $nombreWord,
        ]);

        return redirect()
            ->route('legajo.edit', $intervencion->legajo_id)
            ->with('success', 'Intervención y word creados.');
    }
    public function edit($id)
{
    $intervencion = Intervencion::findOrFail($id);
    $legajo = $intervencion->legajo;

    $derivaciones = Derivacion::orderBy('descripcion')->get();
    $problematicas = Problematica::orderBy('nombre')->get();
    $subProblematicas = SubProblematica::orderBy('nombre')->get();
    $tiposIntervencion = TipoIntervencion::orderBy('nombre')->get();

  
    $actas = Acta::where('intervencion_id', $intervencion->id)->get();

   $imagenes = Acta::where('intervencion_id', $intervencion->id)
    ->where(function ($query) {
        $query->where('ruta', 'like', '%.jpg')
              ->orWhere('ruta', 'like', '%.jpeg')
              ->orWhere('ruta', 'like', '%.png')
              ->orWhere('ruta', 'like', '%.webp');
    })
    ->pluck('ruta');

    $imagenes = $imagenes->values();

    return view('intervencion.edit', compact(
        'intervencion',
        'legajo',
        'derivaciones',
        'problematicas',
        'subProblematicas',
        'tiposIntervencion',
        'imagenes' 
    ));
}

    public function update(Request $request, $id)
{
    $request->validate([
        'fecha' => 'required|date',
        'derivacion_id' => 'required|exists:derivacion,id',
        'problematica_id' => 'required|exists:problematica,id',
        'sub_problematica_id' => 'nullable|exists:sub_problematica,id',
        'tipo_intervencion_id' => 'required|exists:tipo_intervencion,id',
        'descripcion' => 'required|string',
    ]);

    $intervencion = Intervencion::findOrFail($id);

    $intervencion->update([
        'fecha' => $request->fecha,
        'derivacion_id' => $request->derivacion_id,
        'problematica_id' => $request->problematica_id,
        'sub_problematica_id' => $request->sub_problematica_id,
        'tipo_intervencion_id' => $request->tipo_intervencion_id,
        'descripcion' => $request->descripcion,
    ]);

    return redirect()
        ->route('legajo.edit', $intervencion->legajo_id)
        ->with('success', 'Intervención actualizada correctamente');
}
}
