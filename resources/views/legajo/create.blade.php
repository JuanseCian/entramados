@extends('layouts.app')

@section('content')


<div class="container mt-4">
    <div class="custom-header">
        <h2 id="titulolegajo">Crear Legajo Personal del Joven</h2>
    </div>

    <div class="card p-4 transparent-card" id="contenedorlegajo">

    <!-- PRIMERA SECCION: DATOS PERSONALES -->
    <div class="bloque-form">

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
                </div>

                <div class="col-md-3 mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label for="apellido" class="form-label">Apellido</label>
                    <input type="text" class="form-control" id="apellido" name="apellido" required>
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
                        <option value="" disabled selected>Seleccione una Localidad</option>
                        @foreach ($localidades as $localidad)
                            <option value="{{ $localidad->id }}">{{ $localidad->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="id_barrio">Barrio</label>
                    <select name="id_barrio" id="id_barrio" class="form-control">
                        <option value="">Seleccione un barrio</option>
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label for="fecha_nacimiento">Fecha de nacimiento</label>
                    <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label for="dni">DNI</label>
                    <input type="number" class="form-control" id="dni" name="dni">
                </div>

                <div class="col-md-3 mb-3">
                    <label for="telefono">Teléfono</label>
                    <input type="tel" class="form-control" id="telefono" name="telefono">
                </div>

                <div class="col-md-3 mb-3">
                    <label for="direccion">Dirección</label>
                    <input type="text" class="form-control" id="direccion" name="direccion" required>
                </div>

            </div>
        </div>
    </div>

    <!-- SEGUNDA SECCION: INFORMACIÓN DE INGRESO -->
    <div class="bloque-form">

        <div class="section1">
            <h2 class="titulosection1">Información de ingreso</h2>
        </div>   

        <div class="borde">
            <br>
            <div class="container">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="fecha">Fecha de ingreso del joven</label>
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
                        <input type="text" name="fase" id="fase" class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="fecha_aprehension">Fecha de aprehensión (si corresponde)</label>
                        <input type="date" name="fecha_aprehension" id="fecha_aprehension" class="form-control">
                    </div>

                    <div class="col-md-4 mb-3 d-flex align-items-end">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="detenido" name="detenido" value="1">
                            <label class="form-check-label" for="detenido">Estuvo detenido</label>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3 d-flex align-items-end">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="continua_proceso_penal" name="continua_proceso_penal" value="1">
                            <label class="form-check-label" for="continua_proceso_penal">Continúa el proceso penal</label>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="id_problematica">Problemática</label>
                        <select name="id_problematica" id="id_problematica" class="form-control" required>
                            <option value="">Selecciona una problemática</option>
                            @foreach ($problemas as $problema)
                                <option value="{{ $problema->id }}">{{ $problema->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="id_sub">Sub Problemática</label>
                        <select name="id_sub" id="id_sub" class="form-control">
                            <option value="">Selecciona una sub problemática</option>
                            @foreach ($subProblematicas as $sub)
                                <option value="{{ $sub->id }}">{{ $sub->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="motivo">Motivo del ingreso</label>
                        <textarea id="motivo" name="motivo_ingreso" class="form-control"></textarea>
                    </div>
                </div>

                <input type="hidden" id="id_referente_familiar" name="id_referente_familiar">
            </div>
        </div>
    </div>

    <button type="submit" id="botonlegajo" class="btn btn-primary">Crear legajo</button>

    </form>

</div>
</div>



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

        // Campos que SÍ son obligatorios
        const obligatorios = [
            'numero',
            'nombre',
            'apellido',
            'id_genero',
            'id_localidad',
            'fecha_nacimiento',
            'dni',
            'fecha',
            'id_encargado',
            'organismo_id',
            'motivo'
        ];

        let errores = [];

        obligatorios.forEach(id => {
            const campo = document.getElementById(id);
            if (!campo || !campo.value.trim()) {
                errores.push(`⚠ El campo "${campo?.previousElementSibling?.innerText || id}" es obligatorio`);
            }
        });

        if (errores.length > 0) {
            Swal.fire(
                "Formulario incompleto",
                errores.join('<br>'),
                "warning"
            );
            return; // ❌ No envía el formulario
        }

        // ✅ Si pasa validación → recién ahí se envía
        fetch("{{ route('legajo.store') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: new FormData(this)
        })
        .then(async res => {
            if (res.status === 422) {
                const data = await res.json();
                let mensajes = Object.values(data.errors).flat().join('\n');
                throw new Error(mensajes);
            }

            if (!res.ok) {
                throw new Error("Número de Legajo o DNI ya existente");
            }

            Swal.fire("Legajo creado", "Se creó correctamente", "success")
                .then(() => {
                    window.location.href = "{{ route('legajo.index') }}";
                });
        })
        .catch(err => {
            Swal.fire("No se pudo crear el legajo", err.message, "warning");
        });
    });
}



});


const inputDni = document.getElementById('dni');

if (inputDni) {
    inputDni.addEventListener('blur', function () {

        const dni = this.value;

        if (!dni || dni.length < 7) return;

        // El autocompletado de Género no requiere clave: nunca escribir API_KEY en el HTML.
        fetch(`{{ env('DIRECCION_GENERO_API_URL') }}/persona/${dni}`, {
            headers: { Accept: 'application/json' }
        })
        .then(res => res.json())
        .then(data => {

            if (!data.existe) return;

            const persona = data.data;
            
            Swal.fire({
                title: 'Persona encontrada',
                text: 'Esta persona ya está registrada en Dirección-Género. Se autocompletarán los datos.',
                icon: 'info',
                timer: 2500,
                showConfirmButton: false
            });

            document.getElementById('nombre').value = persona.nombre ?? '';
            document.getElementById('apellido').value = persona.apellido ?? '';
            document.getElementById('fecha_nacimiento').value = persona.fecha_nacimiento ?? '';
            document.getElementById('telefono').value = persona.telefono ?? '';
            document.getElementById('direccion').value = persona.direccion ?? '';

            const generoSelect = document.getElementById('id_genero');

            if (generoSelect && persona.sexo) {

                const mapaGenero = {
                    'masculino': 'hombre',
                    'femenino': 'mujer'
                };

                const sexoApi = persona.sexo.toLowerCase().trim();
                const generoBuscado = mapaGenero[sexoApi];

                if (generoBuscado) {
                    for (let option of generoSelect.options) {
                        if (option.text.toLowerCase().trim() === generoBuscado) {
                            generoSelect.value = option.value;
                            break;
                        }
                    }
                }
            }

            const localidadSelect = document.getElementById('id_localidad');
            if (localidadSelect && persona.localidad) {
                for (let option of localidadSelect.options) {
                    if (option.text.toLowerCase() === persona.localidad.toLowerCase()) {
                        localidadSelect.value = option.value;

                        localidadSelect.dispatchEvent(new Event('change'));

                        setTimeout(() => {
                            const barrioSelect = document.getElementById('id_barrio');

                            if (barrioSelect && persona.barrio) {
                                for (let option of barrioSelect.options) {
                                    if (option.text.toLowerCase() === persona.barrio.toLowerCase()) {
                                        barrioSelect.value = option.value;
                                        break;
                                    }
                                }
                            }

                        }, 500);

                        break;
                    }
                }
            }

        })
        .catch(err => {
            console.error('Error API:', err);
        });

    });

    
}
</script>
</div>


@endsection
