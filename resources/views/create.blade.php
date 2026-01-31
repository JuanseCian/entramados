@extends('layouts.app')

@section('content')

<!-- Hoja de estilos: css/app.css -->

<div class="container mt-4">
    <div class="custom-header">
        <h2 id="titulolegajo">Crear Legajo Personal del Joven</h2>
    </div>
    <div class="card p-4 transparent-card" id="contenedorlegajo">

        <!-- PRIMERA SECCION: DATOS PERSONALES -->

        <div class="section1">
            <h2 class="titulosection1">Datos personales</h2>
        </div>   
        <div class="borde">
            <br>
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
                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label for="numero" class="form-label">Número de legajo</label>
                        <input type="number" class="form-control" id="numero" name="numero" required>
                    </div>
<br>
                    <div class="col-md-6 mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="apellido" class="form-label">Apellido</label>
                        <input type="text" class="form-control" id="apellido" name="apellido">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="dni" class="form-label">DNI</label>
                        <input type="number" class="form-control" id="dni" name="dni">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="fecha_ingreso" class="form-label">Fecha de ingreso</label>
                        <input type="date" class="form-control" id="fecha_ingreso" name="fecha_ingreso" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="motivo_ingreso" class="form-label">Motivo de ingreso</label>
                        <textarea class="form-control" rows="5" id="motivo_ingreso" name="motivo_ingreso"></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                    <label for="id_referente_familiar" class="form-label">ID Referente Familiar</label>
                    <input type="number" class="form-control" id="id_referente_familiar" name="id_referente_familiar" value="{{ old('id_referente_familiar') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                    <label for="id_encargado" class="form-label">ID Encargado</label>
                    <input type="number" class="form-control" id="id_encargado" name="id_encargado" value="{{ old('id_encargado') }}">
                    </div>

                <div class="col-md-6 mb-3">
    <label for="id_localidad" class="form-label">Localidad</label>
    <select id="id_localidad" name="id_localidad" class="form-select">
        <option value="">Seleccione una localidad</option>
        <!-- Las opciones se llenan dinámicamente -->
    </select>
</div>
<div class="col-md-6 mb-3">
                        <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
                        <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="direccion" class="form-label">Dirección</label>
                        <input type="text" class="form-control" id="direccion" name="direccion" placeholder="Coloque su dirección" required>
                    </div>

                    <div class="col-md-6 mb-3">
    <label for="id_barrio" class="form-label">ID Barrio</label>
    <input type="number" class="form-control" id="id_barrio" name="id_barrio" value="{{ old('id_barrio') }}">
</div>

<div class="col-md-6 mb-3">
    <label for="id_cud" class="form-label">ID CUD</label>
    <input type="number" class="form-control" id="id_cud" name="id_cud" value="{{ old('id_cud') }}">
</div>


                    <div class="col-md-6 mb-3">
                        <label for="id_problematica" class="form-label">ID Problemáticas</label>
                        <input type="number" class="form-control" id="id_problematica" name="id_problematica" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="id_sub" class="form-label">ID Sub</label>
                        <input type="number" class="form-control" id="id_sub" name="id_sub" required>
                    </div>

                  
                    <div class="col-md-3 mb-3">
                        <button id="botoncud" type="submit" class="btn btn-light">Agregar CUD</button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button type="submit" class="btn btn-primary">Agregar Referente familiar</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- FIN DE PRIMERA SECCION -->

        <!-- COMIENZO DE SEGUNDA SECCION: INFORMACION DE INGRESO -->

        <div class="section1">
            <h2 class="titulosection1">Información de ingreso</h2>
        </div>   
        <div class="borde">
        </div> 

        <!-- FIN DE SEGUNDA SECCION -->

        <button type="submit" id="botonlegajo" class="btn btn-primary">Crear legajo</button>

    </div>
</div>
<br>
<br>

<script>
    document.getElementById('id_provincia').addEventListener('change', function () {
        var provinciaId = this.value;
        var localidadSelect = document.getElementById('id_localidad');

        localidadSelect.innerHTML = '<option value="">Seleccione una localidad</option>';

        if (provinciaId) {
            fetch(`/get-localidades/${provinciaId}`)
                .then(response => response.json())
                .then(data => {
                    data.forEach(function (localidad) {
                        var option = document.createElement('option');
                        option.value = localidad.id;
                        option.text = localidad.nombre;
                        localidadSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error al cargar las localidades:', error));
        }
    });
</script>
@endsection
