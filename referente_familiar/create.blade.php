@extends('layouts.app')

@section('content')
<div class="container">
    <form action="{{ route('referente_familiar.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
        </div>
        <div class="form-group">
            <label for="apellido">Apellido:</label>
            <input type="text" id="apellido" name="apellido" class="form-control" value="{{ old('apellido') }}" required>
        </div>
        <div class="form-group">
            <label for="telefono">Teléfono:</label>
            <input type="text" id="telefono" name="telefono" class="form-control" value="{{ old('telefono') }}" required>
        </div>
        <div class="form-group">
            <label for="dni">DNI:</label>
            <input type="text" id="dni" name="dni" class="form-control" value="{{ old('dni') }}" required>
        </div>
        <div class="form-group">
            <label for="direccion">Dirección:</label>
            <input type="text" id="direccion" name="direccion" class="form-control" value="{{ old('direccion') }}" required>
        </div>
        <div class="form-group">
            <label for="id_provincia">Provincia:</label>
            <select id="id_provincia" name="id_provincia" class="form-control" required>
                @foreach($provincias as $provincia)
                    <option value="{{ $provincia->id }}">{{ $provincia->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="id_localidad">Localidad:</label>
            <select id="id_localidad" name="id_localidad" class="form-control" required>
                <!-- Las localidades se cargarán dinámicamente con JavaScript -->
            </select>
        </div>
        <div class="form-group">
            <label for="representante">Representante:</label>
            <input type="text" id="representante" name="representante" class="form-control" value="{{ old('representante') }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
</div>

<script>
    document.getElementById('id_provincia').addEventListener('change', function () {
        let provinciaId = this.value;
        fetch(`/localidades/${provinciaId}`)
            .then(response => response.json())
            .then(data => {
                let localidadSelect = document.getElementById('id_localidad');
                localidadSelect.innerHTML = '';
                data.forEach(localidad => {
                    let option = document.createElement('option');
                    option.value = localidad.id;
                    option.textContent = localidad.nombre;
                    localidadSelect.appendChild(option);
                });
            });
    });
</script>
@endsection
