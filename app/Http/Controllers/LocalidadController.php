<?php

namespace App\Http\Controllers;

use App\Models\Localidad;
use Illuminate\Http\Request;

class LocalidadController extends Controller
{
    public function getLocalidades($id)
    {
        $localidades = Localidad::where('id_provincia', $id)->get();
        return response()->json($localidades);
    }
}
