@extends('layouts.adminapp')

@section('content')

<!--  Panel de Administrador - Usuarios pendientes de aprobacion -->

<!-- contenido -->

<div class="content">
    <div class="container mt-4">
        <div class="card">
            <div class="card-header custom-header">
                Usuarios pendientes de aprobación
            </div>
            <div class="card-body custom-table">
                @if ($usuariosPendientes->isEmpty())
                    <p>No hay usuarios pendientes de aprobación.</p>
                @else
                    <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-light">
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
                            @foreach ($usuariosPendientes as $usuario)
                                <tr>
                                    <td>{{ $usuario->username }}</td>
                                    <td>{{ $usuario->email }}</td>
                                    <td>{{ $usuario->nombre }}</td>
                                    <td>{{ $usuario->apellido }}</td>
                                    <td>
                                        <form action="{{ route('aprobar.usuario', ['id' => $usuario->id]) }}" method="POST">
                                            @csrf
                                            <div class="form-group">
                                                <select name="nivel_id" class="form-control">
                                                    @foreach ($nivel as $nivelOption)
                                                        <option value="{{ $nivelOption->id }}">{{ $nivelOption->nivel }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="form-group btn-aprobar">
                                                <button type="submit" class="btn btn-success">Aprobar</button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                @endif
                <a href="{{ route('usuarios.index') }}" class="btn btn-primary">Ver Todos los Usuarios</a>
            </div>
        </div>
    </div>
</div>

<!-- Script de SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if(session('success'))
        Swal.fire({
            title: 'Éxito',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonText: 'Aceptar'
        });
    @endif
</script>

@endsection
