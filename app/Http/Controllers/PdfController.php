<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Acta;
use App\Models\Legajo;
use ZipArchive;

class PdfController extends Controller
{
    /**
     * Mostrar listado de actas de un legajo
     */
    public function listarPorLegajo($legajoId)
    {
        $legajo = Legajo::findOrFail($legajoId);

        $actas = Acta::where('id_legajo', $legajoId)->get();

        if ($actas->isEmpty()) {
            return redirect()->back()
                ->with('error', 'Este legajo no tiene actas cargadas.');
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
            return redirect()->back()
                ->with('error', 'El archivo no existe en el servidor.');
        }

        return response()->download($ruta, basename($ruta));
    }

    /**
     * Descargar todas las actas de un legajo en un ZIP
     */
    public function descargarZipPorLegajo($legajoId)
    {
        $legajo = Legajo::findOrFail($legajoId);

        $actas = Acta::where('id_legajo', $legajoId)->get();

        if ($actas->isEmpty()) {
            return redirect()->back()
                ->with('error', 'Este legajo no tiene actas cargadas.');
        }

        $zipNombre = 'legajo_' . $legajo->id . '_actas.zip';
        $zipPath = storage_path('app/' . $zipNombre);

        $zip = new ZipArchive;

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return redirect()->back()
                ->with('error', 'No se pudo crear el archivo ZIP.');
        }

        foreach ($actas as $acta) {
            $rutaArchivo = public_path($acta->ruta);

            if (file_exists($rutaArchivo)) {
                $zip->addFile(
                    $rutaArchivo,
                    'acta_' . $acta->id . '.' . pathinfo($rutaArchivo, PATHINFO_EXTENSION)
                );
            }
        }

        $zip->close();

        return response()
            ->download($zipPath)
            ->deleteFileAfterSend(true);
    }
}
