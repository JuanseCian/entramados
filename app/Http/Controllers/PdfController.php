<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Acta;
use App\Models\Legajo;
use ZipArchive;

class PdfController extends Controller
{

   public function listarPorLegajo($legajoId)
{
    $legajo = Legajo::findOrFail($legajoId);

    $actas = Acta::where('id_legajo', $legajoId)->get();

   $imagenes = [];

foreach ($actas as $acta) {
    $carpeta = dirname(public_path($acta->ruta));

    if (is_dir($carpeta)) {
        foreach (glob($carpeta . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE) as $file) {
            $ruta = str_replace(public_path(), '', $file);
            $imagenes[$ruta] = $ruta;
        }
    }
}

$imagenes = collect(array_values($imagenes));

    if ($actas->isEmpty() && $imagenes->isEmpty()) {
        return redirect()->back()
            ->with('error', 'Este legajo no tiene archivos cargados.');
    }

    return view('legajo.listar', compact('legajo', 'actas', 'imagenes'));
}
public function descargarImagen(Request $request)
{
    $ruta = public_path($request->ruta);

    if (!file_exists($ruta)) {
        return redirect()->back()
            ->with('error', 'La imagen no existe.');
    }

    return response()->download($ruta, basename($ruta));
}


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

   public function descargarZipPorLegajo($legajoId)
{
    $legajo = Legajo::findOrFail($legajoId);
    $actas = Acta::where('id_legajo', $legajoId)->get();

    if ($actas->isEmpty()) {
        return redirect()->back()
            ->with('error', 'Este legajo no tiene archivos.');
    }

    $zipNombre = 'legajo_' . $legajo->id . '_archivos.zip';
    $zipPath = storage_path('app/' . $zipNombre);

    $zip = new ZipArchive;

    if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        return redirect()->back()
            ->with('error', 'No se pudo crear el ZIP.');
    }

    foreach ($actas as $acta) {
        $rutaArchivo = public_path($acta->ruta);

        if (file_exists($rutaArchivo)) {
            $zip->addFile(
                $rutaArchivo,
                'actas/acta_' . $acta->id . '.' . pathinfo($rutaArchivo, PATHINFO_EXTENSION)
            );
        }

        $carpeta = dirname($rutaArchivo);
        $imagenes = glob($carpeta . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE);

        foreach ($imagenes as $img) {
            $zip->addFile(
                $img,
                'imagenes/' . basename($img)
            );
        }
    }

    $zip->close();

    return response()
        ->download($zipPath)
        ->deleteFileAfterSend(true);
}
public function verImagen(Request $request)
{
    $ruta = public_path($request->ruta);

    if (!file_exists($ruta)) {
        return redirect()->back()
            ->with('error', 'La imagen no existe.');
    }

    return response()->file($ruta);
}
}
