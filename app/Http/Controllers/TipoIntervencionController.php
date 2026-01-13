<?php

namespace App\Http\Controllers;

use App\Models\TipoIntervencion;
use Illuminate\Http\Request;

class TipoIntervencionController extends Controller
{
    public function index()
    {
        $tipos = TipoIntervencion::orderBy('id')->get();
        return view('tipo_intervencion.index', compact('tipos'));
    }

    public function create()
    {
        return view('tipo_intervencion.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:tipo_intervencion,nombre'
        ]);

        TipoIntervencion::create([
            'nombre' => $request->nombre
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tipo de intervención creado correctamente'
        ]);
    }


    public function edit($id)
    {
        $tipoIntervencion = TipoIntervencion::findOrFail($id);

        return view('tipo_intervencion.edit', compact('tipoIntervencion'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255'
        ]);

        $tipoIntervencion = TipoIntervencion::findOrFail($id);

        $tipoIntervencion->update([
            'nombre' => $request->nombre
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tipo de intervención actualizado correctamente'
        ]);
    }


    public function destroy($id)
    {
        try {
            $tipoIntervencion = TipoIntervencion::findOrFail($id);
            $tipoIntervencion->delete();

            return response()->json([
                'success' => true
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

}
