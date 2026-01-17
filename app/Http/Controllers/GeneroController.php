<?php

namespace App\Http\Controllers;

use App\Models\Genero;
use Illuminate\Http\Request;

class GeneroController extends Controller
{
    public function index()
    {
        $generos = Genero::all();
        return view('genero.index', compact('generos'));
    }

    public function create()
    {
        return view('genero.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|string|max:100|unique:genero,descripcion',
        ]);

        Genero::create([
            'descripcion' => $request->descripcion,
        ]);

        return redirect()->route('genero.index')->with('success', 'Genero creado correctamente');
    }

    public function edit(Genero $genero)
    {
        return view('genero.edit', compact('genero'));
    }

    public function update(Request $request, Genero $genero)
    {
        $request->validate([
            'descripcion' => 'required|string|max:100|unique:genero,descripcion,' . $genero->id,
        ]);

        $genero->update([
            'descripcion' => $request->descripcion,
        ]);

        return redirect()->route('genero.index')->with('success', 'Genero actualizado correctamente');
    }

    public function destroy(Genero $genero)
    {
        $genero->delete();
        return redirect()->route('genero.index')->with('success', 'Genero eliminado correctamente');
    }
}
