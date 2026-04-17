@extends('layouts.app')


<style>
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

</style>
@section('content')
@if(isset($q))
    <div class="alert alert-info">
        Resultados para: <strong>{{ $q }}</strong>
    </div>
@endif

@if($legajos->isEmpty())
    <div class="alert alert-warning">
        No se encontraron resultados
    </div>
@endif

<div class="container">
    <div class="container mt-4"> 
        <div class="card" style="width: 100%;"> 
            <div class="headerlegajo">
                Lista de legajos
            </div>

            <div class="table-responsive text-center">
                
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-uppercase small">
                        <tr>
                            <th>N° Legajo</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>DNI</th>
                            <th>Numero CUD</th>
                            <th>Fecha de Ingreso</th>
                            <th>Motivo de Ingreso</th>
                            <th>Causas Penales</th>
                            <th>Problemática</th>
                            <th>Intervenciones exteriores</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($legajos as $legajo)
                            <tr>
                                <td>{{ $legajo->numero }}</td>
                                <td>{{ $legajo->nombre }}</td>
                                <td>{{ $legajo->apellido }}</td>
                                <td>{{ $legajo->dni }}</td>
                                <td>{{ $legajo->cud ? $legajo->cud->numero_cud : 'No tiene CUD' }}</td>
                                <td>{{ \Carbon\Carbon::parse($legajo->fecha_ingreso)->format('d/m/Y') }}</td>
                                <td>{{ $legajo->motivo_ingreso }}</td>

                                <td>
                                    @if($legajo->causasPenales->isNotEmpty())
                                        @php
                                            $causas = $legajo->causasPenales->pluck('nombre');
                                            $primera = $causas->first();
                                            $resto = $causas->slice(1);
                                        @endphp

                                        <div class="causas-container position-relative">
                                            <span class="causa-principal">{{ $primera }}</span>

                                            @if($resto->isNotEmpty())
                                                <button class="btn btn-sm btn-link p-0 ms-1 toggle-causas"
                                                        type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#causas-{{ $legajo->id }}">
                                                    <i class="fa-solid fa-chevron-down"></i>
                                                </button>

                                                <div class="collapse causas-glass mt-2" id="causas-{{ $legajo->id }}">
                                                    <div class="glass-box">
                                                        <ul class="mb-0 ps-3">
                                                            @foreach($resto as $causa)
                                                                <li class="causa-item">{{ $causa }}</li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        —
                                    @endif
                                </td>
                               



                                <td>{{ $legajo->problematica->nombre ?? '—' }}</td>

                                <td class="text-center">

                                    @if(isset($personasDG[$legajo->dni]))

                                        <a href="{{ env('DIRECCION_GENERO_URL') }}/personas/{{ $personasDG[$legajo->dni] }}/edit"
                                        target="_blank"
                                        class="badge text-white px-3 py-2 text-decoration-none shadow-sm"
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

                                    @else
                                        <span class="text-muted">—</span>
                                    @endif

                                </td>

                                <td>
                                    <a href="{{ route('legajo.edit', $legajo->id) }}"
                                        class="btn btn-outline-primary btn-sm rounded-circle"
                                        title="Editar legajo">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    <form action="{{ route('legajo.destroy', $legajo->id) }}"
                                          method="POST"
                                          style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- 🔹 PAGINACIÓN (único agregado) --}}
            <div class="mt-3 mb-3 text-center">
                {{ $legajos->links() }}
            </div>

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
