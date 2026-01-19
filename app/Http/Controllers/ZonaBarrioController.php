<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers;

use App\Models\ZonaBarrio;
use Illuminate\Http\Request;

class ZonaBarrioController extends Controller
{
    public function index()
    {
        $zonas = ZonaBarrio::orderBy('nombre')->get();
        return view('zona_barrio.index', compact('zonas'));
    }

    public function create()
    {
        return view('zona_barrio.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|unique:zona_barrio,nombre'
        ]);

        ZonaBarrio::create($request->all());

        return redirect()->route('zona_barrio.index')->with('success', 'Zona creada correctamente');
    }

    public function edit($id)
    {
        $zona = ZonaBarrio::findOrFail($id);
        return view('zona_barrio.edit', compact('zona'));
    }

    public function update(Request $request, $id)
    {
        $zona = ZonaBarrio::findOrFail($id);

        $request->validate([
            'nombre' => 'required|unique:zona_barrio,nombre,' . $zona->id
        ]);

        $zona->update($request->all());

        return redirect()->route('zona_barrio.index')->with('success', 'Zona actualizada');
    }

    public function destroy($id)
    {
        ZonaBarrio::destroy($id);
        return redirect()->route('zona_barrio.index')->with('success', 'Zona eliminada');
    }
}

