<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Problematica;
use App\Models\RegistrosEliminados;
class ProblematicaController extends Controller
{
    public function index()
    {
        $problematicas = DB::table('problematica')->whereNull('deleted_by')->get();
return view('problematicas.index', compact('problematicas'));
    }

    public function create()
    {
        return view('problematicas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
        ]);
    
        Problematica::create($validated);
    
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Problematica creada correctamente.'
            ]);
        }
    
        return redirect()->route('problematicas.index')->with('success', 'Problematica creada correctamente.');
    }

    public function edit($id)
    {
        $problematica = DB::table('problematica')->where('id', $id)->first();
        return view('problematicas.edit', compact('problematica'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|max:30',
        ]);

        DB::table('problematica')->where('id', $id)->update([
            'nombre' => $request->input('nombre'),
        ]);

        return redirect()->route('problematicas.index')->with('success', 'Problematica actualizada correctamente.');
    }

    public function destroy(Request $request, $id)
{

    $problematica = Problematica::find($id);

    if (!$problematica) {
        return redirect()->route('problematicas.index')->with('error', 'Problemática no encontrada.');
    }

    if ($problematica->subProblematicas()->count() > 0) {
        return response()->json([
            'success' => false,
            'message' => 'No se puede eliminar esta problemática porque tiene subproblemáticas relacionadas.'
        ]);
    }

    RegistrosEliminados::create([
        'tabla' => 'problematica', 
        'registro' => json_encode($problematica), 
        'deleted_by' => auth()->id(), 
        'deleted_at' => now(), 
        'motivo' => $request->input('motivo'),
    ]);

    $problematica->deleted_by = auth()->id();
    $problematica->save(); 
    $problematica->delete(); 

    return response()->json([
        'success' => true,
        'message' => 'Problemática eliminada correctamente.'
    ]);
}

public function checkDeletable($id)
{
    $problematica = Problematica::find($id);

    if ($problematica && $problematica->subProblematicas()->count() > 0) {
        return response()->json([
            'canDelete' => false,
            'message' => 'No se puede eliminar la problemática porque tiene subproblemáticas asociadas.'
        ]);
    }

    return response()->json([
        'canDelete' => true
    ]);
}

}
