<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Acta;
use App\Models\Legajo;

class PdfController extends Controller
{
    /**
     * Descargar actas asociadas a un legajo
     */
    public function descargarPorLegajo($legajoId)
    {
        $legajo = Legajo::findOrFail($legajoId);

        $actas = Acta::where('id_legajo', $legajoId)->get();

        if ($actas->isEmpty()) {
            return redirect()->back()->with('error', 'Este legajo no tiene actas cargadas.');
        }

        // Una sola acta → descarga directa
        if ($actas->count() === 1) {
            $ruta = public_path($actas->first()->ruta);

            if (!file_exists($ruta)) {
                return redirect()->back()->with('error', 'El archivo no existe en el servidor.');
            }

            return response()->download($ruta);
        }

        // Varias actas → ZIP
        $zipName = 'actas_legajo_' . $legajo->numero . '.zip';
        $zipPath = public_path('temp/' . $zipName);

        if (!file_exists(public_path('temp'))) {
            mkdir(public_path('temp'), 0777, true);
        }

        $zip = new \ZipArchive;
        $zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);

        foreach ($actas as $acta) {
            $filePath = public_path($acta->ruta);
            if (file_exists($filePath)) {
                $zip->addFile($filePath, basename($filePath));
            }
        }

        $zip->close();

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }
}
