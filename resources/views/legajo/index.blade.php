@extends('layouts.app')

@section('content')
<style>
    /* Estilos originales de botones */
    .btn-direccion-genero {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 600;
        color: #fff;
        text-decoration: none;
        background: linear-gradient(135deg, #6a63c7, #8b85ff);
        transition: all 0.2s ease;
    }

    .btn-direccion-genero:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 10px rgba(106, 99, 199, 0.3);
    }

    .areas-text {
        font-size: 0.65rem;
        color: #6c757d;
        margin-top: 4px;
    }

    /* NUEVOS ESTILOS PARA AJUSTAR LA TABLA */
    .table-compact th, .table-compact td {
        font-size: 0.85rem; /* Achicamos un poco la letra para que entre todo */
        vertical-align: middle;
        padding-top: .7rem;
        padding-bottom: .7rem;
    }

    .no-wrap {
        white-space: nowrap; /* Evita que los textos cortos se corten en varias líneas */
    }

    .col-texto-largo {
        max-width: 180px; /* Limita el ancho de textos largos como el motivo */
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis; /* Agrega "..." si es muy largo */
    }

    .card-full-width {
        border-radius: var(--radius-lg, 14px);
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .headerlegajo {
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: #fff !important;
    }

    .headerlegajo-title {
        display: flex;
        align-items: center;
        gap: .6rem;
    }

    .headerlegajo-badge {
        background: rgba(255,255,255,.18);
        color: #fff;
        font-size: .75rem;
        font-weight: 600;
        padding: .3rem .75rem;
        border-radius: 999px;
    }

    .legajo-pill {
        display: inline-block;
        background-color: var(--brand-100, #e7f1f5);
        color: var(--brand-800, #163a49);
        font-weight: 700;
        font-size: .78rem;
        padding: .3rem .65rem;
        border-radius: 999px;
        letter-spacing: .02em;
    }

    .btn-edit-legajo {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background-color: var(--accent-100, #e8f0fe);
        color: var(--accent-600, #3b74d6);
        border: none;
        transition: background-color .15s ease, color .15s ease, transform .15s ease;
    }

    .btn-edit-legajo:hover {
        background-color: var(--accent-500, #4f8ef7);
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-edit-legajo i {
        font-size: .85rem;
    }

    /* Ajuste para que los números de paginación tengan un tamaño normal */
    .pagination {
        margin-bottom: 0;
        gap: 2px;
    }

    .page-link {
        padding: 0.5rem 0.75rem;
        font-size: 0.85rem;
        color: #6a63c7;
        border-radius: 5px !important;
        border: 1px solid #dee2e6;
    }

    .page-item.active .page-link {
        background-color: #6a63c7;
        border-color: #6a63c7;
    }

    .page-link:hover {
        background-color: #f8f9fa;
        color: #8b85ff;
    }
</style>

@if(isset($q))
    <div class="alert alert-info mx-4 mt-3">
        Resultados para: <strong>{{ $q }}</strong>
    </div>
@endif

@if($legajos->isEmpty())
    <div class="alert alert-warning mx-4 mt-3">
        No se encontraron resultados
    </div>
@endif

<div class="container-fluid px-4 py-4"> 
    <div class="card card-full-width w-100"> 
        <div class="card-header fw-bold headerlegajo py-3 px-4">
            <span class="headerlegajo-title"><i class="fa-solid fa-folder-open"></i> Lista de legajos</span>
            <span class="headerlegajo-badge">{{ $legajos->total() }} en total</span>
        </div>

        <div class="table-responsive text-center">
            <table class="table table-hover table-compact align-middle mb-0">
                <thead class="text-uppercase small">
                    <tr>
                        <th class="no-wrap">Legajo</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th class="no-wrap">DNI</th>
                        <th class="no-wrap">Fecha Ingreso</th>
                        <th>Motivo</th>
                        <th>Causas Penales</th>
                        <th>Carga externa</th>
                        <th class="no-wrap text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($legajos as $legajo)
                        <tr>
                            <td class="no-wrap"><span class="legajo-pill">{{ $legajo->numero }}</span></td>
                            <td>{{ $legajo->nombre }}</td>
                            <td>{{ $legajo->apellido }}</td>
                            <td class="no-wrap">{{ $legajo->dni }}</td>
                            <td class="no-wrap">{{ \Carbon\Carbon::parse($legajo->fecha_ingreso)->format('d/m/Y') }}</td>
                            <td class="col-texto-largo" title="{{ $legajo->motivo_ingreso }}">{{ $legajo->motivo_ingreso }}</td>

                            <td>
                                @if($legajo->causasPenales->isNotEmpty())
                                    @php
                                        $causas = $legajo->causasPenales->pluck('nombre');
                                        $primera = $causas->first();
                                        $resto = $causas->slice(1);
                                    @endphp

                                    <div class="causas-container position-relative text-start">
                                        <span class="causa-principal fw-semibold">{{ $primera }}</span>

                                        @if($resto->isNotEmpty())
                                            <button class="btn btn-sm btn-link p-0 ms-1 toggle-causas text-decoration-none"
                                                    type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#causas-{{ $legajo->id }}">
                                                <i class="fa-solid fa-chevron-down text-muted"></i>
                                            </button>

                                            <div class="collapse causas-glass mt-2" id="causas-{{ $legajo->id }}">
                                                <div class="glass-box p-2 bg-light rounded border">
                                                    <ul class="mb-0 ps-3 small text-start">
                                                        @foreach($resto as $causa)
                                                            <li class="causa-item">{{ $causa }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            <td class="text-center">
                                @if($legajo->prodenya_legajo_numero)
                                    <a href="{{ $legajo->prodenya_url }}"
                                       target="_blank" rel="noopener"
                                       class="badge text-white px-3 py-2 text-decoration-none shadow-sm mb-1 d-inline-block no-wrap"
                                       style="background: linear-gradient(45deg, #2c4a5e, #397461); border-radius: 50px;"
                                       title="Legajo vinculado en Prodenya">
                                        Prodenya · {{ $legajo->prodenya_legajo_numero }}
                                    </a>
                                @endif
                                @if(isset($personasDG[$legajo->dni]))
                                    <a href="{{ env('DIRECCION_GENERO_URL') }}/personas/{{ $personasDG[$legajo->dni] }}/edit"
                                       target="_blank"
                                       class="badge text-white px-3 py-2 text-decoration-none shadow-sm mb-1 d-inline-block no-wrap"
                                       style="background: linear-gradient(45deg, #6f42c1, #8959e0); border-radius: 50px;">
                                        Dirección de Género
                                    </a>

                                    {{-- AREAS --}}
                                    <div class="d-flex gap-1 justify-content-center flex-wrap mt-1">
                                        @foreach($areasDG[$legajo->dni] ?? [] as $area)
                                            @if($area == 'IVE')
                                                <span class="badge text-white px-2 py-1"
                                                      style="background: linear-gradient(45deg, #28a745, #34ce57); border-radius: 50px;">
                                                    IVE
                                                </span>
                                            @endif

                                            @if($area == 'GÉNERO')
                                                <span class="badge text-white px-2 py-1"
                                                      style="background: linear-gradient(45deg, #6f42c1, #8959e0); border-radius: 50px;">
                                                    GÉNERO
                                                </span>
                                            @endif

                                            @if($area == 'MASCULINIDADES')
                                                <span class="badge text-white px-2 py-1"
                                                      style="background: linear-gradient(45deg, #00667b, #008ba8); border-radius: 50px;">
                                                    MASCULINIDADES
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                @elseif(! $legajo->prodenya_legajo_numero)
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            <td class="text-center no-wrap">
                                <a href="{{ route('legajo.edit', $legajo->id) }}?page={{ $legajos->currentPage() }}"
                                   class="btn-edit-legajo"
                                   title="Editar legajo">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                <form action="{{ route('legajo.destroy', $legajo->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- 🔹 PAGINACIÓN --}}
        <div class="mt-4 mb-3 d-flex justify-content-center">
            <nav aria-label="Navegación de legajos">
                {{ $legajos->links() }}
            </nav>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if (session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: '¡Éxito!',
        text: '{{ session('success') }}',
        confirmButtonText: 'Aceptar'
    });
</script>
@endif
@endsection