<?php

namespace App\Http\Controllers;

use App\Models\Derivado;
use App\Models\Derivacion;
use App\Models\Problematica;
use App\Models\Legajo;
use Illuminate\Http\Request;

class DerivadoController extends Controller
{
    public function index()
    {
        $derivados = Derivado::with(['derivacion', 'problematica', 'legajo'])
            ->orderBy('fecha_derivacion', 'desc')
            ->get();

        return view('derivado.index', compact('derivados'));
    }

    public function create()
    {
        $derivaciones = Derivacion::orderBy('descripcion')->get();
        $problematicas = Problematica::orderBy('nombre')->get();

        return view('derivado.create', compact('derivaciones', 'problematicas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'nullable|string|max:100',
            'dni' => 'nullable|string|max:15',
            'derivacion_id' => 'nullable|exists:derivacion,id',
            'problematica_id' => 'nullable|exists:problematica,id',
            'fecha_derivacion' => 'required|date',
            'incorporado' => 'nullable|boolean',
            'motivo_no_incorporacion' => 'nullable|string',
        ]);

        $data['incorporado'] = $request->boolean('incorporado');

        Derivado::create($data);

        return redirect()
            ->route('derivado.index')
            ->with('success', 'Derivación recibida registrada correctamente.');
    }

    public function edit(Derivado $derivado)
    {
        $derivaciones = Derivacion::orderBy('descripcion')->get();
        $problematicas = Problematica::orderBy('nombre')->get();
        $legajos = Legajo::orderBy('apellido')->get();

        return view('derivado.edit', compact('derivado', 'derivaciones', 'problematicas', 'legajos'));
    }

    public function update(Request $request, Derivado $derivado)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'nullable|string|max:100',
            'dni' => 'nullable|string|max:15',
            'derivacion_id' => 'nullable|exists:derivacion,id',
            'problematica_id' => 'nullable|exists:problematica,id',
            'fecha_derivacion' => 'required|date',
            'incorporado' => 'nullable|boolean',
            'motivo_no_incorporacion' => 'nullable|string',
            'legajo_id' => 'nullable|exists:legajo,id',
        ]);

        $data['incorporado'] = $request->boolean('incorporado');

        $derivado->update($data);

        return redirect()
            ->route('derivado.index')
            ->with('success', 'Derivación recibida actualizada correctamente.');
    }

    public function destroy(Derivado $derivado)
    {
        $derivado->delete();

        return redirect()
            ->route('derivado.index')
            ->with('success', 'Derivación recibida eliminada correctamente.');
    }
}
