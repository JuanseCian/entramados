@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">📊 Estadísticas de Legajos</h3>

     <div class="alert alert-info">
        <strong>Legajos completos cargados:</strong> {{ $legajosCompletos }}
    </div>

    {{-- FILTROS --}}
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <button class="btn btn-outline-primary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFiltros" aria-expanded="false" aria-controls="collapseFiltros">
                    <i class="bi bi-funnel"></i> Filtros
                </button>

                <button type="button" id="btnExportarTodo" class="btn btn-success btn-sm">
                    Descargar Excel & Gráfico
                </button>
            </div>

            <div class="collapse {{ request()->anyFilled(['causa_penal_id', 'barrio_id', 'genero_id', 'edad', 'anio']) ? 'show' : '' }}" id="collapseFiltros">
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

    {{-- GRAFICO + SELECTOR --}}
    <div class="card">
        <div class="card-header">Legajos por Causas Penales</div>
        <div class="card-body">
            <div class="row">

                {{-- GRAFICO --}}
                <div class="col-md-8 text-center">
                    <div class="chart-container mx-auto">
                        <canvas id="chartLegajos"></canvas>
                    </div>

                    <div class="mt-3">
                        <button onclick="renderChart('bar')" class="btn btn-outline-secondary btn-sm">Histograma</button>
                        <button onclick="renderChart('doughnut')" class="btn btn-outline-secondary btn-sm">Donut </button>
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
                                                            <td>{{ $d->causa_penal   }}</td>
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

    .simple-row {
        background-color: #fff !important;
        border: 1px solid #dee2e6;
        font-size: 14px;
    }

    .simple-row:not(.collapsed) {
        background-color: #f8f9fa !important;
    }

    .simple-row span {
        font-weight: 500;
    }

    .w-33 {
        width: 33.33%;
    }
    
    .barrio-row {
        border-bottom: 1px solid #dcdcdc;
    }

    .barrio-header {
        display: grid;
        grid-template-columns: 1fr auto auto;
        align-items: center;
        gap: 10px;
        padding: 8px 10px;
        cursor: pointer;
        background: #fff;
    }

    .barrio-header:hover {
        background: #f6f6f6;
    }

    .barrio-title {
        font-weight: 600;
    }

    .barrio-total {
        border: 1px solid #ccc;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 13px;
    }

    .barrio-table td {
        border: 1px solid #dee2e6;
        padding: 6px 8px;
        font-size: 13px;
    }

    .barrio-table td:nth-child(3) {
        width: 60px;
    }


    .barrio-body {
        padding: 10px 12px;
        background: #fafafa;
    }

    .chevron-icon {
        transition: transform 0.2s ease;
    }
    .chevron-icon.rotate {
        transform: rotate(180deg);
    }


</style>

<script>
    document.getElementById('btnExportarTodo').addEventListener('click', function () {
        const canvas = document.getElementById('chartLegajos'); // 👈 ID correcto

        if (!canvas) {
            alert('No se encontró el gráfico');
            return;
        }

        const image = canvas.toDataURL('image/png');

        fetch("{{ route('estadistica.exportLegajos') }}", {
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                chart: image
            })
        })
        .then(res => res.blob())
        .then(blob => {
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = "estadisticas.zip";
            link.click();
        });
    });
</script>


{{-- CHART --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const rawData = @json($stats);

    let chart;
    let labels = rawData.map(d => d.label);
    let values = rawData.map(d => d.total);

    const colors = [
        '#FF6384','#36A2EB','#FFCE56',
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
        const ctx = document.getElementById('chartLegajos');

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
