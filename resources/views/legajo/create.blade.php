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
          <div class="col-md-6 mb-3">
                <button id="botoncud" type="button" class="btn btn-light" data-bs-toggle="modal" data-bs-target="#modalCUD">Agregar CUD</button>

                </div>
                <div class="col-md-6 mb-3">
        <button id="botonreferente" type="button" class="btn btn-light w-100" data-bs-toggle="modal" data-bs-target="#modalReferenteFamiliar">Agregar Referente familiar</button>
    </div>

            </div>
           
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

<!-- Campo oculto para el ID del CUD -->
<input type="hidden" id="id_cud" name="id_cud" value="{{ old('id_cud') }}">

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
<div class="modal fade" id="modalCUD" tabindex="-1" aria-labelledby="modalCUDLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Agregar CUD</h5> 
                <button type="button" class="modalclose" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>            </div>
            <div class="modal-body">
            <form id="formCUD" action="{{ route('cud.store') }}" method="POST">
            @csrf

                    <div class="sectioncud">
                        <h2 class="titulosectioncud">Información de CUD</h2>
                    </div>
                    <div class="bordecud">
                        <br>
                        <div class="col-md-12 mb-3">
                            <label for="numero_cud" class="form-label">Número de CUD</label>
                            <input type="text" class="form-control" id="numero_cud" name="numero_cud" required>
                        </div>

                        <div class="container">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="vigencia">Fecha de vigencia</label>
                                    <input type="date" class="form-control" name="vigencia" id="vigencia" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="vencimiento">Fecha de vencimiento</label>
                                    <input type="date" class="form-control" id="vencimiento" name="vencimiento" required>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="provincia_cud" class="form-label">Provincia</label>
                            <select id="provincia_cud" class="form-control" name="provincia" required>
                                <option value="">Seleccione su provincia</option>
                                <option value="Buenos Aires">Buenos Aires</option>
                                <option value="Catamarca">Catamarca</option>
                                <option value="Chaco">Chaco</option>
                                <option value="Chubut">Chubut</option>
                                <option value="Córdoba">Córdoba</option>
                                <option value="Corrientes">Corrientes</option>
                                <option value="Entre Ríos">Entre Ríos</option>
                                <option value="Formosa">Formosa</option>
                                <option value="Jujuy">Jujuy</option>
                                <option value="La Pampa">La Pampa</option>
                                <option value="La Rioja">La Rioja</option>
                                <option value="Mendoza">Mendoza</option>
                                <option value="Misiones">Misiones</option>
                                <option value="Neuquén">Neuquén</option>
                                <option value="Río Negro">Río Negro</option>
                                <option value="Salta">Salta</option>
                                <option value="San Juan">San Juan</option>
                                <option value="San Luis">San Luis</option>
                                <option value="Santa Cruz">Santa Cruz</option>
                                <option value="Santa Fe">Santa Fe</option>
                                <option value="Santiago del Estero">Santiago del Estero</option>
                                <option value="Tierra del Fuego">Tierra del Fuego</option>
                                <option value="Tucumán">Tucumán</option>
                            </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="observaciones" class="form-label">Observaciones</label>
                            <textarea class="form-control" id="observaciones" name="observaciones" rows="3"></textarea>
                        </div>
                    </div>
            
                    <div class="modal-footer">
                        <div class="container">
                            <br>
                            <div class="row">
                                <!-- <div class="col-md-6 mb-3">
                                    <button type="button" class="btn btn-secondary w-100" data-bs-dismiss="modal">Cancelar</button>
                                </div> -->
                                <div class="col-md-12 mb-3">
                                    <button type="submit" class="btn btn-primary w-100" data-bs-dismiss="modal">Agregar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
  <!-- Modal Referente Familiar -->
<div class="modal fade" id="modalReferenteFamiliar" tabindex="-1" aria-labelledby="modalReferenteLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalReferenteLabel">Agregar Referente Familiar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <form id="formReferente" action="{{ route('referente_familiar.store') }}" method="POST">
                @csrf

                <!-- INPUT OCULTO -->
                <input type="hidden"
                       id="id_referente_familiar"
                       name="id_referente_familiar"
                       value="{{ old('id_referente_familiar') }}">

                <!-- CUERPO SCROLLEABLE -->
                <div class="modal-body" style="max-height: 75vh; overflow-y: auto;">

                    <!-- Sección Información de contacto -->
                    <div class="sectioncud">
                        <h6 class="titulosectioncud">Información de contacto</h6>
                    </div>

                    <div class="bordecud">
                        <br>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Nombre</label>
                                <input type="text" class="form-control" name="nombre_ref" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Apellido</label>
                                <input type="text" class="form-control" name="apellido_ref" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Relación</label>
                                <select class="form-control" name="relacion_ref">
                                    <option value="">Seleccione una opción</option>
                                    <option value="padre">Padre</option>
                                    <option value="madre">Madre</option>
                                    <option value="abuelo">Abuelo/a</option>
                                    <option value="tio">Tío/a</option>
                                    <option value="hermano">Hermano/a</option>
                                    <option value="tutor">Tutor/a</option>
                                    <option value="otro">Otro</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">¿Es representante legal?</label>
                                <select name="representante_ref" class="form-control">
                                    <option value="1">Sí</option>
                                    <option value="0">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Teléfono</label>
                                <input type="tel" class="form-control" name="telefono_ref" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">DNI</label>
                                <input type="number" class="form-control" name="dni_ref" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Edad</label>
                                <input type="number" class="form-control" name="edad_ref">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Estado civil</label>
                                <select class="form-control" name="estado_civil_ref">
                                    <option value="">Seleccione una opción</option>
                                    <option value="SOLTERO">Soltero/a</option>
                                    <option value="CASADO">Casado/a</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Sección Información domiciliaria -->
                    <div class="sectioncud mt-4">
                        <h6 class="titulosectioncud">Información domiciliaria</h6>
                    </div>

                    <div class="bordecud">
                        <br>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Dirección</label>
                                <input type="text" class="form-control" name="direccion_ref" required>
                            </div>

                            <div class="col-md-6">
                                <label>Localidad</label>
                                <select name="id_localidad_ref" class="form-control" required>
                                    @foreach ($localidades as $localidad)
                                        <option value="{{ $localidad->id }}">{{ $localidad->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Guardar referente
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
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
       FORM REFERENTE (MODAL)
    =============================== */
    const formReferente = document.getElementById('formReferente');
    const modalReferente = document.getElementById('modalReferenteFamiliar');

    if (formReferente && modalReferente) {
        formReferente.addEventListener('submit', function (e) {
            e.preventDefault();

            fetch("{{ route('referente_familiar.store') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: new FormData(this)
            })
            .then(res => {
                if (!res.ok) throw new Error();
                document.getElementById('id_referente_familiar').value = '1'; // marcador
                Swal.fire("Referente agregado", "Se agregó correctamente", "success");
                bootstrap.Modal.getInstance(modalReferente).hide();
                formReferente.reset();
            })
            .catch(() => {
                Swal.fire("Error", "Error al enviar referente", "error");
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
                if (!res.ok) throw new Error();
                Swal.fire("Legajo creado", "Se creó correctamente", "success");
                formLegajo.reset();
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
