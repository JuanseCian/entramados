<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Legajo;
use App\Models\Intervencion;
use App\Models\CausaPenal;
use App\Models\Acta;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use Illuminate\Support\Facades\File;

class CausaController extends Controller
{
    //
    public function create($legajo_id)
    {
        return view('causa.create', [
            'legajo' => Legajo::findOrFail($legajo_id),
            'Causa' => CausaPenal::orderBy('id')->get(),

        ]);
    }
    public function store(Request $request)
{
    $data = $request->validate([
        'legajo_id' => 'required|exists:legajo,id',
        'tipo_causa_id' => 'required|exists:causa_penal,id',
        'fecha' => 'required|date',
        'ipp' => 'required|string|max:50',
        'descripcion' => 'required|string',
    ]);

    $legajo = Legajo::findOrFail($data['legajo_id']);

    if (
        $legajo->causasPenales()
            ->where('causa_penal_id', $data['tipo_causa_id'])
            ->exists()
    ) {
        return back()
            ->withErrors(['tipo_causa_id' => 'Esta causa ya está asociada al legajo'])
            ->withInput();
    }

    $legajo->causasPenales()->attach(
        $data['tipo_causa_id'],
        [
            'IPP' => $data['ipp'],
            'fecha' => $data['fecha'],
            'descripcion' => $data['descripcion'],
        ]
    );

    // ===============================
    // ACTUALIZAR WORD SI EXISTE
    // ===============================
    $acta = Acta::where('id_legajo', $legajo->id)->first();

    if ($acta) {
        $rutaWord = public_path($acta->ruta);

        if (File::exists($rutaWord)) {

            $phpWord = IOFactory::load($rutaWord);
            $sections = $phpWord->getSections();
            $section = $sections[0];

            $causa = CausaPenal::find($data['tipo_causa_id']);

            $section->addTextBreak(1);
            $section->addText('Causa Penal', ['bold' => true, 'size' => 14]);
            $section->addText('Causa: ' . $causa->nombre);
            $section->addText('IPP: ' . $data['ipp']);
            $section->addText('Fecha: ' . $data['fecha']);
            $section->addText('Descripción:');
            $section->addText($data['descripcion']);

            IOFactory::createWriter($phpWord, 'Word2007')->save($rutaWord);
        }
    }

    return redirect()
        ->route('legajo.edit', $legajo->id)
        ->with('success', 'Causa penal agregada correctamente.');
}


}
