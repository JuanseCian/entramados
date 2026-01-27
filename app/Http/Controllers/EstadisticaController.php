<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Legajo;
use App\Models\Genero;
use App\Models\Intervencion;
use App\Models\Barrio;
use App\Models\ZonaBarrio; 
use App\Models\CausaPenal;
use App\Models\Problematica;
use App\Models\SubProblematica;
use DB;
use ZipArchive;
use App\Exports\LegajosExport;
use Maatwebsite\Excel\Facades\Excel;

class EstadisticaController extends Controller
{
    
    public function legajos(Request $request)
{
    $problematicas = Problematica::all();
    $subProblematicas = SubProblematica::all();
    $barrios = Barrio::all();
    $generos = Genero::all();
    $causasPenales = CausaPenal::all();

    // 1. Iniciamos la consulta base con los JOINs necesarios para filtrar
    // Usamos LEFT JOIN en causas si queremos que aparezcan legajos sin causa penal
    $query = Legajo::query()
        ->leftJoin('legajo_causa_penal', 'legajo.id', '=', 'legajo_causa_penal.legajo_id')
        ->leftJoin('causa_penal', 'legajo_causa_penal.causa_penal_id', '=', 'causa_penal.id')
        ->join('barrio', 'legajo.id_barrio', '=', 'barrio.id')
        ->join('zona_barrio', 'barrio.zona_barrio_id', '=', 'zona_barrio.id')
        ->leftJoin('genero', 'legajo.id_genero', '=', 'genero.id');

    // 2. Aplicamos los filtros a la variable $query
    if ($request->filled('causa_penal_id')) {
        $query->where('legajo_causa_penal.causa_penal_id', $request->causa_penal_id);
    }

    if ($request->filled('barrio_id')) {
        $query->where('barrio.id', $request->barrio_id);
    }

    if ($request->filled('zona_id')) {
        $query->where('zona_barrio.id', $request->zona_id);
    }

    if ($request->filled('anio')) {
        $query->whereYear('legajo.created_at', $request->anio);
    }

    if ($request->filled('genero_id')) {
        $query->where('genero.id', $request->genero_id);
    }

    // 3. Usamos (clone $query) para obtener cada estadística manteniendo los filtros
    
    // 📊 Estadística principal
    $stats = (clone $query)
        ->select(
            'causa_penal.nombre as label',
            DB::raw('COUNT(DISTINCT legajo.id) as total')
        )
        ->groupBy('causa_penal.nombre')
        ->get();

    // 🗺️ Por zona > barrio
    $statsPorZona = (clone $query)
        ->select(
            'zona_barrio.nombre as zona',
            'barrio.nombre as barrio',
            'causa_penal.nombre as causa_penal',
            DB::raw('COUNT(DISTINCT legajo.id) as total')
        )
        ->groupBy('zona_barrio.nombre', 'barrio.nombre', 'causa_penal.nombre')
        ->orderBy('zona_barrio.nombre')
        ->get();

    // 🏘️ Por barrio
    $statsPorBarrio = (clone $query)
        ->select('barrio.nombre as barrio', DB::raw('COUNT(DISTINCT legajo.id) as total'))
        ->groupBy('barrio.nombre')
        ->get();

    // 👤 Por género
    $statsPorGenero = (clone $query)
        ->select(
            'genero.descripcion as genero',
            DB::raw('COUNT(DISTINCT legajo.id) as total')
        )
        ->groupBy('genero.descripcion')
        ->get();

    $legajosCompletos = (clone $query)
        ->whereNotNull('legajo.id_problematica')
        ->whereNotNull('legajo.id_sub')
        ->count();

    return view('estadistica.legajos', compact(
        'stats',
        'legajosCompletos',
        'statsPorZona',
        'statsPorBarrio',
        'statsPorGenero',
        'problematicas',
        'subProblematicas',
        'barrios',
        'causasPenales',
        'generos'
    ));
}

    
    public function exportLegajos(Request $request)
    {
        // 📊 1) Guardar gráfico
        if ($request->has('chart')) {
            $image = $request->chart;
            $image = str_replace('data:image/png;base64,', '', $image);
            $image = base64_decode($image);

            Storage::put('exports/grafico.png', $image);
        }

        // 📄 2) Excel DETALLADO
        $query = Legajo::query()
            ->join('problematica', 'legajo.id_problematica', '=', 'problematica.id')
            ->join('sub_problematica', 'legajo.id_sub', '=', 'sub_problematica.id')
            ->join('barrio', 'legajo.id_barrio', '=', 'barrio.id');

        $data = $query->select(
            'legajo.id',
            'barrio.nombre as barrio',
            'problematica.nombre as problematica',
            'sub_problematica.nombre as sub_problematica',
            'legajo.created_at as fecha'
        )->get();

        Excel::store(new LegajosExport($data), 'exports/legajos.xlsx');

        // 📈 3) RESUMEN SUPERFICIAL
        $resumen = Legajo::query()
            ->join('problematica', 'legajo.id_problematica', '=', 'problematica.id')
            ->join('sub_problematica', 'legajo.id_sub', '=', 'sub_problematica.id')
            ->select(
                'problematica.nombre as problematica',
                'sub_problematica.nombre as sub_problematica',
                \DB::raw('COUNT(*) as total')
            )
            ->groupBy('problematica.nombre', 'sub_problematica.nombre')
            ->get();

        $csv = fopen(storage_path('app/exports/resumen.csv'), 'w');
        fputcsv($csv, ['Problemática', 'Sub-problemática', 'Cantidad de casos']);

        foreach ($resumen as $r) {
            fputcsv($csv, [
                $r->problematica,
                $r->sub_problematica,
                $r->total
            ]);
        }
        fclose($csv);

        // 📦 4) ZIP
        $zipPath = storage_path('app/exports/estadisticas.zip');
        $zip = new ZipArchive;

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE)) {
            $zip->addFile(storage_path('app/exports/legajos.xlsx'), 'legajos.xlsx');
            $zip->addFile(storage_path('app/exports/grafico.png'), 'grafico.png');
            $zip->addFile(storage_path('app/exports/resumen.csv'), 'resumen.csv');
            $zip->close();
        }

        return response()->download($zipPath, 'estadisticas.zip', [
            'Content-Type' => 'application/zip'
        ]);
    }

    public function intervenciones(Request $request)
    {
        $problematicas = Problematica::all();
        $subProblematicas = SubProblematica::all();
        $totalIntervenciones = Intervencion::count();

        $query = Intervencion::query()
            ->join('legajo', 'intervenciones.legajo_id', '=', 'legajo.id')
            ->join('problematica', 'intervenciones.problematica_id', '=', 'problematica.id')
            ->join('sub_problematica', 'intervenciones.sub_problematica_id', '=', 'sub_problematica.id');

        if ($request->filled('id_problematica')) {
            $query->where('intervenciones.problematica_id', $request->id_problematica);
        }

        if ($request->filled('id_sub')) {
            $query->where('intervenciones.sub_problematica_id', $request->id_sub);
        }

        if ($request->filled('derivacion_id')) {
            $query->where('intervenciones.derivacion_id', $request->derivacion_id);
        }

        if ($request->filled('tipo_intervencion_id')) {
            $query->where('intervenciones.tipo_intervencion_id', $request->tipo_intervencion_id);
        }

        if ($request->filled('anio')) {
            $query->whereYear('intervenciones.created_at', $request->anio);
        }

        $stats = $query
            ->select(
                DB::raw("CONCAT(problematica.nombre,' / ',sub_problematica.nombre) as label"),
                DB::raw('COUNT(intervenciones.id) as total')
            )
            ->groupBy('problematica.nombre', 'sub_problematica.nombre')
            ->get();

        $legajosCompletos = Legajo::whereNotNull('id_problematica')
            ->whereNotNull('id_sub')
            ->count();

        return view('estadistica.intervenciones', compact(
            'stats',
            'problematicas',
            'subProblematicas',
            'legajosCompletos',
            'totalIntervenciones'
        ));
    }

    public function exportIntervenciones(Request $request)
    {
        $query = Intervencion::query()
            ->join('legajo', 'intervenciones.legajo_id', '=', 'legajo.id')
            ->join('problematica', 'intervenciones.problematica_id', '=', 'problematica.id')
            ->join('sub_problematica', 'intervenciones.sub_problematica_id', '=', 'sub_problematica.id');

        if ($request->filled('id_problematica')) {
            $query->where('intervenciones.problematica_id', $request->id_problematica);
        }

        if ($request->filled('id_sub_problematica')) {
            $query->where('intervenciones.sub_problematica_id', $request->id_sub_problematica);
        }

        if ($request->filled('anio')) {
            $query->whereYear('intervenciones.created_at', $request->anio);
        }

        $data = $query->select(
            'intervenciones.id',
            'problematica.nombre as problematica',
            'sub_problematica.nombre as sub_problematica',
            'intervenciones.created_at as fecha'
        )->get();

        $filename = "intervenciones_" . date('Ymd_His') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"            => "0"
        ];

        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Problemática', 'Sub-problemática', 'Fecha']);

            foreach ($data as $row) {
                fputcsv($file, [
                    $row->id,
                    $row->problematica,
                    $row->sub_problematica,
                    $row->fecha
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

}