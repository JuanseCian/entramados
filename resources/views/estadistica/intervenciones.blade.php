@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">📈 Estadísticas de Intervenciones</h3>

    <div class="alert alert-success">
        <strong>Total de intervenciones cargadas:</strong> {{ $totalIntervenciones }}
    </div>
    {{-- RESUMEN --}}
    <div class="alert alert-info">
        <strong>Legajos completos cargados:</strong> {{ $legajosCompletos }}
    </div>

    {{-- FILTROS --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('estadistica.intervenciones') }}" class="row g-3">

                <div class="col-md-3">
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

                <div class="col-md-3">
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
                    <button class="btn btn-primary w-100">Filtrar</button>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <a href="{{ route('estadistica.intervenciones.export', request()->query()) }}"
                    class="btn btn-success w-100">
                    ⬇️ Descargar
                    </a>
                </div>

            </form>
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

                {{-- SELECTOR DERECHA --}}
                <div class="col-md-4">
                    <h6 class="fw-bold mb-2">📌 Mostrar / Ocultar</h6>
                    <div id="legend-controls" class="legend-box"></div>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- ESTILOS --}}
<style>
    .chart-container {
        width: 350px;
        height: 350px;
    }

    .legend-box {
        max-height: 350px;
        overflow-y: auto;
        border-left: 1px solid #ddd;
        padding-left: 10px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        margin-bottom: 6px;
        font-size: 13px;
    }

    .legend-color {
        width: 12px;
        height: 12px;
        margin-right: 8px;
        border-radius: 3px;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const rawData = @json($stats);

    let chart;
    let labels = rawData.map(d => d.label);
    let values = rawData.map(d => d.total);

    const colors = [
        '#36A2EB','#FF6384','#FFCE56',
        '#4BC0C0','#9966FF','#FF9F40'
    ];

    function renderLegend() {
        const container = document.getElementById('legend-controls');
        container.innerHTML = '';

        labels.forEach((label, index) => {
            const item = document.createElement('div');
            item.className = 'legend-item';

            item.innerHTML = `
                <input type="checkbox" checked onchange="toggleData(${index})">
                <div class="legend-color" style="background:${colors[index % colors.length]}"></div>
                <span>${label}</span>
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
                    borderWidth: threeD ? 3 : 1,
                    hoverOffset: threeD ? 15 : 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: type === 'bar' ? {
                    x: {
                        display: false   // 👈 OCULTA LAS ETIQUETAS DEL EJE X
                    },
                    y: {
                        beginAtZero: true
                    }
                } : {}
            }

        });

        renderLegend();
    }

    renderChart();
</script>
@endsection
