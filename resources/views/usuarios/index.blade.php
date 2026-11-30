@extends('layouts.adminapp')

@section('content')
<div class="content"> 
    <div class="container mt-4"> 
        <div class="card"> 
            <div class="card-header custom-header">
                Listado de Usuarios
            </div>
            <div class="card-body custom-table">
                @if ($usuarios->isEmpty())
                    <p>No hay usuarios registrados.</p>
                @else
                    <div class="table-responsive">
                        <table class="text-center table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Username</th>
                                    <th>Correo Electrónico</th>
                                    <th>Nombre</th>
                                    <th>Apellido</th>
                                    <th>Nivel</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($usuarios as $usuario)
                                    <tr>
                                        <td>{{ $usuario->username }}</td>
                                        <td>{{ $usuario->email }}</td>
                                        <td>{{ $usuario->nombre }}</td>
                                        <td>{{ $usuario->apellido }}</td>
                                        <td>{{ $usuario->nivel_nombre }}</td>
                                        <td>
                                            <a href="{{ route('usuarios.edit', ['id' => $usuario->id]) }}" class="btn btn-primary"><i class="fa-regular fa-pen-to-square"><span style="font-size: 12px; font-family: Helvetica, Arial, sans-serif; text-transform: none;"> Editar</span></i></a>
                                            
                                            <button type="button" class="btn btn-danger btn-eliminar" data-toggle="modal" data-target="#deleteModal" data-id="{{ $usuario->id }}"><i class="fa-solid fa-trash"><span style="font-size: 12px; font-family: Helvetica, Arial, sans-serif; text-transform: none;"> Borrar</span></i></button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal para eliminar con motivo -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="deleteForm" method="POST">
        @csrf
        @method('DELETE')
        <div class="modal-header">
          <h5 class="modal-title" id="deleteModalLabel">Eliminar Usuario</h5>
          <button type="button" class="modalclose" data-bs-dismiss="modal" aria-label="Close">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <div class="modal-body">
          <p>¿Por qué motivo estás borrando este usuario?</p>
          <div class="mb-3">
                            
                            <textarea placeholder="Escribe el motivo aqui..." class="form-control" id="motivo" name="motivo" rows="3" required></textarea>
                        </div>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger">Aceptar y Eliminar</button>
                  
      </form>
    </div>
  </div>
</div>

<!-- jQuery, Popper.js, and Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Almacenar el ID del usuario en el modal al hacer clic en el botón eliminar
    document.querySelectorAll('.btn-eliminar').forEach(function(button) {
        button.addEventListener('click', function() {
            const userId = this.getAttribute('data-id');
            const form = document.getElementById('deleteForm');
            form.action = '/usuarios/' + userId; // Cambia la acción del formulario
        });
    });

    // Manejar el envío del formulario de eliminación con confirmación
    document.getElementById('confirmDeleteButton').addEventListener('click', function(e) {
        e.preventDefault(); // Prevenir el envío inmediato del formulario

        // Mostrar el cuadro de confirmación de SweetAlert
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
                document.getElementById('deleteForm').submit();
            }
        });
    });

    // Mostrar un SweetAlert si hay una sesión con 'success'
    @if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Operación exitosa',
        text: '{{ session('success') }}',
    });
    @endif
</script>
@endsection
