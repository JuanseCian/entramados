@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <div class="custom-header">
        <h2 id="titulolegajo">Crear Legajo Personal del Menor</h2>
    </div>
    <div class="card p-4 transparent-card" id="contenedorlegajo">

    <br>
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
    <form action="{{ route('legajo.store') }}" method="POST" id="form-legajo" novalidate> 
        @csrf
        <div class="row g-3">
        <div class="col-md-3 mb-3">
                    <label for="numero" class="form-label">Número de legajo</label>
                    <input type="text" class="form-control" id="numero" name="numero" required>
                    <div id="numero-error" class="text-danger"></div>
        </div>

    <br>
    <br>
                <div class="col-md-3 mb-3" >
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label for="apellido" class="form-label">Apellido</label>
                    <input type="text" class="form-control" id="apellido"  name="apellido" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label for="id_genero" class="form-label">Género</label>
                    <select name="id_genero" id="id_genero" class="form-control" required>
                        <option value="">Seleccione un género</option>
                        @foreach ($generos as $genero)
                            <option value="{{ $genero->id }}">{{ $genero->descripcion }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="id_localidad">Localidad</label>
                    <select name="id_localidad" id="id_localidad" class="form-control">
                        @foreach ($localidades as $localidad)
                            <option value="{{ $localidad->id }}">{{ $localidad->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="id_barrio">Barrio:</label>
                    <select name="id_barrio" id="id_barrio" class="form-control">
                        <option value="">Seleccione un barrio</option>
                        <!-- Los barrios se llenarán dinámicamente -->
                    </select>
                </div>


                <div class="col-md-3 mb-3">
                <label for="fecha_nacimiento">Fecha de nacimiento</label>
                <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>

                </div>

                <div class="col-md-3 mb-3">
                    <label for="dni" class="form-label">DNI</label>
                    <input type="number" class="form-control" id="dni" name="dni">
                    <div id="dni-error" class="text-danger"></div>
                </div>

                <div class="col-md-3 mb-3">
                  
            <label for="telefono">Teléfono</label>
            <input type="tel" class="form-control" id="telefono" name="telefono">

                </div>

                <div class="col-md-3 mb-3">
                    <label for="direccion">Dirección</label>
                    <input type="text" class="form-control" id="direccion" name="direccion" required>

                </div>
          <br>
          <br>
          
           
            </div>
 <!-- FIN DE PRIMERA SECCION -->

<!-- COMIENZO DE SEGUNDA SECCION: INFORMACION DE INGRESO -->
<br>
<div class="section1">
          <h2 class="titulosection1">Información de ingreso</h2>
       </div>   
        <div class="borde">
            <br>
            <div class="container">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                    <label for="fecha" class="form-label">Fecha de ingreso del menor</label>
                                    <input type="date" class="form-control" id="fecha" name="fecha_ingreso" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                    <label for="id_encargado">Encargado del caso</label>
                                    <select name="id_encargado" id="id_encargado" class="form-control" required>
                                        <option value="">Selecciona un encargado</option>
                                        @foreach ($encargados as $encargado)
                                            <option value="{{ $encargado->id }}">{{ $encargado->nombre }} {{ $encargado->apellido }}</option>
                                        @endforeach
                                    </select>
                        
                                    </div>
                                </div>
                            <br>

                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="organismo_id">Organismo</label>
                                    <select name="organismo_id" id="organismo_id" class="form-control">
                                        <option value="">Seleccione un organismo</option>
                                        @foreach ($organismos as $organismo)
                                            <option value="{{ $organismo->id }}">{{ $organismo->descripcion }}</option>
                                        @endforeach
                                    </select>

                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="fase">Fase</label>
                                    <input type="text" name="fase" id="fase" class="form-control" placeholder="Ingrese la fase">
                                </div>
                                <div class="col-md-6 mb-6">
                                    <label for="id_problematica">Problemática</label>
                                    <select name="id_problematica" id="id_problematica" class="form-control" required>
                                        <option value="">Selecciona una problemática</option>
                                        @foreach ($problemas as $problema)
                                            <option value="{{ $problema->id }}">{{ $problema->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="sub">Sub Problematica</label>
                                    <select name="id_sub" id="id_sub" class="form-control">
                                            <option value="">Selecciona una sub problemática (opcional)</option>
                                            @foreach ($subProblematicas as $subProblematica)
                                            <option value="{{ $subProblematica->id }}">{{ $subProblematica->nombre }}</option>
                                            @endforeach
                                    </select>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <br>
                                    <label for="motivo" class="form-label">Motivo del ingreso</label>
                                    <textarea  id="motivo"  name= "motivo_ingreso"class="form-control"></textarea>
                                </div>



<!-- Campo oculto para el ID del Referente Familiar -->
<input type="hidden" id="id_referente_familiar" name="id_referente_familiar" value="{{ old('id_referente_familiar') }}">

</div>

</div>

</div>
<button type="submit" id="botonlegajo" class="btn btn-primary">Crear legajo</button>

<!-- FIN DE SEGUNDA SECCION -->

        </form>

</div>
</div>
<br>
<br>

<!-- Modal para Agregar CUD -->

<div class="js">
    <script>
document.addEventListener('DOMContentLoaded', function () {

    /* ===============================
       LOCALIDAD → BARRIOS
    =============================== */
    const selectLocalidad = document.getElementById('id_localidad');
    const selectBarrio = document.getElementById('id_barrio');

    if (selectLocalidad && selectBarrio) {
        selectLocalidad.addEventListener('change', function () {
            const localidadId = this.value;
            selectBarrio.innerHTML = '<option value="">Cargando...</option>';

            if (!localidadId) {
                selectBarrio.innerHTML = '<option value="">Seleccione un barrio</option>';
                return;
            }

            fetch(`/get-barrios/${localidadId}`)
                .then(res => res.ok ? res.json() : [])
                .then(data => {
                    selectBarrio.innerHTML = '<option value="">Seleccione un barrio</option>';
                    data.forEach(b => {
                        selectBarrio.innerHTML += `<option value="${b.id}">${b.nombre}</option>`;
                    });
                })
                .catch(() => {
                    selectBarrio.innerHTML = '<option value="">Error al cargar</option>';
                });
        });
    }

    /* ===============================
       PROBLEMÁTICA → SUB
    =============================== */
    const selectProblematica = document.getElementById('id_problematica');
    const selectSub = document.getElementById('id_sub');

    if (selectProblematica && selectSub) {
        selectProblematica.addEventListener('change', function () {
            const id = this.value;
            selectSub.innerHTML = '<option value="">Cargando...</option>';

            if (!id) {
                selectSub.innerHTML = '<option value="">Selecciona una sub problemática</option>';
                return;
            }

            fetch(`/get-sub-problematicas/${id}`)
                .then(res => res.ok ? res.json() : [])
                .then(data => {
                    selectSub.innerHTML = '<option value="">Selecciona una sub problemática</option>';
                    data.forEach(s => {
                        selectSub.innerHTML += `<option value="${s.id}">${s.nombre}</option>`;
                    });
                })
                .catch(() => {
                    selectSub.innerHTML = '<option value="">Error al cargar</option>';
                });
        });
    }

    /* ===============================
       FORM CUD
    =============================== */
    const formCUD = document.getElementById('formCUD');

    if (formCUD) {
        formCUD.addEventListener('submit', function (e) {
            e.preventDefault();

            fetch("{{ route('cud.store') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: new FormData(this)
            })
            .then(res => {
                if (!res.ok) throw new Error();
                Swal.fire("CUD creado", "Se creó correctamente", "success");
                formCUD.reset();
            })
            .catch(() => {
                Swal.fire("Error", "Error al enviar CUD", "error");
            });
        });
    }

    /* ===============================
       FORM LEGAJO
    =============================== */
    const formLegajo = document.getElementById('form-legajo');

if (formLegajo) {
    formLegajo.addEventListener('submit', function (e) {
        e.preventDefault();

        fetch("{{ route('legajo.store') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: new FormData(this)
        })
        .then(res => {
            if (res.redirected) {
                Swal.fire("Legajo creado", "Se creó correctamente", "success")
                .then(() => {
                        window.location.href = "{{ route('legajo.index') }}";
                    });
            }

            if (!res.ok) throw new Error();
        })
        .catch(() => {
            Swal.fire("Error", "Error al enviar legajo", "error");
        });
    });
}


});
</script>
</div>


@endsection
