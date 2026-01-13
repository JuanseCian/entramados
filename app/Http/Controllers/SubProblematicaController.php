<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubProblematicaController extends Controller
{
    public function index()
    {
        $sub_problematicas = DB::table('sub_problematica')
            ->join('problematica', 'sub_problematica.id_problematica', '=', 'problematica.id')
            ->select('sub_problematica.*', 'problematica.nombre as problematica_nombre')
            ->get();

        return view('subproblematicas.index', compact('sub_problematicas'));
    }

    public function create()
    {
        $problematicas = DB::table('problematica')->get();
        return view('subproblematicas.create', compact('problematicas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:20|unique:sub_problematica,nombre',
            'id_problematica' => 'required|integer|exists:problematica,id',
        ]);

        DB::table('sub_problematica')->insert([
            'nombre' => $request->input('nombre'),
            'id_problematica' => $request->input('id_problematica'),
        ]);

        return redirect()->route('subproblematicas.index')->with('success', 'Sub Problematica creada correctamente.');
    }

    public function edit($id)
    {
        $sub_problematica = DB::table('sub_problematica')->where('id', $id)->first();
        $problematicas = DB::table('problematica')->get();

        return view('subproblematicas.edit', compact('sub_problematica', 'problematicas'));
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'nombre' => 'required|max:20|unique:sub_problematica,nombre,' . $id,
            'id_problematica' => 'required|integer|exists:problematica,id',
        ]);

        DB::table('sub_problematica')->where('id', $id)->update([
            'nombre' => $request->input('nombre'),
            'id_problematica' => $request->input('id_problematica'),
        ]);

        return redirect()->route('subproblematicas.index')->with('success', 'Sub Problematica actualizada correctamente.');
    }

    public function destroy($id)
    {
        DB::table('sub_problematica')->where('id', $id)->delete();

        return redirect()->route('subproblematicas.index')->with('success', 'Sub Problematica eliminada correctamente.');
    }
}
