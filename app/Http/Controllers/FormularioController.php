<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Legajo; 

class FormularioController extends Controller
{
    public function index()
    {
        $legajos = Legajo::all(); 
        return view('formulario.index', compact('legajos')); 
    }
    
    public function show($id)
    {
        $legajo = Legajo::find($id); 
        return view('formulario.show', compact('legajo')); 
    }
}
