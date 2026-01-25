@extends('layouts.app')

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
                            <th>Fecha de Ingreso</th>
                            <th>Motivo de Ingreso</th>
                            <th>Causas Penales</th>
                            <th>Problemática</th>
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
                                <td>{{ \Carbon\Carbon::parse($legajo->fecha_ingreso)->format('d/m/Y') }}</td>
                                <td>{{ $legajo->motivo_ingreso }}</td>

                                <td>
                                    @if($legajo->causasPenales->isNotEmpty())
                                        {{ $legajo->causasPenales->pluck('nombre')->join(', ') }}
                                    @else
                                        —
                                    @endif
                                </td>

                                <td>{{ $legajo->problematica->nombre ?? '—' }}</td>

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
