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
use App\Models\Derivacion;
use App\Models\TipoIntervencion;
use App\Models\SubProblematica;
use DB;
use ZipArchive;
use App\Exports\LegajosExport;
use App\Exports\IntervencionesExport;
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

        //Por barrio
        $statsPorBarrio = (clone $query)
            ->select('barrio.nombre as barrio', DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->groupBy('barrio.nombre')
            ->get();

        //Por género
        $statsPorGenero = (clone $query)
            ->select(
                'genero.descripcion as genero',
                DB::raw('COUNT(DISTINCT legajo.id) as total')
            )
            ->groupBy('genero.descripcion')
            ->get();
        
        //Por rango de edad (calculado desde fecha_nacimiento)
        $statsPorEdad = (clone $query)
            ->select(
                DB::raw("
                    CASE
                        WHEN TIMESTAMPDIFF(YEAR, legajo.fecha_nacimiento, CURDATE()) BETWEEN 14 AND 15 THEN '14-15'
                        WHEN TIMESTAMPDIFF(YEAR, legajo.fecha_nacimiento, CURDATE()) BETWEEN 16 AND 17 THEN '16-17'
                        WHEN TIMESTAMPDIFF(YEAR, legajo.fecha_nacimiento, CURDATE()) >= 18 THEN '18+'
                        ELSE 'Sin dato'
                    END as rango_edad
                "),
                DB::raw('COUNT(DISTINCT legajo.id) as total')
            )
            ->groupBy('rango_edad')
            ->get();

        $totalLegajos = (clone $query)
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        $totalCausasPenales = (clone $query)
            ->select(DB::raw('COUNT(legajo_causa_penal.causa_penal_id) as total'))
            ->value('total');

        $legajosCompletos = (clone $query)
            ->whereNotNull('legajo.id_problematica')
            ->whereNotNull('legajo.id_sub')
            ->count();

        return view('estadistica.legajos', compact(
            'stats',
            'legajosCompletos',
            'statsPorZona',
            'statsPorBarrio',
            'totalLegajos',
            'totalCausasPenales',
            'statsPorGenero',
            'statsPorEdad',
            'problematicas',
            'subProblematicas',
            'barrios',
            'causasPenales',
            'generos'
        ));
    }

    
    public function exportLegajos(Request $request)
    {
        $query = Legajo::query()
            ->leftJoin('legajo_causa_penal', 'legajo.id', '=', 'legajo_causa_penal.legajo_id')
            ->leftJoin('causa_penal', 'legajo_causa_penal.causa_penal_id', '=', 'causa_penal.id')
            ->join('barrio', 'legajo.id_barrio', '=', 'barrio.id')
            ->join('zona_barrio', 'barrio.zona_barrio_id', '=', 'zona_barrio.id')
            ->leftJoin('genero', 'legajo.id_genero', '=', 'genero.id')
            ->leftJoin('problematica', 'legajo.id_problematica', '=', 'problematica.id')
            ->leftJoin('sub_problematica', 'legajo.id_sub', '=', 'sub_problematica.id');

        // 🔎 Aplicar mismos filtros que en estadísticas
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

        $data = $query->select(
            'legajo.id as ID',
            'legajo.nombre as Nombre',
            'legajo.apellido as Apellido',
            'legajo.dni as DNI',
            'legajo.created_at as Fecha',
            'zona_barrio.nombre as Zona',
            'barrio.nombre as Barrio',
            'genero.descripcion as Genero',
            'causa_penal.nombre as Causa_Penal',
            'problematica.nombre as Problematica',
            'sub_problematica.nombre as Sub_Problematica'
        )->orderBy('legajo.created_at', 'desc')->get();


        return Excel::download(new LegajosExport($data), 'legajos_filtrados.xlsx');
    }


    public function intervenciones(Request $request)
    {
        $derivaciones = Derivacion::all();
        $problematicas = Problematica::all();
        $subProblematicas = SubProblematica::all();
        $tiposIntervencion = TipoIntervencion::all();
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
            'totalIntervenciones',
            'derivaciones',
            'tiposIntervencion'

        ));
    }

    public function exportIntervenciones(Request $request)
    {
        $query = Intervencion::query()
            ->join('legajo', 'intervenciones.legajo_id', '=', 'legajo.id')
            ->join('problematica', 'intervenciones.problematica_id', '=', 'problematica.id')
            ->join('sub_problematica', 'intervenciones.sub_problematica_id', '=', 'sub_problematica.id')
            ->leftJoin('derivacion', 'intervenciones.derivacion_id', '=', 'derivacion.id')
            ->leftJoin('tipo_intervencion', 'intervenciones.tipo_intervencion_id', '=', 'tipo_intervencion.id');

        // 🔎 Filtros
        if ($request->filled('id_problematica')) {
            $query->where('intervenciones.problematica_id', $request->id_problematica);
        }

        if ($request->filled('id_sub_problematica')) {
            $query->where('intervenciones.sub_problematica_id', $request->id_sub_problematica);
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

        // 📤 Datos para Excel
        $data = $query->select(
            'intervenciones.id as ID',
            'legajo.id as Legajo_ID',
            'legajo.nombre as Nombre',
            'legajo.apellido as Apellido',
            'legajo.dni as DNI',
            'intervenciones.created_at as Fecha',
            'derivacion.descripcion as Derivacion',
            'problematica.nombre as Problematica',
            'sub_problematica.nombre as Sub_Problematica',
            'tipo_intervencion.nombre as Tipo_Intervencion'
        )->orderBy('intervenciones.created_at', 'desc')->get();

        return Excel::download(new IntervencionesExport($data), 'intervenciones_filtradas.xlsx');
    }

}