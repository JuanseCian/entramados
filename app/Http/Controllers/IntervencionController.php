<?php

namespace App\Http\Controllers;

use App\Models\Legajo;
use App\Models\Intervencion;
use App\Models\Derivacion;
use App\Models\Problematica;
use App\Models\SubProblematica;
use App\Models\TipoIntervencion;    
use App\Models\Acta;
use Illuminate\Http\Request;

class IntervencionController extends Controller
{
    public function create($legajo_id)
    {
        $legajo = Legajo::findOrFail($legajo_id);

        $derivaciones = Derivacion::orderBy('descripcion')->get();
        $problematicas = Problematica::orderBy('nombre')->get();
        $subProblematicas = SubProblematica::orderBy('nombre')->get();
        $tiposIntervencion = TipoIntervencion::orderBy('nombre')->get();

        return view('intervencion.create', compact(
            'legajo',
            'derivaciones',
            'problematicas',
            'subProblematicas',
            'tiposIntervencion'
        ));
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

            // 🔽 CAMBIO IMPORTANTE
            'archivos' => 'nullable|array',
            'archivos.*' => 'mimes:pdf,jpg,jpeg,png|max:4096',
        ]);

        // Crear intervención
        Intervencion::create([
            'legajo_id' => $request->legajo_id,
            'fecha' => $request->fecha,
            'derivacion_id' => $request->derivacion_id,
            'problematica_id' => $request->problematica_id,
            'sub_problematica_id' => $request->sub_problematica_id,
            'tipo_intervencion_id' => $request->tipo_intervencion_id,
            'descripcion' => $request->descripcion,
        ]);

        // 📁 Guardar archivos (PDF / imágenes)
        if ($request->hasFile('archivos')) {

            foreach ($request->file('archivos') as $archivo) {

                $extension = $archivo->getClientOriginalExtension();
                $nombreArchivo = time() . '_' . uniqid() . '.' . $extension;

                $archivo->move(public_path('archivos'), $nombreArchivo);

                Acta::create([
                    'nombre' => $archivo->getClientOriginalName(),
                    'id_legajo' => $request->legajo_id,
                    'ruta' => 'archivos/' . $nombreArchivo,
                ]);
            }
        }

        return redirect()
            ->route('legajo.edit', $request->legajo_id)
            ->with('success', 'Intervención creada correctamente');
    }

    public function edit($id)
    {
        $intervencion = Intervencion::findOrFail($id);
        $legajo = $intervencion->legajo;

        $derivaciones = Derivacion::orderBy('descripcion')->get();
        $problematicas = Problematica::orderBy('nombre')->get();
        $subProblematicas = SubProblematica::orderBy('nombre')->get();
        $tiposIntervencion = TipoIntervencion::orderBy('nombre')->get();

        return view('intervencion.edit', compact(
            'intervencion',
            'legajo',
            'derivaciones',
            'problematicas',
            'subProblematicas',
            'tiposIntervencion'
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
            'descripcion' => $request->descripcion,
        ]);

        return redirect()
            ->route('legajo.edit', $intervencion->legajo_id)
            ->with('success', 'Intervención actualizada correctamente');
    }
}
