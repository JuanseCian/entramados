<?php



namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB; 
use App\Models\Legajo;


class AdminController extends Controller
{
    public function usuariosPendientes()
    {
  
        $usuariosPendientes = User::whereNull('aprobado')->get();
       



        $nivel = DB::table('nivel')->get();

        return view('usuarios.aprobar-usuario', compact('usuariosPendientes','nivel'));
    }

    public function aprobarUsuario(Request $request, $id)
    {

        $usuario = User::findOrFail($id);


        $usuario->aprobado = true;
        $usuario->nivel_id = $request->input('nivel_id');
        $usuario->save();

        return redirect()->route('usuarios.pendientes')->with('success', 'Usuario aprobado correctamente.');
    }


}