<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; 
use Illuminate\Validation\Rule;


class UserController extends Controller
{
    public function index()
    {
       // $usuarios = User::all();
        $usuarios = DB::table('users')
        ->join('nivel', 'users.nivel_id', '=', 'nivel.id')
        ->select('users.*', 'nivel.nivel as nivel_nombre')
        ->get();
        return view('usuarios.index', compact('usuarios'));
    }
    public function edit($id)
    {
        // Buscar al usuario por su ID
        $usuario = User::findOrFail($id);
        $nivel = DB::table('nivel')->get();
        // Retornar la vista de edición con los datos del usuario
        return view('usuarios.edit', compact('usuario','nivel'));
    }
   /* public function edit($id)
    {
        $usuario = User::findOrFail($id);
        $nivel = DB::table('nivel')->get();
        return view('usuarios.edit', compact('usuario','nivel'));
    }*/

    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);
    

        $request->validate([
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($usuario->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($usuario->id)],
        ]);
    
        $usuario->fill($request->all());
        $usuario->save();
    
        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente');
    }
    

    public function destroy($id)
    {
        $usuario = User::findOrFail($id);
        $usuario->delete();

        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente.');
    }
}
