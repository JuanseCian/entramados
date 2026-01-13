<!-- resources/views/referente_familiar/edit.blade.php -->
@extends('layouts.app') <!-- O tu layout de aplicación -->

@section('content')
<div class="container">
    <h1>Editar Referente Familiar</h1>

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

        <!-- Campo Nombre -->
        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre', $referenteFamiliar->nombre) }}" required>
        </div>

        <!-- Campo Apellido -->
        <div class="form-group">
            <label for="apellido">Apellido</label>
            <input type="text" name="apellido" id="apellido" class="form-control" value="{{ old('apellido', $referenteFamiliar->apellido) }}" required>
        </div>

        <!-- Campo Teléfono -->
        <div class="form-group">
            <label for="telefono">Teléfono</label>
            <input type="number" name="telefono" id="telefono" class="form-control" value="{{ old('telefono', $referenteFamiliar->telefono) }}" required>
        </div>

        <!-- Campo DNI -->
        <div class="form-group">
            <label for="dni">DNI</label>
            <input type="number" name="dni" id="dni" class="form-control" value="{{ old('dni', $referenteFamiliar->dni) }}" required>
        </div>

        <!-- Campo Edad -->
        <div class="form-group">
            <label for="edad">Edad</label>
            <input type="number" name="edad" id="edad" class="form-control" value="{{ old('edad', $referenteFamiliar->edad) }}">
        </div>

        <!-- Campo Estado Civil -->
        <div class="form-group">
            <label for="estado_civil">Estado Civil</label>
            <input type="text" name="estado_civil" id="estado_civil" class="form-control" value="{{ old('estado_civil', $referenteFamiliar->estado_civil) }}">
        </div>

        <!-- Campo Representante -->
        <div class="form-group">
            <label for="representante">Representante</label>
            <select name="representante" id="representante" class="form-control" required>
                <option value="1" {{ old('representante', $referenteFamiliar->representante) == 1 ? 'selected' : '' }}>Sí</option>
                <option value="0" {{ old('representante', $referenteFamiliar->representante) == 0 ? 'selected' : '' }}>No</option>
            </select>
        </div>

        <!-- Campo Dirección -->
        <div class="form-group">
            <label for="direccion">Dirección</label>
            <input type="text" name="direccion" id="direccion" class="form-control" value="{{ old('direccion', $referenteFamiliar->direccion) }}" required>
        </div>

        <!-- Campo Relación -->
        <div class="form-group">
            <label for="relacion">Relación</label>
            <input type="text" name="relacion" id="relacion" class="form-control" value="{{ old('relacion', $referenteFamiliar->relacion) }}">
        </div>

        <!-- Campo ID Localidad -->
        <div class="form-group">
            <label for="id_localidad">ID Localidad</label>
            <input type="number" name="id_localidad" id="id_localidad" class="form-control" value="{{ old('id_localidad', $referenteFamiliar->id_localidad) }}" required>
        </div>

        <!-- Botones de Acción -->
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('referente_familiar.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
