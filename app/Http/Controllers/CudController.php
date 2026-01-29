<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cud;
use App\Models\Legajo;

class CudController extends Controller
{

    public function create()
    {
        return view('cud.create');
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'numero_cud'   => 'required|string|max:255',
        'provincia'    => 'required|string|max:255',
        'observaciones'=> 'nullable|string',
        'vigencia'     => 'required|date',
        'vencimiento'  => 'required|date|after_or_equal:vigencia',
        'legajo_id'    => 'required|exists:legajo,id',
    ]);

    $cud = Cud::create([
        'numero_cud'    => $validated['numero_cud'],
        'provincia'     => $validated['provincia'],
        'observaciones' => $validated['observaciones'] ?? null,
        'vigencia'      => $validated['vigencia'],
        'vencimiento'   => $validated['vencimiento'],
    ]);

    Legajo::where('id', $validated['legajo_id'])
        ->update(['id_cud' => $cud->id]);

    return response()->json([
        'success' => true,
        'id_cud' => $cud->id
    ]);
}

public function edit($id)
{
    $cud = Cud::findOrFail($id);
    return view('cud.edit', compact('cud'));
}

public function update(Request $request, $id)
{

    $validatedData = $request->validate([
        'numero_cud' => 'required|string|max:255',
        'provincia' => 'required|string|max:255',
        'observaciones' => 'nullable|string',
        'vigencia' => 'required|date',
        'vencimiento' => 'required|date|after_or_equal:vigencia',
    ]);

    $cud = Cud::findOrFail($id);
    $cud->update($validatedData);

    return redirect()->route('cud.edit', $cud->id)->with('success', 'CUD actualizado exitosamente');
}
 
}