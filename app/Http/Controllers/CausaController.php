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
            'Causa' => CausaPenal::orderBy('nombre', 'asc')->get(),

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

    public function editFront($legajo_id, $causa_id)
    {
        $legajo = Legajo::findOrFail($legajo_id);
        $causa = $legajo->causasPenales()->where('causa_penal_id', $causa_id)->firstOrFail();

        return view('causa.editfront', [
            'legajo' => $legajo,
            'causa'  => $causa,
            'Causa'  => CausaPenal::orderBy('nombre')->get(),
        ]);
    }

    public function updateFront(Request $request, $legajo_id, $causa_id)
    {
        $data = $request->validate([
            'fecha' => 'required|date',
            'ipp' => 'required|string|max:50',
            'descripcion' => 'required|string',
            'tipo_causa_id' => 'required|exists:causa_penal,id',
        ]);

        $legajo = Legajo::findOrFail($legajo_id);

        // 🔹 Si cambió el tipo de causa, hay que detach + attach
        if ($causa_id != $data['tipo_causa_id']) {

            // borrar relación vieja
            $legajo->causasPenales()->detach($causa_id);

            // crear relación nueva
            $legajo->causasPenales()->attach($data['tipo_causa_id'], [
                'fecha' => $data['fecha'],
                'IPP' => $data['ipp'],
                'descripcion' => $data['descripcion'],
            ]);

        } else {
            // 🔹 Solo actualizar datos del pivot
            $legajo->causasPenales()->updateExistingPivot($causa_id, [
                'fecha' => $data['fecha'],
                'IPP' => $data['ipp'],
                'descripcion' => $data['descripcion'],
            ]);
        }

        return redirect()
            ->route('legajo.edit', $legajo->id)
            ->with('success', 'Causa penal actualizada correctamente.');
    }


    //IMPORTANTE
    //de aca pa bajo, todo del admin
    public function index()
    {
        $causas = CausaPenal::orderBy('id')->get();
        return view('causa.index', compact('causas'));
    }

    public function createAdmin()
    {
        return view('causa.createadmin');
    }

    public function storeAdmin(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'articulo' => 'nullable|string|max:50',
        ]);

        CausaPenal::create($data);

        return redirect()->route('causas.index')->with('success', 'Causa creada correctamente');
    }

    public function edit(CausaPenal $causa)
    {
        return view('causa.edit', compact('causa'));
    }

    public function update(Request $request, CausaPenal $causa)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'articulo' => 'nullable|string|max:50',
        ]);

        $causa->update($data);

        return redirect()->route('causas.index')->with('success', 'Causa actualizada');
    }

    public function destroy(CausaPenal $causa)
    {
        $causa->delete();
        return redirect()->route('causas.index')->with('success', 'Causa eliminada');
    }

}



