@extends('layouts.adminapp')

@section('content')
<div class="content">

<div class="container mt-4">

    <div class="card">
        <div class="card-header custom-header">
            Derivaciones Recibidas
        </div>
        <div class="card-body custom-table">
            <a href="{{ route('derivado.create') }}" class="btn btn-primary">Registrar derivación recibida</a>

            @if (session('success'))
                <div class="alert alert-success mt-2">
                    {{ session('success') }}
                </div>
            @endif

            <br><br>

            <div class="table-responsive text-center">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Nombre</th>
                            <th>DNI</th>
                            <th>Origen</th>
                            <th>Problemática</th>
                            <th>Estado</th>
                            <th>Legajo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($derivados as $derivado)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($derivado->fecha_derivacion)->format('d/m/Y') }}</td>
                                <td>{{ $derivado->apellido }}, {{ $derivado->nombre }}</td>
                                <td>{{ $derivado->dni ?? '—' }}</td>
                                <td>{{ $derivado->derivacion->descripcion ?? '—' }}</td>
                                <td>{{ $derivado->problematica->nombre ?? '—' }}</td>
                                <td>
                                    @if($derivado->incorporado)
                                        <span class="badge bg-success">Incorporado</span>
                                    @else
                                        <span class="badge bg-danger">No incorporado</span>
                                    @endif
                                </td>
                                <td>{{ $derivado->legajo->numero ?? '—' }}</td>
                                <td>
                                    <a href="{{ route('derivado.edit', $derivado->id) }}" class="btn btn-primary">
                                        <i class="fa-regular fa-pen-to-square"></i> Editar
                                    </a>
                                    <button class="btn btn-danger btn-delete" data-id="{{ $derivado->id }}">
                                        <i class="fa-solid fa-trash"></i> Borrar
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteModalLabel">Confirmar Eliminación</h5>
                            <button type="button" class="modalclose" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                        <div class="modal-body">
                            <form id="deleteForm" method="POST">
                                @csrf
                                @method('DELETE')
                                <p>¿Seguro que querés eliminar este registro?</p>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-danger">Aceptar y Eliminar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    $('.btn-delete').on('click', function() {
        var id = $(this).data('id');
        var formAction = "{{ route('derivado.destroy', ':id') }}";
        formAction = formAction.replace(':id', id);
        $('#deleteForm').attr('action', formAction);
        $('#deleteModal').modal('show');
    });
});
</script>
@endsection
