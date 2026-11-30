@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="custom-header">
        <h2 id="titulolegajo">Crear Referente Familiar</h2>
    </div>
    <div class="card p-4 transparent-card" id="contenedorlegajo">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('referente_familiar.store') }}" method="POST">
            @csrf

            <input type="hidden" name="legajo_id" value="{{ $legajo_id }}">
            
            <div class="row">
                <!-- Campo para seleccionar la provincia -->
                <div class="col-md-3 mb-3">
                    <label for="id_provincia" class="form-label">Provincia</label>
                    <select name="id_provincia" id="id_provincia" class="form-control">
                        <option value="">Seleccione una provincia</option>
                        @foreach ($provincias as $provincia)
                            <option value="{{ $provincia->id }}">{{ $provincia->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Campo para el nombre -->
                <div class="col-md-3 mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                </div>

                <!-- Campo para el apellido -->
                <div class="col-md-3 mb-3">
                    <label for="apellido" class="form-label">Apellido</label>
                    <input type="text" class="form-control" id="apellido" name="apellido" required>
                </div>

                <!-- Campo para el teléfono -->
                <div class="col-md-3 mb-3">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" required>
                </div>

                <!-- Campo para el DNI -->
                <div class="col-md-3 mb-3">
                    <label for="dni" class="form-label">DNI</label>
                    <input type="text" class="form-control" id="dni" name="dni" required>
                </div>

                <!-- Campo para la edad -->
                <div class="col-md-3 mb-3">
                    <label for="edad" class="form-label">Edad</label>
                    <input type="number" class="form-control" id="edad" name="edad">
                </div>

                <!-- Campo para el estado civil -->
                <div class="col-md-3 mb-3">
                    <label for="estado_civil" class="form-label">Estado Civil</label>
                    <input type="text" class="form-control" id="estado_civil" name="estado_civil">
                </div>

                <!-- Campo para dirección -->
                <div class="col-md-3 mb-3">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input type="text" class="form-control" id="direccion" name="direccion" required>
                </div>

                <!-- Campo para la relación -->
                <div class="col-md-3 mb-3">
                    <label for="relacion" class="form-label">Relación</label>
                    <input type="text" class="form-control" id="relacion" name="relacion">
                </div>

                <!-- Campo para la localidad -->
                <div class="form-group">
                <label for="id_localidad">Localidad</label>
                <select name="id_localidad" id="id_localidad" class="form-control">
                    @foreach ($localidades as $localidad)
                        <option value="{{ $localidad->id }}" {{ $localidad->id_localidad == $localidad->id ? 'selected' : '' }}>{{ $localidad->nombre }}</option>
                    @endforeach
                </select>
            </div>

                <!-- Campo para el representante -->
                <div class="col-md-3 mb-3">
                    <label for="representante" class="form-label">Representante</label>
                    <select name="representante" id="representante" class="form-control">
                        <option value="1">Sí</option>
                        <option value="0">No</option>
                    </select>
                </div>

                <!-- Botón para enviar el formulario -->
                <div class="col-md-3 mb-3">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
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
