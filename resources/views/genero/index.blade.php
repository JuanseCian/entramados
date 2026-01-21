@extends('layouts.adminapp')

@section('content')
<div class="content"> 

<div class="container mt-4"> 

    <div class="card"> 
        <div class="card-header custom-header">
            Géneros
        </div>
        <div class="card-body custom-table">

        <a href="{{ route('genero.create') }}" class="btn btn-primary">Crear género</a>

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
                        <th>ID</th>
                        <th>Descripción</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($generos as $genero)
                        <tr>
                            <td>{{ $genero->id }}</td>
                            <td>{{ $genero->descripcion }}</td>
                            <td>
                                <a href="{{ route('genero.edit', $genero->id) }}" class="btn btn-primary">
                                    <i class="fa-regular fa-pen-to-square">
                                        <span style="font-size:12px;"> Editar</span>
                                    </i>
                                </a>

                                <button class="btn btn-danger btn-delete" data-id="{{ $genero->id }}">
                                    <i class="fa-solid fa-trash">
                                        <span style="font-size:12px;"> Borrar</span>
                                    </i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Modal de Confirmación -->
        <div class="modal fade" id="deleteModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirmar Eliminación</h5>
                        <button type="button" class="modalclose" data-bs-dismiss="modal">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="deleteForm" method="POST">
                            @csrf
                            @method('DELETE')
                            <p>¿Por qué quieres eliminar este género?</p>
                            <div class="mb-3">
                                <textarea class="form-control" name="motivo" rows="3" required></textarea>
                            </div>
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
        let id = $(this).data('id');
        let formAction = "{{ route('genero.destroy', ':id') }}";
        formAction = formAction.replace(':id', id);
        $('#deleteForm').attr('action', formAction);
        $('#deleteModal').modal('show');
    });

    $('#deleteForm').on('submit', function(e) {
        e.preventDefault();
        let form = $(this);

        Swal.fire({
            title: '¿Estás seguro?',
            text: 'El género será eliminado permanentemente.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: form.serialize(),
                    success: function() {
                        Swal.fire('Eliminado', 'El género fue eliminado.', 'success')
                        .then(() => location.reload());
                    },
                    error: function() {
                        Swal.fire('Error', 'No se pudo eliminar el género.', 'error');
                    }
                });
            }
        });
    });

});
</script>

@endsection
