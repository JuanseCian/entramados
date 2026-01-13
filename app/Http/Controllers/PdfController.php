<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Acta;
use App\Models\Legajo;

class PdfController extends Controller
{
    /**
     * Mostrar listado de actas para elegir descarga
     */
    public function listarPorLegajo($legajoId)
    {
        $legajo = Legajo::findOrFail($legajoId);
        $actas = Acta::where('id_legajo', $legajoId)->get();

        if ($actas->isEmpty()) {
            return redirect()->back()->with('error', 'Este legajo no tiene actas cargadas.');
        }

        return view('legajo.listar', compact('legajo', 'actas'));
    }

    /**
     * Descargar una acta individual
     */
    public function descargarActa($actaId)
    {
        $acta = Acta::findOrFail($actaId);
        $ruta = public_path($acta->ruta);

        if (!file_exists($ruta)) {
            return redirect()->back()->with('error', 'El archivo no existe en el servidor.');
        }

        return response()->download($ruta);
    }
}
