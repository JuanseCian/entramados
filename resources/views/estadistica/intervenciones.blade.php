@extends('layouts.app')

@section('content')
<div class="container">

    {{-- CABECERA CON FONDO (HEADER SECTION) --}}
    <div class="header-section mb-4">
        <h3 class="mb-3">📈 Estadísticas de Intervenciones</h3>

        <div class="alert alert-success mb-3">
            <strong>Total de intervenciones cargadas:</strong> {{ $totalIntervenciones }}
        </div>
        
        {{-- FORMULARIO DE FILTROS --}}
        <div>
            <div class="d-flex justify-content-between align-items-center">
                <button class="btn btn-outline-primary btn-sm" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapseFiltros"
                        aria-expanded="false"
                        aria-controls="collapseFiltros">
                    <i class="bi bi-funnel"></i> Filtros
                </button>

                <a href="{{ route('estadistica.intervenciones.export', request()->query()) }}"
                class="btn btn-success btn-sm">
                    Descargar Excel
                </a>
            </div>

            <div class="collapse mt-3 {{ request()->anyFilled(['id_problematica','id_sub_problematica','anio','derivacion_id','tipo_intervencion_id']) ? 'show' : '' }}"
                id="collapseFiltros">

                <div class="card card-body">
                    <form method="GET" action="{{ route('estadistica.intervenciones') }}" class="row g-3">

                        <div class="col-md-3">
                            <label>Derivación</label>
                            <select name="derivacion_id" class="form-control">
                                <option value="">Todas</option>
                                @foreach($derivaciones as $d)
                                    <option value="{{ $d->id }}" {{ request('derivacion_id') == $d->id ? 'selected' : '' }}>
                                        {{ $d->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label>Problemática</label>
                            <select name="id_problematica" class="form-control">
                                <option value="">Todas</option>
                                @foreach($problematicas as $p)
                                    <option value="{{ $p->id }}" {{ request('id_problematica') == $p->id ? 'selected' : '' }}>
                                        {{ $p->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label>Sub-problemática</label>
                            <select name="id_sub_problematica" class="form-control">
                                <option value="">Todas</option>
                                @foreach($subProblematicas as $sp)
                                    <option value="{{ $sp->id }}" {{ request('id_sub_problematica') == $sp->id ? 'selected' : '' }}>
                                        {{ $sp->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label>Tipo de intervención</label>
                            <select name="tipo_intervencion_id" class="form-control">
                                <option value="">Todas</option>
                                @foreach($tiposIntervencion as $t)
                                    <option value="{{ $t->id }}" {{ request('tipo_intervencion_id') == $t->id ? 'selected' : '' }}>
                                        {{ $t->nombre }}
                                    </option>
                                @endforeach
                            </select>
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
                            <a href="{{ route('estadistica.intervenciones') }}"
                            class="btn btn-secondary w-100"
                            title="Limpiar filtros">
                                <i class="bi bi-x-circle"></i>
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    </div>

    {{-- GRAFICO + SELECTOR --}}
    <div class="card">
        <div class="card-header">Intervenciones por Problemática / Sub-problemática</div>
        <div class="card-body">
            <div class="row">

                {{-- GRAFICO --}}
                <div class="col-md-8 text-center">
                    <div class="chart-container mx-auto">
                        <canvas id="chartIntervenciones"></canvas>
                    </div>

                    <div class="mt-3">
                        <button onclick="renderChart('bar')" class="btn btn-outline-secondary btn-sm">Histograma</button>
                        <button onclick="renderChart('doughnut')" class="btn btn-outline-secondary btn-sm">Donut 2D</button>
                    </div>
                </div>

                {{-- SELECTOR DERECHA (Estilo unificado) --}}
                <div class="col-md-4 d-flex flex-column justify-content-center">
                    <div class="legend-wrapper">
                        <h6 class="fw-bold mb-3 border-bottom pb-2">📌 Mostrar / Ocultar</h6>
                        <div id="legend-controls" class="legend-box"></div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- ESTILOS UNIFICADOS --}}
<style>
    /* --- ESTILO DE CABECERA (Fondo blanco) --- */
    .header-section {
        background-color: #ffffff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .form-label {
        font-size: 0.9rem;
        margin-bottom: 0.3rem;
    }

    .chart-container {
        width: 350px;
        height: 350px;
    }

    /* --- ESTILOS DE LEYENDA (Igual al anterior) --- */
    .legend-wrapper {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 8px;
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
    .legend-box::-webkit-scrollbar-thumb { background-color: #ccc; border-radius: 4px; }

    .legend-item {
        display: flex;
        align-items: center;
        margin-bottom: 8px;
        font-size: 14px;
        cursor: pointer;
        padding: 4px;
        border-radius: 4px;
        transition: background 0.2s;
    }

    .legend-item:hover { background-color: #e2e6ea; }
    .legend-item input[type="checkbox"] { cursor: pointer; margin-right: 8px; }
    .legend-color { width: 14px; height: 14px; margin-right: 10px; border-radius: 3px; border: 1px solid rgba(0,0,0,0.1); }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const rawData = @json($stats);

    let chart;
    let labels = rawData.map(d => d.label);
    let values = rawData.map(d => d.total);

    const colors = [
        '#36A2EB','#FF6384','#FFCE56',
        '#4BC0C0','#9966FF','#FF9F40',
        '#FF5733','#33FF57','#3357FF'
    ];

    function renderLegend() {
        const container = document.getElementById('legend-controls');
        container.innerHTML = '';

        labels.forEach((label, index) => {
            const item = document.createElement('label'); // Usamos label para click area
            item.className = 'legend-item';

            item.innerHTML = `
                <input type="checkbox" checked onchange="toggleData(${index})">
                <div class="legend-color" style="background:${colors[index % colors.length]}"></div>
                <span>${label ? label : 'Sin especificar'}</span>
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
        const ctx = document.getElementById('chartIntervenciones');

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
@endsection