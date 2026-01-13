@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">📊 Estadísticas de Legajos</h3>

    {{-- FILTROS --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('estadistica.legajos') }}" class="row g-3">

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
                    <button class="btn btn-primary w-100">Filtrar</button>
                </div>

            </form>
        </div>
    </div>

    {{-- GRAFICO --}}
    <div class="card">
        <div class="card-header">Legajos por Problemática / Sub-problemática</div>
        <div class="card-body text-center">

            {{-- CONTENEDOR DEL GRAFICO --}}
            <div class="chart-container mx-auto">
                <canvas id="chartLegajos"></canvas>
            </div>

            <div class="mt-3">
                <button onclick="renderChart('bar')" class="btn btn-outline-secondary btn-sm">Histograma</button>
                <button onclick="renderChart('doughnut')" class="btn btn-outline-secondary btn-sm">Donut 2D</button>
                <button onclick="renderChart('doughnut', true)" class="btn btn-outline-secondary btn-sm">Donut 3D</button>
            </div>
        </div>
    </div>
</div>

{{-- ESTILOS --}}
<style>
    .chart-container {
        width: 400px;
        height: 400px;
    }
</style>

{{-- CHART --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const dataStats = @json($stats);
    let chart;

    function renderChart(type = 'doughnut', threeD = false) {
        const ctx = document.getElementById('chartLegajos');

        if (chart) chart.destroy();

        chart = new Chart(ctx, {
            type: type,
            data: {
                labels: dataStats.map(d => d.label),
                datasets: [{
                    data: dataStats.map(d => d.total),
                    backgroundColor: [
                        '#FF6384','#36A2EB','#FFCE56',
                        '#4BC0C0','#9966FF','#FF9F40'
                    ],
                    borderWidth: threeD ? 3 : 1,
                    hoverOffset: threeD ? 15 : 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false, // 🔑 CLAVE
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            font: { size: 11 }
                        }
                    }
                }
            }
        });
    }

    renderChart();
</script>
@endsection
