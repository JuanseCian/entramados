@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="custom-header">
        <h2 id="titulolegajo">Editar legajo</h2>
    </div>

    <div class="card p-4 transparent-card" id="contenedorlegajo">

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

        <form action="{{ route('legajo.update', $legajo->id) }}" method="POST">
            @csrf
            @method('PUT')

            <br>

            <div class="section1">
                <h2 class="titulosection1" style="margin:0;height:25px;">Datos personales</h2>
            </div>

            <div class="borde">
                <div class="row g-3">

                    <div class="col-md-3 mb-3">
                        <label for="numero">Número</label>
                        <input type="text" name="numero" id="numero" class="form-control"
                               value="{{ old('numero', $legajo->numero) }}" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="nombre">Nombre</label>
                        <input type="text" name="nombre" id="nombre" class="form-control"
                               value="{{ old('nombre', $legajo->nombre) }}" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="apellido">Apellido</label>
                        <input type="text" name="apellido" id="apellido" class="form-control"
                               value="{{ old('apellido', $legajo->apellido) }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="id_genero">Género</label>
                        <select name="id_genero" id="id_genero" class="form-control">
                            @foreach($generos as $genero)
                                <option value="{{ $genero->id }}"
                                    {{ $genero->id == $legajo->id_genero ? 'selected' : '' }}>
                                    {{ $genero->descripcion }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="id_localidad">Localidad</label>
                        <select name="id_localidad" id="id_localidad" class="form-control">
                            @foreach($localidades as $localidad)
                                <option value="{{ $localidad->id }}"
                                    {{ $localidad->id == $legajo->id_localidad ? 'selected' : '' }}>
                                    {{ $localidad->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="id_barrio">Barrio</label>
                        <select name="id_barrio" id="id_barrio" class="form-control">
                            @foreach($barrios as $barrio)
                                <option value="{{ $barrio->id }}"
                                    {{ $barrio->id == $legajo->id_barrio ? 'selected' : '' }}>
                                    {{ $barrio->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="fecha_nacimiento">Fecha de nacimiento</label>
                        <input type="date" class="form-control" id="fecha_nacimiento"
                               name="fecha_nacimiento"
                               value="{{ old('fecha_nacimiento', $legajo->fecha_nacimiento) }}" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="dni">DNI</label>
                        <input type="number" name="dni" id="dni" class="form-control"
                               value="{{ old('dni', $legajo->dni) }}" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="telefono">Teléfono</label>
                        <input type="number" class="form-control" id="telefono" name="telefono"
                               value="{{ old('telefono', $legajo->telefono) }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="direccion">Dirección</label>
                        <input type="text" name="direccion" id="direccion" class="form-control"
                               value="{{ old('direccion', $legajo->direccion) }}" required>
                    </div>

                    <!-- BLOQUE ACCIONES -->
                    <div class="row mt-4">
                        <div class="col-md-8">
                            <div class="d-grid gap-3">

                                <input type="hidden" name="id_cud" value="{{ $legajo->id_cud }}">
                                @if ($legajo->cud)
                                    <button type="button" class="btn btn-light w-100"
                                            onclick="window.open('{{ route('cud.edit', $legajo->cud->id) }}','_blank')">
                                        Editar CUD
                                    </button>
                                @else
                                    <button class="btn btn-light w-100" disabled>CUD no asignado</button>
                                @endif



                                @if($legajo->referenteFamiliar)
                                    <div class="alert alert-info">
                                        Referente:
                                        <strong>
                                            {{ $legajo->referenteFamiliar->apellido }},
                                            {{ $legajo->referenteFamiliar->nombre }}
                                        </strong>

                                        <a href="{{ route('ref.edit', $legajo->referenteFamiliar->id) }}"
                                        class="btn btn-sm btn-outline-primary ms-2">
                                            Editar
                                        </a>
                                    </div>
                                @else
                                    <div class="alert alert-warning">
                                        Este legajo no tiene referente familiar cargado.
                                    </div>
                                @endif
                                
                                <input type="hidden" name="id_referente_familiar"
                                    value="{{ $legajo->id_referente_familiar }}">
                                @if($legajo->referenteFamiliar)
                                    <button type="button" class="btn btn-light w-100"
                                            onclick="window.open('{{ route('ref.edit', $legajo->referenteFamiliar->id) }}','_blank')">
                                        Editar referente familiar
                                    </button>
                                @else
                                    <button id="botonreferente" type="button" class="btn btn-light w-100"
                                        data-bs-toggle="modal" data-bs-target="#modalReferente">
                                        {{ $legajo->referenteFamiliar ? 'Editar Referente Familiar' : 'Agregar Referente Familiar' }}
                                    </button>
                                @endif

                            </div>
                        </div>

                        
                    </div>

                </div>
            </div>

            {{-- MÓDULOS INTERMEDIOS --}}
            <div class="row mt-4 mb-4">

                <!-- INTERVENCIONES -->
                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-info text-white fw-bold">
                            🧩 Intervenciones
                        </div>
                        <div class="card-body d-grid gap-3">
                            <button type="button"
                                    class="btn btn-outline-info"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalIntervenciones">
                                Ver intervenciones
                            </button>

                            <a href="{{ route('intervencion.create', $legajo->id) }}"
                            class="btn btn-outline-primary">
                                Agregar intervención
                            </a>
                        </div>
                    </div>
                </div>

                <!-- CAUSAS PENALES -->
                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-primary text-dark fw-bold">
                            ⚖️ Causas penales
                        </div>
                        <div class="card-body d-grid gap-3">
                            <button type="button"
                                    class="btn btn-outline-info"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalCausas">
                                Ver causas penales
                            </button>

                            <a href="{{ route('causa.create', $legajo->id) }}"
                            class="btn btn-outline-primary">
                                Agregar causa penal
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            <br>

            <div class="section1">
                <h2 class="titulosection1">Información de ingreso</h2>
            </div>

            <div class="borde">
                <br>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Fecha de Ingreso</label>
                        <input type="date" name="fecha_ingreso" class="form-control"
                               value="{{ \Carbon\Carbon::parse($legajo->fecha_ingreso)->format('Y-m-d') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Encargado</label>
                        <select name="id_encargado" class="form-control" required>
                            @foreach($encargados as $encargado)
                                <option value="{{ $encargado->id }}"
                                    {{ $encargado->id == $legajo->id_encargado ? 'selected' : '' }}>
                                    {{ $encargado->nombre }} {{ $encargado->apellido }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="organismo_id">Organismo</label>
                        <select name="organismo_id" id="organismo_id" class="form-control">
                            <option value="">Seleccione un organismo</option>
                            @foreach($organismos as $organismo)
                                <option value="{{ $organismo->id }}"
                                    {{ $organismo->id == $legajo->organismo_id ? 'selected' : '' }}>
                                    {{ $organismo->descripcion }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                    <label for="fase">Fase</label>
                    <input type="text"
                        name="fase"
                        id="fase"
                        class="form-control"
                        value="{{ old('fase', $legajo->fase) }}"
                        placeholder="Ingrese la fase">
                </div>
                    <div class="col-md-6 mb-3">
                        <label>Problemática</label>
                        <select name="id_problematica" class="form-control" required>
                            @foreach($problematicas as $p)
                                <option value="{{ $p->id }}"
                                    {{ $p->id == $legajo->id_problematica ? 'selected' : '' }}>
                                    {{ $p->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Sub Problemática</label>
                        <select name="id_sub" class="form-control">
                            @foreach($subProblematicas as $s)
                                <option value="{{ $s->id }}"
                                    {{ $s->id == $legajo->id_sub ? 'selected' : '' }}>
                                    {{ $s->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
</option>

                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Motivo de Ingreso</label>
                        <textarea name="motivo_ingreso" class="form-control" required>{{ old('motivo_ingreso', $legajo->motivo_ingreso) }}</textarea>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 mt-3">Actualizar</button>
            <a href="{{ route('legajo.index') }}" class="btn btn-secondary w-100 mt-2">Cancelar</a>

            <input type="hidden" id="id_referente_familiar" name="id_referente_familiar"
            value="{{ old('id_referente_familiar', $legajo->id_referente_familiar) }}">

        </form>
    </div>
</div>

<!-- MODAL INTERVENCIONES -->
<div class="modal fade" id="modalIntervenciones" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Intervenciones del legajo Nº {{ $legajo->numero }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                @if($legajo->intervenciones->count())
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Derivado por</th>
                                <th>Problemática</th>
                                <th>Tipo</th>
                                <th>Descripción</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($legajo->intervenciones as $intervencion)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($intervencion->fecha)->format('d/m/Y') }}</td>
                                    <td>{{ $intervencion->derivacion->descripcion ?? '—' }}</td>
                                    <td>{{ $intervencion->problematica->nombre ?? '—' }}</td>
                                    <td>{{ $intervencion->tipoIntervencion->nombre ?? '—' }}</td>
                                    <td>{{ Str::limit($intervencion->descripcion, 60) }}</td>
                                    <td class="d-flex gap-1">

                                        <!-- VER / EDITAR -->
                                        <a href="{{ route('intervenciones.edit', $intervencion->id) }}"
                                        class="btn btn-sm btn-outline-primary">
                                            Ver / Editar
                                        </a>

                                        <!-- DESCARGAR ACTAS -->
                                        @if($legajo->actas->count())
                                            <a href="{{ route('actas.listar', $legajo->id) }}"
                                            class="btn btn-sm btn-outline-success"
                                            target="_blank">
                                                Descargar
                                            </a>
                                        @else
                                            <button class="btn btn-sm btn-outline-secondary" disabled>
                                                Sin actas
                                            </button>
                                        @endif

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="alert alert-secondary text-center">
                        Este legajo no tiene intervenciones registradas.
                    </div>
                @endif
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>

        </div>
    </div>
</div>

<!-- MODAL CAUSAS PENALES -->
<div class="modal fade" id="modalCausas" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Causas penales del legajo Nº {{ $legajo->numero }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                @if($legajo->causasPenales && $legajo->causasPenales->count())
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>IPP</th>
                                <th>Fecha</th>
                                <th>Descripción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($legajo->causasPenales as $causa)
                                <tr>
                                    <td>{{ $causa->nombre }}</td>
                                    <td>{{ $causa->pivot->IPP }}</td>
                                    <td>{{ \Carbon\Carbon::parse($causa->pivot->fecha)->format('d/m/Y') }}</td>
                                    <td>{{ $causa->pivot->descripcion }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="alert alert-secondary text-center">
                        Este legajo no tiene causas penales registradas.
                    </div>
                @endif
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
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

                <input type="hidden" name="legajo_id" value="{{ $legajo->id }}">

                        <!-- Sección Información de contacto -->
                        <div class="sectioncud">
                            <h6 class="titulosectioncud">Información de contacto</h6>
                        </div>
                        <div class="bordecud">
                            <br>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                <label for="nombre_ref" class="form-label">Nombre</label>
                                <input type="text" class="form-control" id="nombre_ref" name="nombre_ref" required>
                            
                                </div>
                                <div class="col-md-6 ">
                                <label for="apellido_ref" class="form-label">Apellido</label>
                                <input type="text" class="form-control" id="apellido_ref" name="apellido_ref" required>
                            
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                <label for="relacion_ref" class="form-label">Relación</label>
                                <select class="form-control" id="relacion_ref" name="relacion_ref">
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
                                <label for="telefono_ref" class="form-label">Teléfono</label>
                                <input type="number" class="form-control" id="telefono_ref" name="telefono_ref" required>
                                </div>
                                
                                <div class="col-md-6">
                                <label for="dni_ref" class="form-label">DNI</label>
                                <input type="number" class="form-control" id="dni_ref" name="dni_ref" required>
                                
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                <label for="edad_ref" class="form-label">Edad</label>
                                <input type="number" class="form-control" id="edad_ref" name="edad_ref">
                                </div>
                                <div class="col-md-6">
                                <label for="estado_civil_ref" class="form-label">Estado civil</label>
                                    <select class="form-control" id="estado_civil_ref" name="estado_civil_ref">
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
                                <label for="direccion_ref" class="form-label">Dirección</label>
                                <input type="text" class="form-control" id="direccion_ref" name="direccion_ref" required>
                
                                </div>
                                <div class="col-md-6">
                                        <label for="id_localidad_ref">Localidad</label>
                                        <select name="id_localidad_ref" id="id_localidad_ref" class="form-control">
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


    <script>
const formReferente = document.getElementById('formReferente');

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
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('id_referente_familiar').value = data.id;

            Swal.fire({
                title: "Referente agregado",
                text: "El referente familiar se agregó con éxito",
                icon: "success",
                confirmButtonColor: "#67A2F9"
            });

        } else {
            Swal.fire({
                title: "Error Referente Familiar",
                text: "Ocurrió un error al agregar referente",
                icon: "error",
                confirmButtonColor: "#67A2F9"
            });
        }
    });
});
</script>

@endsection
