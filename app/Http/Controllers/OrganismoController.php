<?php

namespace App\Http\Controllers;

use App\Models\Organismo;
use Illuminate\Http\Request;

class OrganismoController extends Controller
{
    public function index()
    {
        $organismos = Organismo::all();
        return view('organismo.index', compact('organismos'));
    }

    public function create()
    {
        return view('organismo.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
        ]);

        $organismo = Organismo::create([
            'descripcion' => $request->descripcion
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Organismo creado correctamente',
            'data' => $organismo
        ]);
    }

    public function edit(Organismo $organismo)
    {
        return view('organismo.edit', compact('organismo'));
    }

    public function update(Request $request, Organismo $organismo)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
        ]);

        $organismo->update([
            'descripcion' => $request->descripcion
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Organismo actualizado correctamente',
            'data' => $organismo
        ]);
    }

    public function destroy(Organismo $organismo)
    {
        $organismo->delete();

        return response()->json([
            'success' => true,
            'message' => 'Organismo eliminado correctamente'
        ]);
    }

}
