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
            <input type="number" class="form-control" id="telefono" name="telefono">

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
        <button id="botonreferente" type="button" class="btn btn-light w-100" data-bs-toggle="modal" data-bs-target="#modalReferente">Agregar Referente familiar</button>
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
  

<!-- Modal para Agregar Referente Familiar -->
 
    <div class="modal fade" id="modalReferente" tabindex="-1" aria-labelledby="modalReferenteLabel" aria-hidden="true">
        <div class="modal-dialog" style="max-width: 650px; margin-right: 20%;"> <!-- Ajuste de margen -->
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalReferenteLabel">Formulario de Referente Familiar</h5>
                    <button type="button" class="modalclose" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                <div class="modal-body">
                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form id="formReferente" action="{{ route('referente_familiar.store') }}" method="POST">
                @csrf
                        <!-- Sección Información de contacto -->
                        <div class="sectioncud">
                            <h6 class="titulosectioncud">Información de contacto</h6>
                        </div>
                        <div class="bordecud">
                            <br>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                <label for="nombre" class="form-label">Nombre</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required>
                            
                                </div>
                                <div class="col-md-6 ">
                                <label for="apellido" class="form-label">Apellido</label>
                                <input type="text" class="form-control" id="apellido" name="apellido" required>
                            
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                <label for="relacion" class="form-label">Relación</label>
                                <select class="form-control" id="relacion" name="relacion">
                                        <option value="" disabled selected>Seleccione una opción</option>
                                        <option value="padre">Padre</option>
                                        <option value="madre">Madre</option>
                                        <option value="abuelo">Abuelo/a</option>
                                        <option value="tio">Tío/a</option>
                                        <option value="hermano">Hermano/a</option>
                                        <option value="tutor">Tutor/a</option>
                                        <option value="otro">Otro</option>
                                    </select>                         
                                </div>

                                <div class="col-md-6 ">
                                    <label for="representante" class="form-label">Es representante legal?</label>
                                    <select name="representante" id="representante" class="form-control">
                                        <option value="1">Sí</option>
                                        <option value="0">No</option>
                                    </select>             
                                </div>
                            </div>

                    <div class="espacioreferente">

                            <div class="row mb-3">
                                <div class="col-md-6">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="number" class="form-control" id="telefono" name="telefono" required>
                                </div>
                                
                                <div class="col-md-6">
                                <label for="dni" class="form-label">DNI</label>
                                <input type="number" class="form-control" id="dni" name="dni" required>
                                
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                <label for="edad" class="form-label">Edad</label>
                                <input type="number" class="form-control" id="edad" name="edad">
                                </div>
                                <div class="col-md-6">
                                <label for="estado_civil" class="form-label">Estado civil</label>
                                    <select class="form-control" id="estado_civil" name="estado_civil">
                                        <option value="">Seleccione una opción</option>
                                        <option value="SOLTERO">Soltero/a</option>
                                        <option value="CASADO">Casado/a</option>
                                    </select>
                                </div>
                            </div>
                            
                                <div class="col-md-6">
                        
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
                                <label for="direccion" class="form-label">Dirección</label>
                                <input type="text" class="form-control" id="direccion" name="direccion" required>
                
                                </div>
                                <div class="col-md-6">
                                        <label for="id_localidad">Localidad</label>
                                        <select name="id_localidad" id="id_localidad" class="form-control">
                                        @foreach ($localidades as $localidad)
                                                <option value="{{ $localidad->id }}" {{ $localidad->id_localidad == $localidad->id ? 'selected' : '' }}>{{ $localidad->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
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
                                <button type="submit"  id="botoncudaceptar" class="btn btn-primary w-100" data-bs-dismiss="modal">Agregar</button>
                            </div>
                            </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<div class="js">


    <script>
    document.addEventListener('DOMContentLoaded', function() {

        // --- LÓGICA DE LOCALIDAD -> BARRIO ---
        const selectLocalidad = document.getElementById('id_localidad');
        const selectBarrio = document.getElementById('id_barrio');

        if (selectLocalidad) {
            selectLocalidad.addEventListener('change', function() {
                const localidadId = this.value;
                
                // Limpiar barrios actuales
                selectBarrio.innerHTML = '<option value="">Cargando...</option>';

                if (!localidadId) {
                    selectBarrio.innerHTML = '<option value="">Seleccione un barrio</option>';
                    return;
                }

                fetch(`/get-barrios/${localidadId}`)
                    .then(response => response.json())
                    .then(data => {
                        selectBarrio.innerHTML = '<option value="">Seleccione un barrio</option>';
                        data.forEach(barrio => {
                            const option = document.createElement('option');
                            option.value = barrio.id;
                            option.textContent = barrio.nombre;
                            selectBarrio.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        selectBarrio.innerHTML = '<option value="">Error al cargar</option>';
                    });
            });
        }

        // --- LÓGICA DE PROBLEMÁTICA -> SUB-PROBLEMÁTICA ---
        const selectProblematica = document.getElementById('id_problematica');
        const selectSub = document.getElementById('id_sub');

        if (selectProblematica) {
            selectProblematica.addEventListener('change', function() {
                const problematicaId = this.value;

                selectSub.innerHTML = '<option value="">Cargando...</option>';

                if (!problematicaId) {
                    selectSub.innerHTML = '<option value="">Selecciona una sub problemática (opcional)</option>';
                    return;
                }

                fetch(`/get-sub-problematicas/${problematicaId}`)
                    .then(response => response.json())
                    .then(data => {
                        selectSub.innerHTML = '<option value="">Selecciona una sub problemática (opcional)</option>';
                        data.forEach(sub => {
                            const option = document.createElement('option');
                            option.value = sub.id;
                            option.textContent = sub.nombre;
                            selectSub.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        selectSub.innerHTML = '<option value="">Error al cargar</option>';
                    });
            });
        }
    });
    </script>

    <script>
        document.getElementById('id_localidad').addEventListener('change', function() {
        var localidadId = this.value;

        fetch(`/get-barrios?localidad_id=${localidadId}`)
            .then(response => response.json())
            .then(data => {
                var barrioSelect = document.getElementById('id_barrio');
                barrioSelect.innerHTML = '';

                data.forEach(function(barrio) {
                    var option = document.createElement('option');
                    option.value = barrio.id;
                    option.textContent = barrio.nombre;
                    barrioSelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error:', error));
    });

    </script>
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

    <script>
        document.getElementById('id_problematica').addEventListener('change', function () {
            var problematicaId = this.value;
            var subProblematicaSelect = document.getElementById('id_sub');

            subProblematicaSelect.innerHTML = '<option value="">Selecciona una sub problemática (opcional)</option>';

            if (problematicaId) {
                fetch(`/get-sub-problematicas/${problematicaId}`)
                    .then(response => response.json())
                    .then(data => {
                        data.forEach(function (subProblematica) {
                            var option = document.createElement('option');
                            option.value = subProblematica.id;
                            option.text = subProblematica.nombre;
                            subProblematicaSelect.appendChild(option);
                        });
                    })
                    .catch(error => console.error('Error al cargar las sub problemáticas:', error));
            }
        });
    </script>
    <script>

    const formCUD=document.getElementById('formCUD')
    formCUD.addEventListener('submit', function(e) {
        e.preventDefault(); 

        let formData = new FormData(this);

        fetch("{{ route('cud.store') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Error en la respuesta de la red');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                let id = data.id;
                document.getElementById('id_cud').value = id;
                Swal.fire({
                title: "CUD creado",
                text: "El cud fué creado con éxito",
                icon: "success",
                confirmButtonColor: "#67A2F9"
                });

                
            } else {
                Swal.fire({
                title: "Error de CUD",
                text: "ocurrió un error al crear CUD",
                icon: "error",
                confirmButtonColor: "#67A2F9"

                });
            }
        })
        .catch(error => {
            Swal.fire({
                title: "Error de CUD",
                text: "ocurrió un error al crear CUD",
                icon: "error",
                confirmButtonColor: "#67A2F9"

                });
        }).finally(()=>{
            formCUD.reset()
        });
    });

        </script>
    <script>
        const formReferente = document.getElementById('formReferente')

        formReferente.addEventListener('submit', function(e) {
        e.preventDefault(); 

        let formData = new FormData(this);

        fetch("{{ route('referente_familiar.store') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Error en la respuesta de la red');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                let id = data.id;
                document.getElementById('id_referente_familiar').value = id;
                Swal.fire({
                title: "Referente agregado",
                text: "El referente familiar se agregó con éxito",
                icon: "success",
                confirmButtonColor: "#67A2F9"
                });

            } else {
                Swal.fire({
                title: "Error Referente Familiar",
                text: "ocurrió un error al agregar referente",
                icon: "error",
                confirmButtonColor: "#67A2F9"

                });
            }
        })
        .catch(error => {
            Swal.fire({
                title: "Error Envío de Referente",
                text: "ocurrió un error al enviar referente",
                icon: "error",
                confirmButtonColor: "#67A2F9"

                });
        }).finally(()=>{
            formReferente.reset()
        });
        });

    </script>

    <!--Validador de formulario JS-->
    <script src="https://unpkg.com/just-validate@latest/dist/just-validate.production.min.js"></script>
    <script >
        
        
        const numero = document.getElementById("numero")
        const nombre = document.getElementById("nombre")
        const apellido = document.getElementById("apellido")
        const dni = document.getElementById("dni")
        const telefono = document.getElementById("telefono")
        const direccion = document.getElementById("direccion")
        const idProblematica = document.getElementById("id_problematica")
        const IdReferenteFamiliar = document.getElementById("id_referente_familiar")
        const fechaNacimiento = document.getElementById("fecha_nacimiento")
        const fechaIngreso = document.getElementById("fecha")
        
        const formLegajo = document.getElementById("form-legajo")
        
        const validator = new window.JustValidate(formLegajo)

            validator.addField(numero,[
                {
                    rule: 'required',
                    errorMessage: "El numero es requerido",
                    errorLabelCssClass: ['invalid'],
                    errorMessage: "El numero es requerido"
                },{
                    rule: 'minLength',
                    value: 5,
                    errorMessage: "El numero no debe menor a 5"
                },
                {
                    rule: 'maxLength',
                    value: 50,
                    errorMessage: "El numero es muy grande"
                },
                
            ]).addField(nombre,[
                {
                    rule: 'required',
                    errorMessage: "El nombre es requerido"
                },{
                    rule: 'maxLength',
                    value: 50,
                    errorMessage: "El nombre no debe tener más de 50 caracteres"
                }
            ]).addField(apellido,[
                {
                    rule: 'required',
                    errorMessage: "El apellido es requerido"
                },{
                    rule: 'maxLength',
                    value: 50,
                    errorMessage: "El apellido no debe tener más de 50 caracteres"
                }
            ])/*.addField(dni,[
                {
                    rule: 'required',
                    errorMessage: "El DNI es requerido"
                },{
                    rule: 'maxLength',
                    value: 50,
                    errorMessage: "El DNI no debe tener más de 50 caracteres"
                }
            ])*/.addField(telefono,[
                {
                    rule: 'required',
                    errorMessage: "El teléfono es requerido"
                },{
                    rule: 'minNumber',
                    value: 0,
                    errorMessage: "El numero no debe menor a 1"
                }
            ]).addField(direccion,[
                {
                    rule: 'required',
                    errorMessage: "La dirección es requerida"
                },{
                    rule: 'maxLength',
                    value: 100,
                    errorMessage: "La dirección es muy larga"
                }
            ]).addField(idProblematica,[
                {
                    rule: 'required',
                    errorMessage: "La problemática es requerida"
                },{
                    rule: 'maxLength',
                    value: 50,
                    errorMessage: "La problemática no debe tener más de 50 caracteres"
                }
            ]).addField(fechaNacimiento,[
                {
                    rule: 'required',
                    errorMessage: "La fecha de nacimiento es requerida"
                }
            ]).addField(fechaIngreso,[
                {
                    rule: 'required',
                    errorMessage: "La fecha de ingreso al sistema es requerida"
                }
            ]).onSuccess(( event ) => {
                        event.currentTarget.submit();
                    });


    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>


    $(document).ready(function() {
        $('input[name="dni"]').on('input', function() {
            let dni = $(this).val();

            if (dni.length > 0 && dni.length <= 50) {
                $.ajax({
                    url: '{{ route("validate.dni") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        dni: dni
                    },
                    success: function(response) {
                        if (!response) {
                            $('#dni-error').text('El DNI ya está registrado.');
                        } else {
                            $('#dni-error').text('');
                        }
                    }
                });
            } else {
                $('#dni-error').text('El DNI no debe tener más de 50 caracteres.');
            }
        });
    });

    $(document).ready(function() {
        $('#numero').on('input', function() {
            let numero = $(this).val();

            if (numero.length > 0) {
                $.ajax({
                    url: '{{ route("validate.numero") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        numero: numero
                    },
                    success: function(response) {
                        if (!response.valid) {
                            $('#numero-error').text('El número de legajo ya está registrado.');
                        } else {
                            $('#numero-error').text('');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error en la validación del número de legajo:', error);
                    }
                });
            } else {
                $('#numero-error').text('');
            }
        });
    });
    </script>
    <script>
        const formLegajo = document.getElementById('form-legajo')

        formLegajo.addEventListener('submit', function(e) {
        e.preventDefault(); 

        let formData = new FormData(this);

        fetch("{{ route('legajo.store') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Error en la respuesta de la red');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                let id = data.id;
                document.getElementById('id_referente_familiar').value = id;
                Swal.fire({
                title: "Legajo agregado",
                text: "El legajo se creó con éxito",
                icon: "success",
                confirmButtonColor: "#67A2F9"
                });

                
            } else {
                Swal.fire({
                title: "Error legajo Familiar",
                text: "ocurrió un error al crear legajo",
                icon: "error",
                confirmButtonColor: "#67A2F9"

                });
            }
        })
        .catch(error => {
            Swal.fire({
                title: "Error Envío de Referente",
                text: "ocurrió un error al enviar referente",
                icon: "error",
                confirmButtonColor: "#67A2F9"

                });
        }).finally(()=>{
            formLegajo.reset()
        });
        });
    </script>
</div>
@endsection
