<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Encargado;
use App\Models\RegistrosEliminados;

class EncargadoController extends Controller
{
    public function index()
    {
        $encargados = DB::table('encargado')
            ->whereNull('encargado.deleted_by') 
            ->join('localidad', 'encargado.id_localidad', '=', 'localidad.id')
            ->select('encargado.*', 'localidad.nombre as localidad_nombre')
            ->get();
    
        return view('encargado.index', compact('encargados'));
    }
    
    public function create()
    {
        $localidades = DB::table('localidad')->get();
        return view('encargado.create', compact('localidades'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'apellido' => 'required',
            'dni' => 'required',
            'telefono' => 'required',
            'direccion' => 'required',
            'id_localidad' => 'required',
        ]);
    
        Encargado::create($request->all());
    
        return redirect()->route('encargado.create')->with('success', 'Encargado creado correctamente.');
    }
    
    public function edit($id)
    {
        $encargado = DB::table('encargado')->where('id', $id)->first();
        $localidades = DB::table('localidad')->get();

        return view('encargado.edit', compact('encargado', 'localidades'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|max:20',
            'apellido' => 'required|max:20',
            'dni' => 'required|integer',
            'telefono' => 'required|integer',
            'direccion' => 'required|max:100',
            'id_localidad' => 'required|integer|exists:localidad,id',
        ]);

        DB::table('encargado')->where('id', $id)->update([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'dni' => $request->dni,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'id_localidad' => $request->id_localidad,
        ]);

        return redirect()->route('encargado.index')->with('success', 'Encargado actualizado correctamente.');
    }

    public function destroy(Request $request, $id)
{
    
    $encargado = Encargado::find($id);
    
    if (!$encargado) {
        return redirect()->route('encargado.index')->with('error', 'Encargado no encontrado.');
    }
    
    if ($encargado->legajos()->count() > 0) {
        return response()->json([
            'success' => false,
            'message' => 'No se puede eliminar este encargado porque tiene registros relacionados.'
        ]);
    }
    
    $encargado->registerDeletion($request->input('motivo'));
    
    $encargado->delete();
    
    return response()->json([
        'success' => true,
        'message' => 'Encargado eliminado correctamente.'
    ]);
}

    




}
