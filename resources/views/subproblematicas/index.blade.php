@extends('layouts.adminapp')

@section('content')
<div class="content"> 
    <div class="container mt-4"> 
        <div class="card"> 
            <div class="card-header custom-header">
                Sub Problemáticas
            </div>
            <div class="card-body custom-table">
                <a href="{{ route('subproblematicas.create') }}" class="btn btn-primary">Crear Sub Problemática</a>
                @if (session('success'))
                    <div class="alert alert-success mt-2">
                        {{ session('success') }}
                    </div>
                @endif
                <br>
                <br>
                <div class="table-responsive">
                    <table class="text-center table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Problemática Asociada</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sub_problematicas as $sub_problematica)
                                <tr>
                                    <td>{{ $sub_problematica->id }}</td>
                                    <td>{{ $sub_problematica->nombre }}</td>
                                    <td>{{ $sub_problematica->problematica_nombre }}</td>
                                    <td>
                                        <a href="{{ route('subproblematicas.edit', $sub_problematica->id) }}" class="btn btn-primary">
                                            <i class="fa-regular fa-pen-to-square">
                                                <span style="font-size: 12px; font-family: Helvetica, Arial, sans-serif; text-transform: none;"> Editar</span>
                                            </i>
                                        </a>
                                        <button type="button" class="btn btn-danger btn-delete" data-id="{{ $sub_problematica->id }}" data-toggle="modal" data-target="#deleteModal">
                                            <i class="fa-solid fa-trash">
                                                <span style="font-size: 12px; font-family: Helvetica, Arial, sans-serif; text-transform: none;"> Borrar</span>
                                            </i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para eliminar subproblemática -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteModalLabel">Eliminar Subproblemática</h5>
                        <button type="button" class="modalclose" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>¿Por qué motivo vas a borrar esta subproblemática?</p>
                        <div class="mb-3">
                            
                            <textarea placeholder="Ingrese su motivo aqui..." class="form-control" id="motivo" name="motivo" rows="3" required></textarea>
                        </div>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger">Aceptar y Eliminar</button>
                  
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    // Al hacer clic en el botón de eliminar
    $('.btn-delete').on('click', function() {
        var id = $(this).data('id');
        var action = "{{ route('subproblematicas.destroy', '') }}/" + id; // Construir la URL de acción
        $('#deleteForm').attr('action', action); // Establecer la acción del formulario
    });

    // Manejo del envío del formulario de eliminación
    $('#deleteForm').on('submit', function(e) {
        e.preventDefault();
        var form = $(this);
        
        // Mostrar confirmación de eliminación
        Swal.fire({
            title: '¿Estás seguro?',
            text: '¡No podrás revertir esto!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Si el usuario confirma, enviar el formulario
                form.off('submit').submit(); 
            }
        });
    });
});
</script>

@endsection
