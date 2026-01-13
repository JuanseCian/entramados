@extends('layouts.adminapp')

@section('content')
<div class="content"> 

<div class="container mt-4"> 

    <div class="card"> 
        <div class="card-header custom-header">
            Listado de Encargados
        </div>
        <div class="card-body custom-table">
            <a href="{{ route('encargado.create') }}" class="btn btn-primary mb-3">Crear Encargado</a>
            <div class="table-responsive text-center">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>DNI</th>
                            <th>Teléfono</th>
                            <th>Dirección</th>
                            <th>Localidad</th>
                            <th>Acciones</th>
                            <th>borrado por</th>
                            <th>fecha de eliminacion</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($encargados as $encargado)
                            <tr>
                                <td>{{ $encargado->nombre }}</td>
                                <td>{{ $encargado->apellido }}</td>
                                <td>{{ $encargado->dni }}</td>
                                <td>{{ $encargado->telefono }}</td>
                                <td>{{ $encargado->direccion }}</td>
                                <td>{{ $encargado->localidad_nombre }}</td>
                                <td>{{ $encargado->deleted_by }}</td>
                                <td>{{ $encargado->deleted_at }}</td>
                                <td>
                                    <a href="{{ route('encargado.edit', ['encargado' => $encargado->id]) }}" class="btn btn-primary">
                                        <i class="fa-regular fa-pen-to-square">
                                            <span style="font-size: 12px; font-family: Helvetica, Arial, sans-serif; text-transform: none;"> Editar</span>
                                        </i>
                                    </a>
                                    <form class="delete-form" action="{{ route('encargado.destroy', ['encargado' => $encargado->id]) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="fa-solid fa-trash">
                                                <span style="font-size: 12px; font-family: Helvetica, Arial, sans-serif; text-transform: none;"> Borrar</span>
                                            </i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    $(document).ready(function() {
    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Éxito',
            text: '{{ session('success') }}',
            confirmButtonText: 'Aceptar'
        });
    @endif
});
    $('.delete-form').on('submit', function(e) {
        e.preventDefault();
        var form = $(this);

        Swal.fire({
            title: '¿Estás seguro?',
            text: '¿Quieres eliminar este encargado?',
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
                                title: 'Éxito',
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: response.message,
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



