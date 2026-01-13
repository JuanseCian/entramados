@extends('layouts.adminapp')

@section('content')
<div class="content"> 

<div class="container mt-4"> 

    <div class="card"> 
        <div class="card-header custom-header">
            Tipos de intervención
        </div>

        <div class="card-body custom-table">

            <a href="{{ route('tipo_intervencion.create') }}" class="btn btn-primary">
                Crear tipo de intervención
            </a>

            @if (session('success'))
                <div class="alert alert-success mt-2">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger mt-2">
                    {{ session('error') }}
                </div>
            @endif

            <br><br>

            <div class="table-responsive text-center">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tipos as $tipo)
                            <tr>
                                <td>{{ $tipo->id }}</td>
                                <td>{{ $tipo->nombre }}</td>
                                <td>
                                    <a href="{{ route('tipo_intervencion.edit', $tipo->id) }}"
                                       class="btn btn-primary">
                                        <i class="fa-regular fa-pen-to-square">
                                            <span style="font-size: 12px; font-family: Helvetica, Arial, sans-serif; text-transform: none;">
                                                Editar
                                            </span>
                                        </i>
                                    </a>

                                    <button class="btn btn-danger btn-delete"
                                            data-id="{{ $tipo->id }}">
                                        <i class="fa-solid fa-trash">
                                            <span style="font-size: 12px; font-family: Helvetica, Arial, sans-serif; text-transform: none;">
                                                Borrar
                                            </span>
                                        </i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach

                        @if ($tipos->isEmpty())
                            <tr>
                                <td colspan="3" class="text-muted">
                                    No hay tipos de intervención cargados
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Modal de Confirmación para Eliminar -->
            <div class="modal fade" id="deleteModal" tabindex="-1"
                 aria-labelledby="deleteModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteModalLabel">
                                Confirmar Eliminación
                            </h5>
                            <button type="button" class="modalclose"
                                    data-bs-dismiss="modal" aria-label="Close">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>

                        <div class="modal-body">
                            <form id="deleteForm" method="POST">
                                @csrf
                                @method('DELETE')

                                <p>
                                    ¿Por qué quieres eliminar este tipo de intervención?
                                </p>

                                <div class="mb-3">
                                    <textarea placeholder="Escriba su motivo aquí..."
                                              class="form-control"
                                              id="motivo"
                                              name="motivo"
                                              rows="3"
                                              required></textarea>
                                </div>

                                <button type="button"
                                        class="btn btn-secondary"
                                        data-bs-dismiss="modal">
                                    Cancelar
                                </button>

                                <button type="submit"
                                        class="btn btn-danger">
                                    Aceptar y Eliminar
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- JS --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    // Al hacer clic en el botón de borrar, se abre el modal y se asigna la acción al formulario
    $('.btn-delete').on('click', function() {
        var id = $(this).data('id');
        var formAction = "{{ route('tipo_intervencion.destroy', ':id') }}";
        formAction = formAction.replace(':id', id);
        $('#deleteForm').attr('action', formAction);
        $('#deleteModal').modal('show');
    });

    // Al enviar el formulario del modal
    $('#deleteForm').on('submit', function(e) {
        e.preventDefault();
        var form = $(this);

        // Mostrar confirmación con SweetAlert
        Swal.fire({
            title: '¿Estás seguro?',
            text: 'El tipo de intervención será eliminado permanentemente.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: form.serialize(),
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Eliminado',
                                text: 'El tipo de intervención ha sido eliminada.',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: 'Hubo un problema al eliminar el tipo de intervención.',
                                icon: 'error',
                                confirmButtonText: 'Aceptar'
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            title: 'Error',
                            text: 'Hubo un error al procesar la solicitud.',
                            icon: 'error',
                            confirmButtonText: 'Aceptar'
                        });
                    }
                });
            }
        });
    });
});
</script>
@endsection
