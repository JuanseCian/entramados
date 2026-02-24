<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Escolaridad;

class EscolaridadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'legajo_id' => 'required|exists:legajo,id',
            'concurre' => 'required|boolean',
            'institucion' => 'nullable|string|max:255',
            'nivel' => 'nullable|string|max:255',
            'anio' => 'nullable|string|max:50',
            'direccion_institucion' => 'nullable|string|max:255',
        ]);

        \App\Models\Escolaridad::create([
            'legajo_id' => $request->legajo_id,
            'concurre' => $request->concurre,
            'institucion' => $request->institucion,
            'nivel' => $request->nivel,
            'anio' => $request->anio,
            'direccion_institucion' => $request->direccion_institucion,
        ]);

        return back()->with('success', 'Escolaridad agregada correctamente.');
    }

    public function edit($id)
    {
        $escolaridad = \App\Models\Escolaridad::findOrFail($id);
        return view('escolaridades.edit', compact('escolaridad'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'concurre' => 'required|boolean',
            'institucion' => 'nullable|string|max:255',
            'nivel' => 'nullable|string|max:255',
            'anio' => 'nullable|string|max:50',
            'direccion_institucion' => 'nullable|string|max:255',
        ]);

        $escolaridad = \App\Models\Escolaridad::findOrFail($id);

        $escolaridad->update([
            'concurre' => $request->concurre,
            'institucion' => $request->concurre ? $request->institucion : null,
            'nivel' => $request->concurre ? $request->nivel : null,
            'anio' => $request->concurre ? $request->anio : null,
            'direccion_institucion' => $request->concurre ? $request->direccion_institucion : null,
        ]);

        return redirect()
            ->route('legajo.edit', $escolaridad->legajo_id)
            ->with('success', 'Escolaridad actualizada correctamente.');
    }
}
