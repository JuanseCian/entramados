@extends('layouts.app')

@section('content')
<div class="container">

    {{-- TÍTULO --}}
    <div class="row mb-3">
        <div class="col">
            <h2 class="fw-bold">📊 Estadísticas del Sistema</h2>
            <p class="text-muted">Resumen general de legajos e intervenciones</p>
        </div>
    </div>

    {{-- FILTROS --}}
    <div class="row mb-4">
        <div class="col-12">
            <form method="GET" class="card shadow-sm p-4">

                <div class="row g-3 align-items-end">

                    {{-- AÑO --}}
                    <div class="col-12 col-md-2">
                        <label class="form-label fw-semibold">Año</label>
                        <select name="anio" class="form-select">
                            <option value="">Todos</option>
                            @foreach($anios as $anio)
                                <option value="{{ $anio }}" {{ $filtros->anio == $anio ? 'selected' : '' }}>
                                    {{ $anio }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- EDAD --}}
                    <div class="col-12 col-md-1">
                        <label class="form-label fw-semibold">Edad</label>
                        <input type="number"
                            name="edad"
                            class="form-control"
                            min="0"
                            value="{{ $filtros->edad }}">
                    </div>

                    {{-- BARRIO --}}
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-semibold">Barrio</label>
                        <select name="barrio_id" class="form-select">
                            <option value="">Todos</option>
                            @foreach($barrios as $b)
                                <option value="{{ $b->id }}" {{ $filtros->barrio_id == $b->id ? 'selected' : '' }}>
                                    {{ $b->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- PROBLEMÁTICA --}}
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-semibold">Problemática</label>
                        <select name="problematica_id" class="form-select">
                            <option value="">Todas</option>
                            @foreach($problematicas as $p)
                                <option value="{{ $p->id }}" {{ $filtros->problematica_id == $p->id ? 'selected' : '' }}>
                                    {{ $p->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- SUB PROBLEMÁTICA --}}
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-semibold">Sub-problemática</label>
                        <select name="sub_problematica_id" class="form-select">
                            <option value="">Todas</option>
                            @foreach($subProblematicas as $sp)
                                <option value="{{ $sp->id }}" {{ $filtros->sub_problematica_id == $sp->id ? 'selected' : '' }}>
                                    {{ $sp->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- DERIVACIÓN --}}
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-semibold">Derivación</label>
                        <select name="derivacion_id" class="form-select">
                            <option value="">Todas</option>
                            @foreach($derivaciones as $d)
                                <option value="{{ $d->id }}" {{ $filtros->derivacion_id == $d->id ? 'selected' : '' }}>
                                    {{ $d->descripcion }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    

                    {{-- BOTONES --}}
                    <div class="col-12 col-md-4 text-end">
                        <button class="btn btn-dark me-2">
                            <i class="bi bi-funnel"></i> Filtrar
                        </button>
                        <a href="{{ route('estadistica.index') }}" class="btn btn-outline-secondary">
                            Limpiar
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>



    {{-- CARDS --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h6 class="text-muted">Total Legajos</h6>
                    <h2 class="fw-bold">{{ $totalLegajos }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h6 class="text-muted">Total Intervenciones</h6>
                    <h2 class="fw-bold">{{ $totalIntervenciones }}</h2>
                </div>
            </div>
        </div>
    </div>

    {{-- GRÁFICO --}}
    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header fw-bold">
                    Legajos por Problemática
                    @if($filtros->anio)
                        ({{ $filtros->anio }})
                    @endif

                </div>
                <div class="card-body">
                    <canvas id="legajosPorProblematica"></canvas>
                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('legajosPorProblematica'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($legajosPorProblematica->pluck('problematica.nombre')) !!},
        datasets: [{
            label: 'Cantidad de Legajos',
            data: {!! json_encode($legajosPorProblematica->pluck('total')) !!},
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
@endsection
