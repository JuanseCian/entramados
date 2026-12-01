@extends('layouts.app')

@section('content')
<div class="container stats-page">

    {{-- ENCABEZADO --}}
    <div class="stats-header">
        <div class="stats-header-title">
            <span class="stats-header-icon"><i class="bi bi-bar-chart-line-fill"></i></span>
            <div>
                <h3>Estadísticas de Legajos</h3>
                <p class="text-muted mb-0">Resumen general y seguimiento del programa</p>
            </div>
        </div>

        <div class="stats-header-actions">
            <button class="btn btn-outline-secondary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFiltros" aria-expanded="false" aria-controls="collapseFiltros">
                <i class="bi bi-funnel"></i> Filtros
            </button>

            <a href="{{ route('estadistica.exportLegajos', request()->query()) }}" class="btn btn-success btn-sm">
                <i class="bi bi-file-earmark-excel"></i> Descargar Excel
            </a>
        </div>
    </div>

    {{-- FILTROS --}}
    <div class="collapse mb-4 {{ request()->anyFilled(['causa_penal_id', 'barrio_id', 'genero_id', 'rango_edad', 'anio']) ? 'show' : '' }}" id="collapseFiltros">
        <div class="card card-body filtros-panel">
            <form method="GET" action="{{ route('estadistica.legajos') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Causa Penal</label>
                    <select name="causa_penal_id" class="form-control">
                        <option value="">Todas</option>
                        @foreach($causasPenales as $c)
                            <option value="{{ $c->id }}" {{ request('causa_penal_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Barrio</label>
                    <select name="barrio_id" class="form-control">
                        <option value="">Todos</option>
                        @foreach($barrios as $b)
                            <option value="{{ $b->id }}" {{ request('barrio_id') == $b->id ? 'selected' : '' }}>
                                {{ $b->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Género</label>
                    <select name="genero_id" class="form-control">
                        <option value="">Todos</option>
                        @foreach($generos as $g)
                            <option value="{{ $g->id }}" {{ request('genero_id') == $g->id ? 'selected' : '' }}>
                                {{ $g->descripcion }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Rango de edad</label>
                    <select name="rango_edad" class="form-control">
                        <option value="">Todas</option>
                        <option value="hasta_13" {{ request('rango_edad') == 'hasta_13' ? 'selected' : '' }}>Hasta 13</option>
                        <option value="14_15" {{ request('rango_edad') == '14_15' ? 'selected' : '' }}>De 14 a 15</option>
                        <option value="16_17" {{ request('rango_edad') == '16_17' ? 'selected' : '' }}>De 16 a 17</option>
                        <option value="18_21" {{ request('rango_edad') == '18_21' ? 'selected' : '' }}>De 18 a 21</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Año</label>
                    <select name="anio" class="form-control">
                        <option value="">Todos</option>
                        @for($i = date('Y'); $i >= 2010; $i--)
                            <option value="{{ $i }}" {{ request('anio') == $i ? 'selected' : '' }}>
                                {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <a href="{{ route('estadistica.legajos') }}" class="btn btn-secondary w-100" title="Limpiar filtros">
                        <i class="bi bi-x-circle"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- TOTALES PRINCIPALES --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="hero-card hero-brand">
                <div class="hero-icon"><i class="bi bi-folder2-open"></i></div>
                <div>
                    <div class="hero-value">{{ $totalLegajos }}</div>
                    <div class="hero-label">Total de Legajos creados</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="hero-card hero-accent">
                <div class="hero-icon"><i class="bi bi-journal-text"></i></div>
                <div>
                    <div class="hero-value">{{ $totalCausasPenales }}</div>
                    <div class="hero-label">Total de Causas Penales asociadas</div>
                </div>
            </div>
        </div>
    </div>

    {{-- SEGUIMIENTO Y ACOMPAÑAMIENTO --}}
    <div class="stat-section">
        <div class="stat-section-title" data-bs-toggle="collapse" data-bs-target="#secSeguimiento" role="button" aria-expanded="true" aria-controls="secSeguimiento">
            <span><i class="bi bi-person-check"></i> Seguimiento y Acompañamiento</span>
            <i class="bi bi-chevron-down section-chevron"></i>
        </div>
        <div class="collapse show" id="secSeguimiento">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="stat-tile stat-tile--info">
                    <div class="stat-tile-top"><i class="bi bi-people"></i><span class="stat-tile-value">{{ $totalActividadGrupal }}</span></div>
                    <div class="stat-tile-label">Asisten a actividad grupal</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-tile stat-tile--info">
                    <div class="stat-tile-top"><i class="bi bi-person"></i><span class="stat-tile-value">{{ $totalAcompIndividual }}</span></div>
                    <div class="stat-tile-label">Acompañamiento individual</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-tile stat-tile--info">
                    <div class="stat-tile-top"><i class="bi bi-people-fill"></i><span class="stat-tile-value">{{ $totalAmbasModalidades }}</span></div>
                    <div class="stat-tile-label">Asisten a ambas modalidades</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-tile stat-tile--success">
                    <div class="stat-tile-top"><i class="bi bi-door-open"></i><span class="stat-tile-value">{{ $totalNuevosIngresosMesActual }}</span></div>
                    <div class="stat-tile-label">
                        Nuevos ingresos este mes
                        <span class="stat-tile-sublabel">{{ $totalNuevosIngresosMesAnterior }} el mes anterior</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-tile stat-tile--warning">
                    <div class="stat-tile-top"><i class="bi bi-exclamation-triangle"></i><span class="stat-tile-value">{{ $totalAprehendidosEnMes }}</span></div>
                    <div class="stat-tile-label">Aprehendidos en el mes posterior al ingreso</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-tile stat-tile--warning">
                    <div class="stat-tile-top"><i class="bi bi-hourglass-split"></i><span class="stat-tile-value">{{ $totalContinuaProcesoPenal }}</span></div>
                    <div class="stat-tile-label">Continúan el proceso penal</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-tile stat-tile--warning">
                    <div class="stat-tile-top"><i class="bi bi-lock"></i><span class="stat-tile-value">{{ $totalDetenidos }}</span></div>
                    <div class="stat-tile-label">Estuvieron detenidos</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-tile stat-tile--danger">
                    <div class="stat-tile-top"><i class="bi bi-x-circle"></i><span class="stat-tile-value">{{ $totalDerivadosNoIncorporados }}</span></div>
                    <div class="stat-tile-label">Derivados no incorporados al programa</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-tile stat-tile--danger">
                    <div class="stat-tile-top"><i class="bi bi-box-arrow-right"></i><span class="stat-tile-value">{{ $totalBajas }}</span></div>
                    <div class="stat-tile-label">Bajas en el programa</div>
                </div>
            </div>
        </div>
        </div>
    </div>

    {{-- ORIGEN DE LA DERIVACIÓN --}}
    <div class="stat-section">
        <div class="stat-section-title" data-bs-toggle="collapse" data-bs-target="#secOrigen" role="button" aria-expanded="true" aria-controls="secOrigen">
            <span><i class="bi bi-signpost-split"></i> Origen de la Derivación</span>
            <i class="bi bi-chevron-down section-chevron"></i>
        </div>
        <div class="collapse show" id="secOrigen">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="stat-tile stat-tile--warning">
                    <div class="stat-tile-top"><i class="bi bi-shield"></i><span class="stat-tile-value">{{ $totalPorPolicia }}</span></div>
                    <div class="stat-tile-label">Aprehensiones por policías</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-tile stat-tile--warning">
                    <div class="stat-tile-top"><i class="bi bi-building"></i><span class="stat-tile-value">{{ $totalPorServicioLocal }}</span></div>
                    <div class="stat-tile-label">Aprehensiones por servicio local</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-tile stat-tile--info">
                    <div class="stat-tile-top"><i class="bi bi-geo-alt"></i><span class="stat-tile-value">{{ $totalPorCentroReferencia }}</span></div>
                    <div class="stat-tile-label">Centro de referencia</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-tile stat-tile--info">
                    <div class="stat-tile-top"><i class="bi bi-shield-check"></i><span class="stat-tile-value">{{ $totalPorPatronatoLiberados }}</span></div>
                    <div class="stat-tile-label">Patronato de liberados</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-tile stat-tile--neutral">
                    <div class="stat-tile-top"><i class="bi bi-bank2"></i><span class="stat-tile-value">{{ $totalPorUnidadPenitenciaria }}</span></div>
                    <div class="stat-tile-label">Unidades penitenciarias</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-tile stat-tile--neutral">
                    <div class="stat-tile-top"><i class="bi bi-book"></i><span class="stat-tile-value">{{ $totalPorEscuela }}</span></div>
                    <div class="stat-tile-label">Escuelas</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-tile stat-tile--neutral">
                    <div class="stat-tile-top"><i class="bi bi-mortarboard"></i><span class="stat-tile-value">{{ $totalPorCentroSocioeducativo }}</span></div>
                    <div class="stat-tile-label">Centros socioeducativos</div>
                </div>
            </div>
        </div>
        </div>
    </div>

    {{-- GÉNERO Y FRANJAS ETARIAS --}}
    <div class="stat-section">
        <div class="stat-section-title" data-bs-toggle="collapse" data-bs-target="#secGenero" role="button" aria-expanded="true" aria-controls="secGenero">
            <span><i class="bi bi-person-lines-fill"></i> Género y Franjas Etarias</span>
            <i class="bi bi-chevron-down section-chevron"></i>
        </div>
        <div class="collapse show" id="secGenero">

        <div class="row g-3 mb-3">
            <div class="col-6 col-md-3">
                <div class="stat-tile stat-tile--brand">
                    <div class="stat-tile-top"><i class="bi bi-gender-male"></i><span class="stat-tile-value">{{ $totalVarones }}</span></div>
                    <div class="stat-tile-label">Varones</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-tile stat-tile--brand">
                    <div class="stat-tile-top"><i class="bi bi-gender-female"></i><span class="stat-tile-value">{{ $totalMujeres }}</span></div>
                    <div class="stat-tile-label">Mujeres</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-tile stat-tile--brand">
                    <div class="stat-tile-top"><i class="bi bi-gender-ambiguous"></i><span class="stat-tile-value">{{ $totalNoBinarios }}</span></div>
                    <div class="stat-tile-label">No binarios</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-tile stat-tile--neutral">
                    <div class="stat-tile-top"><i class="bi bi-balloon"></i><span class="stat-tile-value">{{ $totalNNyA }}</span></div>
                    <div class="stat-tile-label">Niños, niñas y adolescentes (menores de 18)</div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-6 col-md-2 col-lg">
                <div class="stat-tile stat-tile--light">
                    <div class="stat-tile-top"><i class="bi bi-calendar3"></i><span class="stat-tile-value">{{ $totalHasta13 }}</span></div>
                    <div class="stat-tile-label">Hasta 13 años</div>
                </div>
            </div>
            <div class="col-6 col-md-2 col-lg">
                <div class="stat-tile stat-tile--light">
                    <div class="stat-tile-top"><i class="bi bi-calendar3"></i><span class="stat-tile-value">{{ $total14a15 }}</span></div>
                    <div class="stat-tile-label">14 a 15 años</div>
                </div>
            </div>
            <div class="col-6 col-md-2 col-lg">
                <div class="stat-tile stat-tile--light">
                    <div class="stat-tile-top"><i class="bi bi-calendar3"></i><span class="stat-tile-value">{{ $total16a17 }}</span></div>
                    <div class="stat-tile-label">16 a 17 años</div>
                </div>
            </div>
            <div class="col-6 col-md-2 col-lg">
                <div class="stat-tile stat-tile--light">
                    <div class="stat-tile-top"><i class="bi bi-calendar3"></i><span class="stat-tile-value">{{ $total18a21 }}</span></div>
                    <div class="stat-tile-label">18 a 21 años</div>
                </div>
            </div>
            <div class="col-6 col-md-2 col-lg">
                <div class="stat-tile stat-tile--light">
                    <div class="stat-tile-top"><i class="bi bi-calendar3"></i><span class="stat-tile-value">{{ $totalMas22 }}</span></div>
                    <div class="stat-tile-label">Más de 22 años</div>
                </div>
            </div>
        </div>
        </div>
    </div>

    {{-- GRAFICO --}}
    <div class="card">
        <div class="card-header"><i class="bi bi-pie-chart-fill me-1"></i> Legajos por Causas Penales</div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8 text-center">
                    <div class="chart-container mx-auto">
                        <canvas id="chartLegajos"></canvas>
                    </div>
                    <div class="mt-3 btn-group" role="group">
                        <button onclick="renderChart('bar')" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-bar-chart-line"></i> Histograma
                        </button>
                        <button onclick="renderChart('doughnut')" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-pie-chart"></i> Donut
                        </button>
                    </div>
                </div>

                <div class="col-md-4 d-flex flex-column justify-content-center">
                    <div class="legend-wrapper">
                        <h6 class="fw-bold mb-3 border-bottom pb-2"><i class="bi bi-eye me-1"></i> Mostrar / Ocultar</h6>
                        <div id="legend-controls" class="legend-box"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- DETALLE POR GENERO --}}
    <div class="card mt-4">
        <div class="card-header"><i class="bi bi-person-badge me-1"></i> Casos por Género</div>
        <div class="card-body">
            <table class="table table-sm table-stats mb-0">
                <thead>
                    <tr>
                        <th>Género</th>
                        <th class="text-center">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($statsPorGenero as $g)
                        <tr>
                            <td>{{ $g->genero }}</td>
                            <td class="text-center fw-bold">{{ $g->total }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{--DETALLE POR RANGO DE EDAD --}}
    <div class="card mt-4">
        <div class="card-header"><i class="bi bi-cake2 me-1"></i> Casos por Rango de Edad</div>
        <div class="card-body">
            <table class="table table-sm table-stats mb-0">
                <thead>
                    <tr>
                        <th>Rango de Edad</th>
                        <th class="text-center">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($statsPorEdad as $e)
                        <tr>
                            <td>{{ $e->rango_edad }}</td>
                            <td class="text-center fw-bold">{{ $e->total }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- DETALLE POR ZONA / BARRIO --}}
    <div class="card mt-4">
        <div class="card-header"><i class="bi bi-geo-alt-fill me-1"></i> Casos por Zona y Barrio</div>
        <div class="card-body p-2">
            <div class="accordion" id="accordionZonas">
                @foreach($statsPorZona->groupBy('zona') as $zona => $barriosZona)
                    <div class="accordion-item border-0 mb-2">
                        {{-- ZONA --}}
                        <div class="barrio-row">
                            <div class="barrio-header barrio-header--zona barrio-btn fw-bold" data-target="#zona{{ \Str::slug($zona) }}">
                                <i class="bi bi-geo-alt-fill barrio-icon"></i>
                                <span class="barrio-title"> {{ $zona }}</span>
                                <span class="barrio-total barrio-total--zona">
                                    {{ $barriosZona->sum('total') }}
                                </span>
                                <i class="bi bi-chevron-down chevron-icon"></i>
                            </div>

                            <div id="zona{{ \Str::slug($zona) }}" class="barrio-collapse collapse">
                                {{-- BARRIOS DENTRO DE ZONA --}}
                                @foreach($barriosZona->groupBy('barrio') as $barrio => $items)
                                    <div class="barrio-row ms-3">
                                        <div class="barrio-header barrio-header--barrio barrio-btn" data-target="#barrio{{ \Str::slug($zona.$barrio) }}">
                                            <i class="bi bi-signpost-split barrio-icon"></i>
                                            <span class="barrio-title"> {{ $barrio }}</span>
                                            <span class="barrio-total">
                                                {{ $items->sum('total') }}
                                            </span>
                                            <i class="bi bi-chevron-down chevron-icon"></i>
                                        </div>

                                        <div id="barrio{{ \Str::slug($zona.$barrio) }}" class="barrio-collapse collapse">
                                            <table class="table barrio-table mb-0">
                                                <thead>
                                                    <tr>
                                                        <td><strong>Causa Penal</strong></td>
                                                        <td><strong>Total</strong></td>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($items as $d)
                                                        <tr>
                                                            <td>{{ $d->causa_penal }}</td>
                                                            <td class="text-center fw-bold">{{ $d->total }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- ESTILOS --}}
<style>
    /* ---------- Encabezado ---------- */
    .stats-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }

    .stats-header-title {
        display: flex;
        align-items: center;
        gap: .9rem;
    }

    .stats-header-icon {
        width: 48px;
        height: 48px;
        border-radius: var(--radius-md);
        background: linear-gradient(135deg, var(--brand-700), var(--brand-500));
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        box-shadow: var(--shadow-xs);
        flex-shrink: 0;
    }

    .stats-header-title h3 {
        margin: 0;
        font-size: 1.3rem;
    }

    .stats-header-title p {
        font-size: .85rem;
    }

    .stats-header-actions {
        display: flex;
        gap: .6rem;
        flex-wrap: wrap;
        align-items: center;
    }

    .filtros-panel {
        border-radius: var(--radius-lg) !important;
    }

    /* ---------- Totales principales ---------- */
    .hero-card {
        display: flex;
        align-items: center;
        gap: 1rem;
        height: 100%;
        padding: 1.1rem 1.4rem;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        color: #fff;
    }

    .hero-brand {
        background: linear-gradient(135deg, var(--brand-700), var(--brand-500));
    }

    .hero-accent {
        background: linear-gradient(135deg, var(--brand-900), var(--accent-600));
    }

    .hero-icon {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .18);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        flex-shrink: 0;
    }

    .hero-value {
        font-size: 1.9rem;
        font-weight: 800;
        line-height: 1;
    }

    .hero-label {
        font-size: .82rem;
        opacity: .92;
        font-weight: 600;
        margin-top: .25rem;
    }

    /* ---------- Secciones de indicadores ---------- */
    .stat-section {
        background-color: var(--surface-card);
        border: 1px solid var(--border-soft);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        padding: 1.25rem 1.4rem;
        margin-bottom: 1.25rem;
    }

    .stat-section-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .5rem;
        font-size: .78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: var(--ink-500);
        margin-bottom: 1rem;
        padding-bottom: .6rem;
        border-bottom: 1px solid var(--border-soft);
        cursor: pointer;
        user-select: none;
    }

    .stat-section-title > span {
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    .stat-section-title i {
        color: var(--brand-600);
        font-size: .95rem;
    }

    .section-chevron {
        color: var(--ink-500) !important;
        transition: transform .2s var(--ease);
        flex-shrink: 0;
    }

    .stat-section-title.collapsed .section-chevron {
        transform: rotate(-90deg);
    }

    .stat-section-title.collapsed {
        margin-bottom: 0;
        border-bottom: none;
        padding-bottom: 0;
    }

    .stat-tile {
        height: 100%;
        border-radius: var(--radius-md);
        border: 1px solid var(--border-soft);
        background-color: var(--surface);
        padding: .7rem .9rem;
        border-left: 3px solid var(--ink-300);
        transition: transform .15s var(--ease), box-shadow .15s var(--ease);
    }

    .stat-tile:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-xs);
    }

    .stat-tile-top {
        display: flex;
        align-items: center;
        gap: .45rem;
    }

    .stat-tile-top i {
        font-size: .95rem;
        color: var(--ink-500);
    }

    .stat-tile-value {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--ink-900);
        line-height: 1;
    }

    .stat-tile-label {
        font-size: .72rem;
        color: var(--ink-700);
        font-weight: 600;
        margin-top: .3rem;
        line-height: 1.2;
    }

    .stat-tile-sublabel {
        display: block;
        font-size: .68rem;
        color: var(--ink-500);
        font-weight: 500;
        margin-top: 1px;
    }

    .stat-tile--brand { border-left-color: var(--brand-600); }
    .stat-tile--brand .stat-tile-top i { color: var(--brand-600); }

    .stat-tile--info { border-left-color: var(--info-600); background-color: var(--info-100); }
    .stat-tile--info .stat-tile-top i { color: var(--info-600); }

    .stat-tile--success { border-left-color: var(--success-600); background-color: var(--success-100); }
    .stat-tile--success .stat-tile-top i { color: var(--success-600); }

    .stat-tile--warning { border-left-color: var(--warning-600); background-color: var(--warning-100); }
    .stat-tile--warning .stat-tile-top i { color: var(--warning-600); }

    .stat-tile--danger { border-left-color: var(--danger-600); background-color: var(--danger-100); }
    .stat-tile--danger .stat-tile-top i { color: var(--danger-600); }

    .stat-tile--neutral { border-left-color: var(--ink-300); background-color: #f1f3f5; }
    .stat-tile--neutral .stat-tile-top i { color: var(--ink-500); }

    .stat-tile--light { border-left-color: var(--border-soft); background-color: #fff; }

    /* ---------- Gráfico ---------- */
    .chart-container {
        width: 350px;
        height: 350px;
    }

    .legend-wrapper {
        background-color: #fbfcfe;
        border: 1px solid var(--border-soft);
        border-radius: var(--radius-md);
        padding: 15px;
        height: 100%;
        max-height: 380px;
    }

    .legend-box {
        max-height: 300px;
        overflow-y: auto;
        padding-right: 5px;
    }

    .legend-box::-webkit-scrollbar { width: 6px; }
    .legend-box::-webkit-scrollbar-thumb { background-color: #c2cedb; border-radius: 4px; }

    .legend-item {
        display: flex;
        align-items: center;
        margin-bottom: 4px;
        font-size: 13.5px;
        cursor: pointer;
        padding: 5px 6px;
        border-radius: 7px;
        transition: background 0.2s;
    }

    .legend-item:hover { background-color: var(--accent-100); }
    .legend-item input[type="checkbox"] { cursor: pointer; margin-right: 8px; }
    .legend-color { width: 13px; height: 13px; margin-right: 10px; border-radius: 4px; border: 1px solid rgba(0,0,0,0.08); flex-shrink: 0; }

    /* ---------- Tablas de detalle ---------- */
    .table-stats thead th {
        background: linear-gradient(90deg, var(--brand-700), var(--brand-500)) !important;
        color: #fff !important;
    }

    .table-stats thead tr:first-child th:first-child { border-top-left-radius: var(--radius-sm); }
    .table-stats thead tr:first-child th:last-child { border-top-right-radius: var(--radius-sm); }

    /* ---------- Zona / Barrio ---------- */
    .barrio-row { border-bottom: 1px solid var(--border-soft); }
    .barrio-header { display: grid; grid-template-columns: auto 1fr auto auto; align-items: center; gap: 10px; padding: 10px 12px; cursor: pointer; background: #fff; border-radius: var(--radius-sm); }
    .barrio-header:hover { background: var(--surface); }
    .barrio-icon { color: var(--ink-300); font-size: .9rem; }
    .barrio-title { font-weight: 600; }
    .barrio-total { border: 1px solid var(--border-soft); padding: 2px 10px; border-radius: 999px; font-size: 13px; font-weight: 700; color: var(--brand-700); background: var(--brand-100); }
    .barrio-table td { border: 1px solid var(--border-soft); padding: 6px 8px; font-size: 13px; }
    .barrio-table td:nth-child(3) { width: 60px; }
    .chevron-icon { transition: transform 0.2s ease; color: var(--ink-500); }
    .chevron-icon.rotate { transform: rotate(180deg); }

    .barrio-header--zona {
        background: linear-gradient(90deg, var(--brand-100), #fff);
        border: 1px solid var(--border-soft);
        border-radius: var(--radius-md);
    }

    .barrio-header--zona:hover { background: var(--brand-100); }
    .barrio-header--zona .barrio-icon { color: var(--brand-600); font-size: 1rem; }
    .barrio-header--zona .barrio-title { font-size: .95rem; color: var(--brand-800); }

    .barrio-header--zona .barrio-total--zona {
        background: var(--brand-700);
        color: #fff;
        border-color: var(--brand-700);
    }

    .barrio-header--barrio {
        background: #fbfcfe;
        border: 1px solid var(--border-soft);
        border-radius: var(--radius-sm);
    }

    .barrio-header--barrio .barrio-icon { color: var(--accent-500); }

    @media (max-width: 767.98px) {
        .stats-header-actions {
            width: 100%;
            justify-content: space-between;
        }
    }
</style>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const rawData = @json($stats);

    let chart;
    let labels = rawData.map(d => d.label);
    let values = rawData.map(d => d.total);

    const colors = [
        '#2f7693', '#4f8ef7', '#f0a93e',
        '#1b8a63', '#8b5cf6', '#e06b5c',
        '#17a2b8', '#d8414a', '#6b7a8c'
    ];

    function renderLegend() {
        const container = document.getElementById('legend-controls');
        container.innerHTML = '';

        labels.forEach((label, index) => {
            const item = document.createElement('label');
            item.className = 'legend-item';

            item.innerHTML = `
                <input type="checkbox" checked onchange="toggleData(${index})">
                <div class="legend-color" style="background:${colors[index % colors.length]}"></div>
                <span>${label ? label : 'Sin datos'}</span>
            `;

            container.appendChild(item);
        });
    }

    function toggleData(index) {
        const meta = chart.getDatasetMeta(0);
        meta.data[index].hidden = !meta.data[index].hidden;
        chart.update();
    }

    function renderChart(type = 'doughnut', threeD = false) {
        const ctx = document.getElementById('chartLegajos');

        if (chart) chart.destroy();

        chart = new Chart(ctx, {
            type: type,
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: colors,
                    borderWidth: 1,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: type === 'bar' ? {
                    x: { display: false },
                    y: { beginAtZero: true }
                } : {}
            }
        });

        renderLegend();
    }

    renderChart();
</script>

<script>
document.querySelectorAll('.barrio-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        const target = document.querySelector(this.dataset.target);
        const icon = this.querySelector('.chevron-icon');

        if (target.classList.contains('show')) {
            target.classList.remove('show');
            icon.classList.remove('rotate');
        } else {
            target.classList.add('show');
            icon.classList.add('rotate');
        }
    });
});
</script>

@endsection
