<!-- resources/views/referente_familiar/edit.blade.php -->
@extends('layouts.app') <!-- O tu layout de aplicación -->

@section('content')
<div class="container mt-4">
    <div class="custom-header">
        <h2 id="titulolegajo">Editar Referente Familiar</h2>
    </div>
    <div class="card p-4 transparent-card" id="contenedorlegajo">

        <!-- Mostrar mensajes de éxito o error -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('referente_familiar.update', $referenteFamiliar->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <!-- Campo Nombre -->
                <div class="col-md-3 mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre', $referenteFamiliar->nombre) }}" required>
                </div>

                <!-- Campo Apellido -->
                <div class="col-md-3 mb-3">
                    <label for="apellido" class="form-label">Apellido</label>
                    <input type="text" name="apellido" id="apellido" class="form-control" value="{{ old('apellido', $referenteFamiliar->apellido) }}" required>
                </div>

                <!-- Campo Teléfono -->
                <div class="col-md-3 mb-3">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="number" name="telefono" id="telefono" class="form-control" value="{{ old('telefono', $referenteFamiliar->telefono) }}" required>
                </div>

                <!-- Campo DNI -->
                <div class="col-md-3 mb-3">
                    <label for="dni" class="form-label">DNI</label>
                    <input type="number" name="dni" id="dni" class="form-control" value="{{ old('dni', $referenteFamiliar->dni) }}" required>
                </div>

                <!-- Campo Edad -->
                <div class="col-md-3 mb-3">
                    <label for="edad" class="form-label">Edad</label>
                    <input type="number" name="edad" id="edad" class="form-control" value="{{ old('edad', $referenteFamiliar->edad) }}">
                </div>

                <!-- Campo Estado Civil -->
                <div class="col-md-3 mb-3">
                    <label for="estado_civil" class="form-label">Estado Civil</label>
                    <input type="text" name="estado_civil" id="estado_civil" class="form-control" value="{{ old('estado_civil', $referenteFamiliar->estado_civil) }}">
                </div>

                <!-- Campo Representante -->
                <div class="col-md-3 mb-3">
                    <label for="representante" class="form-label">Representante</label>
                    <select name="representante" id="representante" class="form-control" required>
                        <option value="1" {{ old('representante', $referenteFamiliar->representante) == 1 ? 'selected' : '' }}>Sí</option>
                        <option value="0" {{ old('representante', $referenteFamiliar->representante) == 0 ? 'selected' : '' }}>No</option>
                    </select>
                </div>

                <!-- Campo Dirección -->
                <div class="col-md-3 mb-3">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input type="text" name="direccion" id="direccion" class="form-control" value="{{ old('direccion', $referenteFamiliar->direccion) }}" required>
                </div>

                <!-- Campo Relación -->
                <div class="col-md-3 mb-3">
                    <label for="relacion" class="form-label">Relación</label>
                    <input type="text" name="relacion" id="relacion" class="form-control" value="{{ old('relacion', $referenteFamiliar->relacion) }}">
                </div>

                <!-- Campo ID Localidad -->
                <div class="col-md-3 mb-3">
                    <label for="id_localidad" class="form-label">ID Localidad</label>
                    <input type="number" name="id_localidad" id="id_localidad" class="form-control" value="{{ old('id_localidad', $referenteFamiliar->id_localidad) }}" required>
                </div>

                <!-- Botones de Acción -->
                <div class="col-md-3 mb-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="{{ route('referente_familiar.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
