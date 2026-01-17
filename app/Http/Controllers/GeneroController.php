<?php

namespace App\Http\Controllers;

use App\Models\Genero;
use Illuminate\Http\Request;

class GeneroController extends Controller
{
    // 📄 Listar todos
    public function index()
    {
        $generos = Genero::all();
        return view('genero.index', compact('generos'));
    }

    // ➕ Formulario crear
    public function create()
    {
        return view('genero.create');
    }

    // 💾 Guardar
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

    // ✏️ Formulario editar
    public function edit(Genero $genero)
    {
        return view('genero.edit', compact('genero'));
    }

    // 🔄 Actualizar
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

    // 🗑 Eliminar
    public function destroy(Genero $genero)
    {
        $genero->delete();
        return redirect()->route('genero.index')->with('success', 'Genero eliminado correctamente');
    }
}
