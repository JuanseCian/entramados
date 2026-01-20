<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Legajo;
use App\Models\Genero;
use App\Models\Intervencion;
use App\Models\Barrio;
use App\Models\ZonaBarrio; 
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

        $query = Legajo::query()
            ->join('problematica', 'legajo.id_problematica', '=', 'problematica.id')
            ->join('sub_problematica', 'legajo.id_sub', '=', 'sub_problematica.id')
            ->join('barrio', 'legajo.id_barrio', '=', 'barrio.id')
            ->leftJoin('genero', 'legajo.id_genero', '=', 'genero.id');

        // Filtros
        if ($request->filled('id_problematica')) {
            $query->where('legajo.id_problematica', $request->id_problematica);
        }

        if ($request->filled('id_sub_problematica')) {
            $query->where('legajo.id_sub', $request->id_sub_problematica);
        }

        if ($request->filled('barrio_id')) {
            $query->where('legajo.id_barrio', $request->barrio_id);
        }

        if ($request->filled('edad')) {
            $query->whereRaw("TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE()) = ?", [$request->edad]);
        }

        if ($request->filled('anio')) {
            $query->whereYear('legajo.created_at', $request->anio);
        }

        if ($request->filled('genero_id')) {
            $query->where('legajo.id_genero', $request->genero_id);
        }

        // 📊 Estadística principal
        $stats = $query
            ->select(
                DB::raw("CONCAT(problematica.nombre,' / ',sub_problematica.nombre) as label"),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('problematica.nombre', 'sub_problematica.nombre')
            ->get();


        // 🗺️ Por zona > barrio > problemática
        $statsPorZona = Legajo::query()
            ->join('barrio', 'legajo.id_barrio', '=', 'barrio.id')
            ->join('zona_barrio', 'barrio.zona_barrio_id', '=', 'zona_barrio.id')
            ->join('problematica', 'legajo.id_problematica', '=', 'problematica.id')
            ->join('sub_problematica', 'legajo.id_sub', '=', 'sub_problematica.id')
            ->select(
                'zona_barrio.nombre as zona',
                'barrio.nombre as barrio',
                'problematica.nombre as problematica',
                'sub_problematica.nombre as sub_problematica',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(
                'zona_barrio.nombre',
                'barrio.nombre',
                'problematica.nombre',
                'sub_problematica.nombre'
            )
            ->orderBy('zona_barrio.nombre')
            ->orderBy('barrio.nombre')
            ->get();

        // 🏘️ Por barrio
        $statsPorBarrio = Legajo::query()
            ->join('barrio', 'legajo.id_barrio', '=', 'barrio.id')
            ->select('barrio.nombre as barrio', DB::raw('COUNT(*) as total'))
            ->groupBy('barrio.nombre')
            ->orderBy('barrio.nombre')
            ->get();

        $detallePorBarrio = Legajo::query()
            ->join('barrio', 'legajo.id_barrio', '=', 'barrio.id')
            ->join('problematica', 'legajo.id_problematica', '=', 'problematica.id')
            ->join('sub_problematica', 'legajo.id_sub', '=', 'sub_problematica.id')
            ->select(
                'barrio.nombre as barrio',
                'problematica.nombre as problematica',
                'sub_problematica.nombre as sub_problematica',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('barrio.nombre', 'problematica.nombre', 'sub_problematica.nombre')
            ->orderBy('barrio.nombre')
            ->get();

        // 👤 Por género
        $statsPorGenero = Legajo::query()
            ->join('genero', 'legajo.id_genero', '=', 'genero.id')
            ->select(
                'genero.descripcion as genero',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('genero.descripcion')
            ->get();

        return view('estadistica.legajos', compact(
            'stats',
            'statsPorZona',
            'statsPorBarrio',
            'detallePorBarrio',
            'statsPorGenero',
            'problematicas',
            'subProblematicas',
            'barrios',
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