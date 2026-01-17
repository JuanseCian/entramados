<?php

namespace App\Http\Controllers;

use App\Models\Derivacion;
use Illuminate\Http\Request;

class DerivacionController extends Controller
{
    
    public function index()
    {
        $derivaciones = Derivacion::orderBy('id')->get();
        return view('derivacion.index', compact('derivaciones'));
    }

    public function create()
    {
        return view('derivacion.create');
    }

    public function store(Request $request)
    {
        $validator = \Validator::make(
            $request->all(),
            [
                'descripcion' => 'required|string|max:255|unique:derivacion,descripcion',
            ],
            [
                'descripcion.required' => 'Debe ingresar una descripción para la derivación.',
                'descripcion.unique' => 'La derivación ya existe.',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        Derivacion::create([
            'descripcion' => $request->descripcion,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Derivación creada correctamente.'
        ]);
    }

    public function edit(Derivacion $derivacion)
    {
        return view('derivacion.edit', compact('derivacion'));
    }

    public function update(Request $request, Derivacion $derivacion)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
        ]);

        $derivacion->update([
            'descripcion' => $request->descripcion
        ]);

        return redirect()
            ->route('derivacion.index')
            ->with('success', 'Derivación actualizada correctamente');
    }

    public function destroy(Derivacion $derivacion)
    {
        if ($derivacion->intervenciones()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'No se puede eliminar la derivación porque está asociada a intervenciones'
            ], 409);
        }

        $derivacion->delete();

        return response()->json([
            'success' => true,
            'message' => 'Derivación eliminada correctamente'
        ]);
    }

}
