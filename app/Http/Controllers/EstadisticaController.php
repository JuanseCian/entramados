<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Legajo;
use App\Models\Intervencion;
use App\Models\Problematica;
use App\Models\SubProblematica;
use DB;

class EstadisticaController extends Controller
{
    public function legajos(Request $request)
    {
        $problematicas = Problematica::all();
        $subProblematicas = SubProblematica::all();

        $query = Legajo::query()
            ->join('problematica', 'legajo.id_problematica', '=', 'problematica.id')
            ->join('sub_problematica', 'legajo.id_sub', '=', 'sub_problematica.id');

        // Filtros
        if ($request->filled('id_problematica')) {
            $query->where('legajo.id_problematica', $request->id_problematica);
        }

        if ($request->filled('id_sub')) {
            $query->where('legajo.id_sub', $request->id_sub);
        }

        if ($request->filled('edad')) {
            $query->whereRaw("TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE()) = ?", [$request->edad]);
        }

        if ($request->filled('anio')) {
            $query->whereYear('legajo.created_at', $request->anio);
        }

        // Estadística
        $stats = $query
            ->select(
                DB::raw("CONCAT(problematica.nombre,' / ',sub_problematica.nombre) as label"),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('problematica.nombre', 'sub_problematica.nombre')
            ->get();

        return view('estadistica.legajos', compact(
            'stats',
            'problematicas',
            'subProblematicas'
        ));
    }


    public function intervenciones(Request $request)
    {
        $problematicas = Problematica::all();
        $subProblematicas = SubProblematica::all();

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

        // Legajos completos
        $legajosCompletos = Legajo::whereNotNull('id_problematica')
            ->whereNotNull('id_sub')
            ->count();

        return view('estadistica.intervenciones', compact(
            'stats',
            'problematicas',
            'subProblematicas',
            'legajosCompletos'
        ));
    }


}