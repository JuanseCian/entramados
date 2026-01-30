<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cud;
use App\Models\Legajo;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
class CudController extends Controller
{

    public function create()
    {
        return view('cud.create');
    }

public function store(Request $request)
{
    $request->validate([
        'numero_cud'    => 'required|string|max:255',
        'provincia'     => 'required|string|max:255',
        'observaciones' => 'nullable|string',
        'vigencia'      => 'required|date',
        'vencimiento'   => 'required|date|after_or_equal:vigencia',
        'legajo_id'     => 'required|exists:legajo,id',
        'archivo_cud'   => 'nullable|mimes:pdf,jpg,jpeg,png|max:4096',
    ]);

    $carpetaLegajo = public_path('archivos/legajo_' . $request->legajo_id);

    if (!File::exists($carpetaLegajo)) {
        File::makeDirectory($carpetaLegajo, 0755, true);
    }

    // Crear CUD
    $cud = Cud::create([
        'numero_cud'    => $request->numero_cud,
        'provincia'     => $request->provincia,
        'observaciones' => $request->observaciones,
        'vigencia'      => $request->vigencia,
        'vencimiento'   => $request->vencimiento,
    ]);

    // Asociar CUD al legajo
    Legajo::where('id', $request->legajo_id)
        ->update(['id_cud' => $cud->id]);

    // Guardar archivo PDF/JPG si existe
    if ($request->hasFile('archivo_cud')) {

        $archivo = $request->file('archivo_cud');
        $nombreArchivo = 'cud_' . time() . '_' . uniqid() . '.' . $archivo->getClientOriginalExtension();
        $archivo->move($carpetaLegajo, $nombreArchivo);

        Acta::create([
            'nombre'    => $archivo->getClientOriginalName(),
            'id_legajo' => $request->legajo_id,
            'ruta'      => 'archivos/legajo_' . $request->legajo_id . '/' . $nombreArchivo,
        ]);
    }

    // ===== CREAR WORD =====
    $phpWord = new PhpWord();
    $section = $phpWord->addSection();

    $section->addText(
        'Certificado Único de Discapacidad (CUD)',
        ['bold' => true, 'size' => 16]
    );

    $section->addTextBreak(1);
    $section->addText('Legajo N°: ' . $request->legajo_id);
    $section->addText('Número de CUD: ' . $cud->numero_cud);
    $section->addText('Provincia: ' . $cud->provincia);
    $section->addText('Vigencia: ' . $cud->vigencia);
    $section->addText('Vencimiento: ' . $cud->vencimiento);

    if ($cud->observaciones) {
        $section->addTextBreak(1);
        $section->addText('Observaciones:', ['bold' => true]);
        $section->addText($cud->observaciones);
    }

    $nombreWord = 'cud_' . $cud->id . '.docx';
    $rutaWord = $carpetaLegajo . '/' . $nombreWord;

    IOFactory::createWriter($phpWord, 'Word2007')->save($rutaWord);

    Acta::create([
        'nombre'    => $nombreWord,
        'id_legajo' => $request->legajo_id,
        'ruta'      => 'archivos/legajo_' . $request->legajo_id . '/' . $nombreWord,
    ]);

    return response()->json([
        'success' => true,
        'id_cud'  => $cud->id
    ]);
}


public function edit($id)
{
    $cud = Cud::findOrFail($id);
    return view('cud.edit', compact('cud'));
}

public function update(Request $request, $id)
{

    $validatedData = $request->validate([
        'numero_cud' => 'required|string|max:255',
        'provincia' => 'required|string|max:255',
        'observaciones' => 'nullable|string',
        'vigencia' => 'required|date',
        'vencimiento' => 'required|date|after_or_equal:vigencia',
    ]);

    $cud = Cud::findOrFail($id);
    $cud->update($validatedData);

    return redirect()->route('cud.edit', $cud->id)->with('success', 'CUD actualizado exitosamente');
}
 
}