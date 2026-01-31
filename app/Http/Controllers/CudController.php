<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cud;
use App\Models\Legajo;
use Illuminate\Support\Facades\File;

class CudController extends Controller
{   

    public function store(Request $request)
    {

        $request->validate([
            'legajo_id'    => 'required|exists:legajo,id',
            'numero_cud'   => 'required|string|max:255',
            'provincia'    => 'required|string|max:255',
            'vigencia'     => 'required|date',
            'vencimiento'  => 'required|date|after_or_equal:vigencia',
            'archivo_cud'  => 'nullable|mimes:pdf,jpg,jpeg,png,webp|max:4096',
            'observaciones'=> 'nullable|string',
        ]);

        $cud = Cud::create([
            'numero_cud'    => $request->numero_cud,
            'provincia'     => $request->provincia,
            'vigencia'      => $request->vigencia,
            'vencimiento'   => $request->vencimiento,
            'observaciones' => $request->observaciones,
        ]);

        // Asociar al legajo
        $legajo = Legajo::findOrFail($request->legajo_id);
        $legajo->id_cud = $cud->id;
        $legajo->save();

        // Guardar archivo
        if ($request->hasFile('archivo_cud')) {
            $carpeta = public_path('archivos/legajo_' . $legajo->id);

            if (!File::exists($carpeta)) {
                File::makeDirectory($carpeta, 0755, true);
            }

            foreach (glob($carpeta . '/cud.*') as $viejo) {
                File::delete($viejo);
            }

            $archivo = $request->file('archivo_cud');
            $archivo->move($carpeta, 'cud.' . $archivo->getClientOriginalExtension());
        }

        return response()->json(['ok' => true]);
    }

    public function edit($id)
    {
        $cud = Cud::findOrFail($id);
        return view('cud.edit', compact('cud'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'numero_cud'    => 'required|string|max:255',
            'provincia'     => 'required|string|max:255',
            'observaciones' => 'nullable|string',
            'vigencia'      => 'required|date',
            'vencimiento'   => 'required|date|after_or_equal:vigencia',
            'archivo_cud'   => 'nullable|mimes:pdf,jpg,jpeg,png,webp|max:4096',
        ]);

        $cud = Cud::findOrFail($id);

        // 🔹 ACTUALIZAR SOLO CAMPOS DE BD
        $cud->update([
            'numero_cud'    => $request->numero_cud,
            'provincia'     => $request->provincia,
            'observaciones' => $request->observaciones,
            'vigencia'      => $request->vigencia,
            'vencimiento'   => $request->vencimiento,
        ]);

        // 🔹 OBTENER LEGAJO
        $legajo = Legajo::where('id_cud', $cud->id)->firstOrFail();
        $carpetaLegajo = public_path('archivos/legajo_' . $legajo->id);

        if (!File::exists($carpetaLegajo)) {
            File::makeDirectory($carpetaLegajo, 0755, true);
        }

        // 🔹 GUARDAR ARCHIVO SOLO EN CARPETA
        if ($request->hasFile('archivo_cud')) {

            // borrar archivo anterior (si existe)
            foreach (glob($carpetaLegajo . '/cud.*') as $archivoViejo) {
                File::delete($archivoViejo);
            }

            $archivo = $request->file('archivo_cud');
            $extension = $archivo->getClientOriginalExtension();
            $nombreArchivo = 'cud.' . $extension;

            $archivo->move($carpetaLegajo, $nombreArchivo);
        }

        return redirect()->back()->with('success', 'CUD actualizado correctamente');
    }

    // 🔹 DESCARGAR ARCHIVO
    public function descargar($id)
    {
        $cud = Cud::findOrFail($id);
        $legajo = Legajo::where('id_cud', $cud->id)->firstOrFail();

        $carpeta = public_path('archivos/legajo_' . $legajo->id);
        $archivo = collect(glob($carpeta . '/cud.*'))->first();

        if (!$archivo || !File::exists($archivo)) {
            return back()->with('error', 'Archivo no encontrado');
        }

        return response()->download($archivo, basename($archivo));
    }
}

