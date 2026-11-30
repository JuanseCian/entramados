@extends('layouts.adminapp')

@section('content')
    <div class="card">
        <div class="card-header custom-header">
            Editar Usuario
        </div>
        <div class="card-body">
            <form action="{{ route('usuarios.update', ['id' => $usuario->id]) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="username">Nombre de Usuario</label>
                    <input type="text" id="username" name="username" class="form-control" value="{{ old('username', $usuario->username) }}" required>
                </div>

                <div class="form-group">
                    <label for="correo">Correo Electrónico</label>
                    <input type="email" id="correo" name="email" class="form-control" value="{{ old('email', $usuario->email) }}" required>
                </div>

                <div class="form-group">
                    <label for="nombre_completo">Nombre</label>
                    <input type="text" id="nombre_completo" name="nombre" class="form-control" value="{{ old('nombre', $usuario->nombre) }}" required>
                </div>

                <div class="form-group">
                    <label for="apellido">Apellido</label>
                    <input type="text" id="apellido" name="apellido" class="form-control" value="{{ old('apellido', $usuario->apellido) }}" required>
                </div>

                <div class="form-group">
                    <label for="nivel_id">Nivel</label>
                    <select name="nivel_id" id="nivel_id" class="form-control">
                        @foreach ($nivel as $nivel)
                            <option value="{{ $nivel->id }}" {{ $usuario->nivel_id == $nivel->id ? 'selected' : '' }}>{{ $nivel->nivel }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Actualizar Usuario</button>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- SweetAlert para mensajes de éxito -->
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: '¡Éxito!',
        text: '{{ session('success') }}',
        timer: 3000,
        showConfirmButton: false
    });
</script>
@endif

<!-- SweetAlert para mensajes de error de validación -->
@if ($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Error en la validación',
        html: `
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        `,
        showConfirmButton: true
    });
</script>
@endif
@endsection
