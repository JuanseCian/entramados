@extends('layouts.app')

@section('content')
<div class="container">

    <div class="header-section mb-4">
        <h3 class="mb-3">📊 Estadísticas de Legajos</h3>

        <div class="alert alert-info mb-2">
            <strong>Total de Legajos creados:</strong> {{ $totalLegajos }}
        </div>

        <div class="alert alert-secondary mb-3">
            <strong>Total de Causas Penales asociadas:</strong> {{ $totalCausasPenales }}
        </div>

        {{-- NUEVO: INDICADORES DE SEGUIMIENTO --}}
        <div class="row g-3 mb-3">
            <div class="col-6 col-md-3">
                <div class="indicador-card bg-info-subtle">
                    <div class="indicador-valor">{{ $totalActividadGrupal }}</div>
                    <div class="indicador-label">Asisten a actividad grupal</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="indicador-card bg-info-subtle">
                    <div class="indicador-valor">{{ $totalAcompIndividual }}</div>
                    <div class="indicador-label">Acompañamiento individual</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="indicador-card bg-info-subtle">
                    <div class="indicador-valor">{{ $totalAmbasModalidades }}</div>
                    <div class="indicador-label">Asisten a ambas modalidades</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="indicador-card bg-warning-subtle">
                    <div class="indicador-valor">{{ $totalAprehendidosEnMes }}</div>
                    <div class="indicador-label">Aprehendidos en el mes posterior al ingreso</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="indicador-card bg-warning-subtle">
                    <div class="indicador-valor">{{ $totalContinuaProcesoPenal }}</div>
                    <div class="indicador-label">Continúan el proceso penal</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="indicador-card bg-warning-subtle">
                    <div class="indicador-valor">{{ $totalDetenidos }}</div>
                    <div class="indicador-label">Estuvieron detenidos</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="indicador-card bg-success-subtle">
                    <div class="indicador-valor">
                        {{ $totalNuevosIngresosMesActual }}
                        <small class="text-muted fs-6">
                            ({{ $totalNuevosIngresosMesAnterior }} mes anterior)
                        </small>
                    </div>
                    <div class="indicador-label">Nuevos ingresos este mes</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="indicador-card bg-danger-subtle">
                    <div class="indicador-valor">{{ $totalDerivadosNoIncorporados }}</div>
                    <div class="indicador-label">Derivados no incorporados al programa</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="indicador-card bg-danger-subtle">
                    <div class="indicador-valor">{{ $totalBajas }}</div>
                    <div class="indicador-label">Bajas en el programa</div>
                </div>
            </div>
        </div>

        {{-- NUEVO: GÉNERO Y FRANJAS ETARIAS --}}
        <div class="row g-3 mb-3">
            <div class="col-6 col-md-2">
                <div class="indicador-card bg-primary-subtle">
                    <div class="indicador-valor">{{ $totalVarones }}</div>
                    <div class="indicador-label">Varones</div>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="indicador-card bg-primary-subtle">
                    <div class="indicador-valor">{{ $totalMujeres }}</div>
                    <div class="indicador-label">Mujeres</div>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="indicador-card bg-primary-subtle">
                    <div class="indicador-valor">{{ $totalNoBinarios }}</div>
                    <div class="indicador-label">No binarios</div>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="indicador-card bg-secondary-subtle">
                    <div class="indicador-valor">{{ $totalNNyA }}</div>
                    <div class="indicador-label">Niños, niñas y adolescentes (menores de 18)</div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-6 col-md-2">
                <div class="indicador-card bg-light border">
                    <div class="indicador-valor">{{ $totalHasta13 }}</div>
                    <div class="indicador-label">Hasta 13 años</div>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="indicador-card bg-light border">
                    <div class="indicador-valor">{{ $total14a15 }}</div>
                    <div class="indicador-label">14 a 15 años</div>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="indicador-card bg-light border">
                    <div class="indicador-valor">{{ $total16a17 }}</div>
                    <div class="indicador-label">16 a 17 años</div>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="indicador-card bg-light border">
                    <div class="indicador-valor">{{ $total18a21 }}</div>
                    <div class="indicador-label">18 a 21 años</div>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="indicador-card bg-light border">
                    <div class="indicador-valor">{{ $totalMas22 }}</div>
                    <div class="indicador-label">Más de 22 años</div>
                </div>
            </div>
        </div>

        {{-- BOTONES Y FILTROS --}}
        <div>
            <div class="d-flex justify-content-between align-items-center">
                <button class="btn btn-outline-primary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFiltros" aria-expanded="false" aria-controls="collapseFiltros">
                    <i class="bi bi-funnel"></i> Filtros
                </button>

                <a href="{{ route('estadistica.exportLegajos', request()->query()) }}" class="btn btn-success btn-sm">
                    Descargar Excel
                </a>
            </div>

            <div class="collapse mt-3 {{ request()->anyFilled(['causa_penal_id', 'barrio_id', 'genero_id', 'edad', 'anio']) ? 'show' : '' }}" id="collapseFiltros">
                <div class="card card-body">
                    <form method="GET" action="{{ route('estadistica.legajos') }}" class="row g-3">
                        <div class="col-md-4">
                            <label>Causa Penal</label>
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
                            <label>Barrio</label>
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
                            <label>Género</label>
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
                            <label>Edad</label>
                            <input type="number" name="edad" class="form-control" value="{{ request('edad') }}">
                        </div>
                        <div class="col-md-2">
                            <label>Año</label>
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
        </div>
    </div>

    {{-- GRAFICO --}}
    <div class="card">
        <div class="card-header">📊 Legajos por Causas Penales</div>
        <div class="card-body">
            <div class="row">
                {{-- GRAFICO --}}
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
                        <h6 class="fw-bold mb-3 border-bottom pb-2">📌 Mostrar / Ocultar</h6>
                        <div id="legend-controls" class="legend-box"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- DETALLE POR GENERO --}}
    <div class="card mt-4">
        <div class="card-header">👤 Casos por Género</div>
        <div class="card-body">
            <table class="table table-sm">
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
        <div class="card-header">🎂 Casos por Rango de Edad</div>
        <div class="card-body">
            <table class="table table-sm">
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
        <div class="card-header">📍 Casos por Zona y Barrio</div>
        <div class="card-body p-2">
            <div class="accordion" id="accordionZonas">
                @foreach($statsPorZona->groupBy('zona') as $zona => $barriosZona)
                    <div class="accordion-item border-0 mb-2">
                        {{-- ZONA --}}
                        <div class="barrio-row">
                            <div class="barrio-header barrio-btn fw-bold" data-target="#zona{{ \Str::slug($zona) }}">
                                <span class="barrio-title"> {{ $zona }}</span>
                                <span class="barrio-total">
                                    {{ $barriosZona->sum('total') }}
                                </span>
                                <i class="bi bi-chevron-down chevron-icon"></i>
                            </div>

                            <div id="zona{{ \Str::slug($zona) }}" class="barrio-collapse collapse">
                                {{-- BARRIOS DENTRO DE ZONA --}}
                                @foreach($barriosZona->groupBy('barrio') as $barrio => $items)
                                    <div class="barrio-row ms-3">
                                        <div class="barrio-header barrio-btn" data-target="#barrio{{ \Str::slug($zona.$barrio) }}">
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
    .header-section {
        background-color: #ffffff;
        padding: 14px 18px;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .header-section h3 {
        font-size: 1.15rem;
        margin-bottom: .5rem !important;
    }

    .header-section .row.g-3 {
        --bs-gutter-x: .5rem;
        --bs-gutter-y: .5rem;
    }

    .header-section .mb-3 {
        margin-bottom: .5rem !important;
    }

    .header-section .mb-4 {
        margin-bottom: .6rem !important;
    }

    .header-section .alert {
        padding: .4rem .8rem;
        font-size: .82rem;
    }

    .chart-container {
        width: 350px;
        height: 350px;
    }

    .indicador-card {
        border-radius: 6px;
        padding: 6px 10px;
        height: 100%;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }

    .indicador-valor {
        font-size: 1.15rem;
        font-weight: 700;
        line-height: 1.1;
    }

    .indicador-label {
        font-size: 0.68rem;
        color: #495057;
        margin-top: 2px;
        line-height: 1.15;
    }

    
    .legend-wrapper {
        background-color: #fbfcfe;
        border: 1px solid #e4eaf0;
        border-radius: 12px;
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

    .legend-item:hover { background-color: #e8f0fe; }
    .legend-item input[type="checkbox"] { cursor: pointer; margin-right: 8px; }
    .legend-color { width: 13px; height: 13px; margin-right: 10px; border-radius: 4px; border: 1px solid rgba(0,0,0,0.08); flex-shrink: 0; }

    
    .barrio-row { border-bottom: 1px solid #dcdcdc; }
    .barrio-header { display: grid; grid-template-columns: 1fr auto auto; align-items: center; gap: 10px; padding: 8px 10px; cursor: pointer; background: #fff; }
    .barrio-header:hover { background: #f6f6f6; }
    .barrio-title { font-weight: 600; }
    .barrio-total { border: 1px solid #ccc; padding: 2px 8px; border-radius: 4px; font-size: 13px; }
    .barrio-table td { border: 1px solid #dee2e6; padding: 6px 8px; font-size: 13px; }
    .barrio-table td:nth-child(3) { width: 60px; }
    .chevron-icon { transition: transform 0.2s ease; }
    .chevron-icon.rotate { transform: rotate(180deg); }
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