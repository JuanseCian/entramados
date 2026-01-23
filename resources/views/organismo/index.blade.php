@extends('layouts.adminapp')

@section('content')
<div class="content"> 
<div class="container mt-4"> 
    <div class="card"> 
        <div class="card-header custom-header">
            Organismos
        </div>
        <div class="card-body custom-table">
        <a href="{{ route('organismo.create') }}" class="btn btn-primary">Crear organismo</a>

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
                @foreach ($organismos as $organismo)
                    <tr>
                        <td>{{ $organismo->id }}</td>
                        <td>{{ $organismo->descripcion }}</td>
                        <td>
                            <a href="{{ route('organismo.edit', $organismo->id) }}" class="btn btn-primary">
                                <i class="fa-regular fa-pen-to-square"><span> Editar</span></i>
                            </a>
                            <button class="btn btn-danger btn-delete" data-id="{{ $organismo->id }}">
                                <i class="fa-solid fa-trash"><span> Borrar</span></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="deleteModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Confirmar Eliminación</h5>
                        <button type="button" class="modalclose" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    <div class="modal-body">
                        <form id="deleteForm" method="POST">
                            @csrf
                            @method('DELETE')
                            <p>¿Por qué querés eliminar este organismo?</p>
                            <textarea class="form-control mb-3" name="motivo" required></textarea>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function() {
    $('.btn-delete').on('click', function() {
        let id = $(this).data('id');
        let url = "{{ route('organismo.destroy', ':id') }}".replace(':id', id);
        $('#deleteForm').attr('action', url);

        let modalEl = document.getElementById('deleteModal');
        let modal = new bootstrap.Modal(modalEl);
        modal.show();
    });
});
</script>

<script>
$(document).ready(function() {

    $('.btn-delete').on('click', function() {
        let id = $(this).data('id');
        let url = "{{ route('organismo.destroy', ':id') }}".replace(':id', id);
        $('#deleteForm').attr('action', url);
        $('#deleteModal').modal('show');
    });

    $('#deleteForm').on('submit', function(e) {
        e.preventDefault();
        let form = $(this);

        Swal.fire({
            title: '¿Estás seguro?',
            text: 'El organismo será eliminado permanentemente.',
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
                    success: function(resp) {
                        if (resp.success) {
                            Swal.fire('Eliminado', resp.message, 'success')
                            .then(() => location.reload());
                        } else {
                            Swal.fire('Error', 'No se pudo eliminar', 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Error al procesar la solicitud', 'error');
                    }
                });
            }
        });
    });

});
</script>

@endsection
