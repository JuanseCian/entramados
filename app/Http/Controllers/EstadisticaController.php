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
use App\Models\Derivado;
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
            ->leftJoin('genero', 'legajo.id_genero', '=', 'genero.id')
            ->leftJoin('organismos', 'legajo.organismo_id', '=', 'organismos.id');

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

        // Clon sin el filtro de año, para comparar el mes actual contra el mes anterior
        $queryParaIngresos = clone $query;

        if ($request->filled('anio')) {
            $query->whereYear('legajo.created_at', $request->anio);
        }

        if ($request->filled('genero_id')) {
            $query->where('genero.id', $request->genero_id);
            $queryParaIngresos->where('genero.id', $request->genero_id);
        }

        if ($request->filled('rango_edad')) {
            $this->aplicarFiltroRangoEdad($query, $request->rango_edad);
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
        $rangoEdadCase = "
            CASE
                WHEN legajo.fecha_nacimiento IS NULL THEN 'Sin dato'
                WHEN TIMESTAMPDIFF(YEAR, legajo.fecha_nacimiento, CURDATE()) <= 13 THEN 'Hasta 13'
                WHEN TIMESTAMPDIFF(YEAR, legajo.fecha_nacimiento, CURDATE()) BETWEEN 14 AND 15 THEN '14 a 15'
                WHEN TIMESTAMPDIFF(YEAR, legajo.fecha_nacimiento, CURDATE()) BETWEEN 16 AND 17 THEN '16 a 17'
                WHEN TIMESTAMPDIFF(YEAR, legajo.fecha_nacimiento, CURDATE()) BETWEEN 18 AND 21 THEN '18 a 21'
                ELSE '22 o más'
            END
        ";

        $statsPorEdadRaw = (clone $query)
            ->select(
                DB::raw("$rangoEdadCase as rango_edad"),
                DB::raw('COUNT(DISTINCT legajo.id) as total')
            )
            ->groupBy('rango_edad')
            ->pluck('total', 'rango_edad');

        $ordenEdades = ['Hasta 13', '14 a 15', '16 a 17', '18 a 21', '22 o más', 'Sin dato'];
        $statsPorEdad = collect($ordenEdades)->map(function ($rango) use ($statsPorEdadRaw) {
            return (object) [
                'rango_edad' => $rango,
                'total' => $statsPorEdadRaw[$rango] ?? 0,
            ];
        });

        // 👫 Totales por género (varones / mujeres / no binarios)
        $totalVarones = (clone $query)
            ->whereRaw("LOWER(genero.descripcion) IN ('hombre', 'varon', 'varón', 'masculino')")
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        $totalMujeres = (clone $query)
            ->whereRaw("LOWER(genero.descripcion) IN ('mujer', 'femenino', 'femenina')")
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        $totalNoBinarios = (clone $query)
            ->whereRaw("LOWER(genero.descripcion) LIKE '%no binario%' OR LOWER(genero.descripcion) LIKE '%no-binario%'")
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        // 🧒 Niños, niñas y adolescentes (menores de 18) y desglose etario
        $totalNNyA = (clone $query)
            ->whereRaw('TIMESTAMPDIFF(YEAR, legajo.fecha_nacimiento, CURDATE()) < 18')
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        $totalHasta13 = (clone $query)
            ->whereRaw('TIMESTAMPDIFF(YEAR, legajo.fecha_nacimiento, CURDATE()) <= 13')
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        $total14a15 = (clone $query)
            ->whereRaw('TIMESTAMPDIFF(YEAR, legajo.fecha_nacimiento, CURDATE()) BETWEEN 14 AND 15')
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        $total16a17 = (clone $query)
            ->whereRaw('TIMESTAMPDIFF(YEAR, legajo.fecha_nacimiento, CURDATE()) BETWEEN 16 AND 17')
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        $total18a21 = (clone $query)
            ->whereRaw('TIMESTAMPDIFF(YEAR, legajo.fecha_nacimiento, CURDATE()) BETWEEN 18 AND 21')
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        $totalMas22 = (clone $query)
            ->whereRaw('TIMESTAMPDIFF(YEAR, legajo.fecha_nacimiento, CURDATE()) >= 22')
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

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

        // 🚔 Detenidos / continuidad del proceso penal / aprehendidos
        $totalDetenidos = (clone $query)
            ->where('legajo.detenido', true)
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        $totalContinuaProcesoPenal = (clone $query)
            ->where('legajo.continua_proceso_penal', true)
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        $totalAprehendidosEnMes = (clone $query)
            ->whereNotNull('legajo.fecha_aprehension')
            ->whereRaw('legajo.fecha_aprehension BETWEEN legajo.fecha_ingreso AND DATE_ADD(legajo.fecha_ingreso, INTERVAL 1 MONTH)')
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        // 🏛️ Legajos por institución de derivación (organismo)
        $totalPorPolicia = (clone $query)
            ->whereRaw('UPPER(organismos.descripcion) LIKE ?', ['%COMISAR%'])
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        $totalPorServicioLocal = (clone $query)
            ->whereRaw('UPPER(organismos.descripcion) LIKE ?', ['%SERVICIO LOCAL%'])
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        $totalPorCentroReferencia = (clone $query)
            ->whereRaw('UPPER(organismos.descripcion) LIKE ?', ['%CENTRO DE REFERENCIA%'])
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        $totalPorPatronatoLiberados = (clone $query)
            ->whereRaw('UPPER(organismos.descripcion) LIKE ?', ['%PATRONATO%'])
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        $totalPorUnidadPenitenciaria = (clone $query)
            ->whereRaw('UPPER(organismos.descripcion) LIKE ?', ['%PENITENCIAR%'])
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        $totalPorEscuela = (clone $query)
            ->whereRaw('UPPER(organismos.descripcion) LIKE ?', ['%ESCUELA%'])
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        $totalPorCentroSocioeducativo = (clone $query)
            ->whereRaw('UPPER(organismos.descripcion) LIKE ?', ['%SOCIOEDUCATIVO%'])
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        // 📅 Nuevos ingresos: mes actual vs. mes anterior (no se filtra por año, es siempre el mes calendario actual)
        $inicioMesActual = now()->startOfMonth();
        $inicioMesAnterior = now()->subMonthNoOverflow()->startOfMonth();
        $finMesAnterior = now()->subMonthNoOverflow()->endOfMonth();

        $totalNuevosIngresosMesActual = (clone $queryParaIngresos)
            ->whereBetween('legajo.fecha_ingreso', [$inicioMesActual->toDateString(), now()->toDateString()])
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        $totalNuevosIngresosMesAnterior = (clone $queryParaIngresos)
            ->whereBetween('legajo.fecha_ingreso', [$inicioMesAnterior->toDateString(), $finMesAnterior->toDateString()])
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        // 🚪 Bajas del programa (legajos eliminados / dados de baja)
        $queryBajas = Legajo::onlyTrashed()
            ->leftJoin('legajo_causa_penal', 'legajo.id', '=', 'legajo_causa_penal.legajo_id')
            ->leftJoin('causa_penal', 'legajo_causa_penal.causa_penal_id', '=', 'causa_penal.id')
            ->join('barrio', 'legajo.id_barrio', '=', 'barrio.id')
            ->join('zona_barrio', 'barrio.zona_barrio_id', '=', 'zona_barrio.id')
            ->leftJoin('genero', 'legajo.id_genero', '=', 'genero.id');

        if ($request->filled('causa_penal_id')) {
            $queryBajas->where('legajo_causa_penal.causa_penal_id', $request->causa_penal_id);
        }
        if ($request->filled('barrio_id')) {
            $queryBajas->where('barrio.id', $request->barrio_id);
        }
        if ($request->filled('zona_id')) {
            $queryBajas->where('zona_barrio.id', $request->zona_id);
        }
        if ($request->filled('anio')) {
            $queryBajas->whereYear('legajo.deleted_at', $request->anio);
        }
        if ($request->filled('genero_id')) {
            $queryBajas->where('genero.id', $request->genero_id);
        }

        $totalBajas = $queryBajas
            ->select(DB::raw('COUNT(DISTINCT legajo.id) as total'))
            ->value('total');

        // 🧩 Participación en actividades grupales / acompañamiento individual
        $queryParticipacion = (clone $query)
            ->join('intervenciones', 'intervenciones.legajo_id', '=', 'legajo.id')
            ->join('tipo_intervencion', 'intervenciones.tipo_intervencion_id', '=', 'tipo_intervencion.id');

        $legajosActividadGrupal = (clone $queryParticipacion)
            ->whereRaw('LOWER(tipo_intervencion.nombre) = ?', ['actividad grupal'])
            ->pluck('legajo.id')
            ->unique();

        $legajosAcompIndividual = (clone $queryParticipacion)
            ->whereRaw('LOWER(tipo_intervencion.nombre) = ?', ['acompañamiento individual'])
            ->pluck('legajo.id')
            ->unique();

        $totalActividadGrupal = $legajosActividadGrupal->count();
        $totalAcompIndividual = $legajosAcompIndividual->count();
        $totalAmbasModalidades = $legajosActividadGrupal->intersect($legajosAcompIndividual)->count();

        // 📨 Derivados que no se incorporaron al programa
        $derivadosQuery = Derivado::where('incorporado', false);
        if ($request->filled('anio')) {
            $derivadosQuery->whereYear('fecha_derivacion', $request->anio);
        }
        $totalDerivadosNoIncorporados = $derivadosQuery->count();

        return view('estadistica.legajos', compact(
            'stats',
            'legajosCompletos',
            'statsPorZona',
            'statsPorBarrio',
            'totalLegajos',
            'totalCausasPenales',
            'statsPorGenero',
            'statsPorEdad',
            'totalVarones',
            'totalMujeres',
            'totalNoBinarios',
            'totalNNyA',
            'problematicas',
            'subProblematicas',
            'barrios',
            'causasPenales',
            'generos',
            'totalDetenidos',
            'totalContinuaProcesoPenal',
            'totalAprehendidosEnMes',
            'totalPorPolicia',
            'totalPorServicioLocal',
            'totalPorCentroReferencia',
            'totalPorPatronatoLiberados',
            'totalPorUnidadPenitenciaria',
            'totalPorEscuela',
            'totalPorCentroSocioeducativo',
            'totalNuevosIngresosMesActual',
            'totalNuevosIngresosMesAnterior',
            'totalBajas',
            'totalActividadGrupal',
            'totalAcompIndividual',
            'totalAmbasModalidades',
            'totalDerivadosNoIncorporados',
            'totalHasta13',
            'total14a15',
            'total16a17',
            'total18a21',
            'totalMas22'
        ));
    }

    private function aplicarFiltroRangoEdad($query, string $rango): void
    {
        switch ($rango) {
            case 'hasta_13':
                $query->whereRaw('TIMESTAMPDIFF(YEAR, legajo.fecha_nacimiento, CURDATE()) <= 13');
                break;
            case '14_15':
                $query->whereRaw('TIMESTAMPDIFF(YEAR, legajo.fecha_nacimiento, CURDATE()) BETWEEN 14 AND 15');
                break;
            case '16_17':
                $query->whereRaw('TIMESTAMPDIFF(YEAR, legajo.fecha_nacimiento, CURDATE()) BETWEEN 16 AND 17');
                break;
            case '18_21':
                $query->whereRaw('TIMESTAMPDIFF(YEAR, legajo.fecha_nacimiento, CURDATE()) BETWEEN 18 AND 21');
                break;
        }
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

        if ($request->filled('rango_edad')) {
            $this->aplicarFiltroRangoEdad($query, $request->rango_edad);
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