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
            <input type="hidden" name="page" value="{{ request('page') }}">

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
                        <input type="text" class="form-control" id="telefono" name="telefono"
                               value="{{ old('telefono', $legajo->telefono) }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="direccion">Dirección</label>
                        <input type="text" name="direccion" id="direccion" class="form-control"
                               value="{{ old('direccion', $legajo->direccion) }}" required>
                    </div>



                    <!-- BLOQUE ACCIONES DE CUD Y REFERENTE FAMILIAR -->
                
                    <div class="col-md-6 mb-3">

                        <button id="botoncud" type="button"
                                class="btn btn-primary w-100 mb-2"
                                data-bs-toggle="modal" data-bs-target="#modalCUD">
                            Agregar CUD
                        </button>

                        <div class="accordion" id="accordionCUD">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingCUD">
                                    <button class="accordion-button collapsed btn-soft"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#collapseCUD"
                                            aria-expanded="false"
                                            aria-controls="collapseCUD">
                                        CUD del Legajo
                                    </button>

                                </h2>

                                <div id="collapseCUD"
                                    class="accordion-collapse collapse"
                                    aria-labelledby="headingCUD"
                                    data-bs-parent="#accordionCUD">

                                    <div class="accordion-body" style="background:var(--success-100);">
                                        @if ($legajo->cud)
                                            <strong class="text-success">Número CUD:</strong>
                                            {{ $legajo->cud->numero_cud }}

                                            <div class="mt-2">
                                                <a href="{{ route('cud.edit', $legajo->cud->id) }}"
                                                target="_blank"
                                                class="btn btn-sm btn-outline-primary">
                                                    Editar CUD
                                                </a>
                                            </div>
                                        @else
                                            <div class="text-muted text-center mt-3">
                                                No hay CUD cargado
                                            </div>
                                        @endif
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>



                    <!-- REFERENTES -->
                    <div class="col-md-6 mb-3">

                        <button id="botonreferente" type="button"
                                class="btn btn-primary w-100 mb-2"
                                data-bs-toggle="modal" data-bs-target="#modalReferenteFamiliar">
                            Agregar Referente Familiar
                        </button>

                        <div class="accordion" id="accordionReferente">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingRef">
                                    <button class="accordion-button collapsed btn-soft"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#collapseRef"
                                            aria-expanded="false"
                                            aria-controls="collapseRef">
                                        Referentes del Legajo
                                    </button>


                                </h2>

                                <div id="collapseRef"
                                    class="accordion-collapse collapse"
                                    aria-labelledby="headingRef"
                                    data-bs-parent="#accordionReferente">

                                    <div class="accordion-body" style="background:var(--info-100);">
                                        @if($legajo->referentesFamiliares->count())
                                            <ul class="mt-2 ps-3">
                                                @foreach($legajo->referentesFamiliares as $ref)
                                                    <li class="mb-2">
                                                        {{ $ref->apellido }}, {{ $ref->nombre }}
                                                        <a href="{{ route('ref.edit', $ref->id) }}"
                                                        class="btn btn-sm btn-outline-primary ms-2">
                                                            Editar
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <div class="text-muted text-center mt-3">
                                                No hay referentes cargados
                                            </div>
                                        @endif
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- ESCOLARIDAD -->
                    <div class="col-md-6 mb-3">

                        <button id="botoncud" type="button"
                                class="btn btn-primary w-100 mb-2"
                                data-bs-toggle="modal" data-bs-target="#modalEscolaridad">
                            Agregar Escolaridad
                        </button>

                        <div class="accordion" id="accordionEscolaridad">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingEscolaridad">
                                    <button class="accordion-button collapsed btn-soft"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#collapseEscolaridad"
                                            aria-expanded="false">
                                        Escolaridad del Legajo
                                    </button>
                                </h2>

                                <div id="collapseEscolaridad"
                                    class="accordion-collapse collapse"
                                    data-bs-parent="#accordionEscolaridad">

                                    <div class="accordion-body" style="background:#f6f3ff;">

                                        @if($legajo->escolaridad)

                                            <div class="d-flex justify-content-between align-items-start mb-2">

                                                <div>
                                                    @if($legajo->escolaridad->concurre)
                                                        <span class="badge bg-success">Concurre</span>
                                                    @else
                                                        <span class="badge bg-danger">No concurre</span>
                                                    @endif
                                                </div>

                                                <div>
                                                    <a href="{{ route('escolaridades.edit', $legajo->escolaridad->id) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    Editar
                                                    </a>
                                                </div>

                                            </div>

                                            @if($legajo->escolaridad->concurre)
                                                <p class="mb-1"><strong>Institución:</strong> {{ $legajo->escolaridad->institucion }}</p>
                                                <p class="mb-1"><strong>Nivel:</strong> {{ $legajo->escolaridad->nivel }}</p>
                                                <p class="mb-1"><strong>Año:</strong> {{ $legajo->escolaridad->anio }}</p>
                                                <p class="mb-1"><strong>Dirección:</strong> {{ $legajo->escolaridad->direccion_institucion }}</p>
                                            @endif

                                        @else
                                            <div class="text-muted text-center">
                                                No hay escolaridad cargada
                                            </div>
                                        @endif

                                    </div>
                                </div>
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

                    <div class="col-md-4 mb-3">
                        <label for="fecha_aprehension">Fecha de aprehensión (si corresponde)</label>
                        <input type="date" name="fecha_aprehension" id="fecha_aprehension" class="form-control"
                               value="{{ old('fecha_aprehension', $legajo->fecha_aprehension ? \Carbon\Carbon::parse($legajo->fecha_aprehension)->format('Y-m-d') : '') }}">
                    </div>

                    <div class="col-md-4 mb-3 d-flex align-items-end">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="detenido" name="detenido" value="1"
                                   {{ old('detenido', $legajo->detenido) ? 'checked' : '' }}>
                            <label class="form-check-label" for="detenido">Estuvo detenido</label>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3 d-flex align-items-end">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="continua_proceso_penal" name="continua_proceso_penal" value="1"
                                   {{ old('continua_proceso_penal', $legajo->continua_proceso_penal) ? 'checked' : '' }}>
                            <label class="form-check-label" for="continua_proceso_penal">Continúa el proceso penal</label>
                        </div>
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
            <a href="{{ route('legajo.index', ['page' => request('page')]) }}" class="btn btn-secondary w-100 mt-2">Cancelar</a>

            <input type="hidden" id="id_referente_familiar" name="id_referente_familiar"
            value="{{ old('id_referente_familiar', $legajo->id_referente_familiar) }}">

        </form>
    </div>
</div>

<!-- Campo oculto para el ID del CUD -->
<input type="hidden" id="id_cud" name="id_cud" value="{{ old('id_cud') }}">

<!--Modal Cud -->
<div class="modal fade" id="modalCUD" tabindex="-1" aria-labelledby="modalCUDLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Agregar CUD</h5> 
                <button type="button" class="modalclose" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>            </div>
            <div class="modal-body">
           <form id="formCUD" action="{{ route('cud.store') }}" method="POST" enctype="multipart/form-data">
@csrf
    <input type="hidden" name="legajo_id" value="{{ $legajo->id }}">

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

        <!-- NUEVO CAMPO ARCHIVO -->
        <div class="col-md-12 mb-3">
            <label for="archivo_cud" class="form-label">Archivo CUD (PDF o JPG)</label>
            <input 
                type="file" 
                class="form-control" 
                id="archivo_cud" 
                name="archivo_cud"
                accept=".pdf,.jpg,.jpeg"
            >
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
                <div class="col-md-12 mb-3">
                    <button type="submit" class="btn btn-primary w-100">Agregar</button>
                </div>
            </div>
        </div>
    </div>
</form>
            </div>
        </div>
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
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($legajo->causasPenales as $causa)
                                <tr>
                                    <td>{{ $causa->nombre }}</td>
                                    <td>{{ $causa->pivot->IPP }}</td>
                                    <td>{{ \Carbon\Carbon::parse($causa->pivot->fecha)->format('d/m/Y') }}</td>
                                    <td>{{ Str::limit($causa->pivot->descripcion, 50) }}</td>
                                    <td>
                                        <a href="{{ route('causas.editfront', [$legajo->id, $causa->id]) }}"
                                        class="btn btn-sm btn-outline-primary">
                                            Ver / Editar
                                        </a>
                                    </td>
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
 <div class="modal fade" id="modalReferenteFamiliar" tabindex="-1" aria-labelledby="modalReferenteLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalReferenteLabel">Agregar Referente Familiar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <form id="formReferente" action="{{ route('referente_familiar.store') }}" method="POST">
                @csrf
                <input type="hidden" name="legajo_id" value="{{ $legajo->id }}">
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

<!-- MODAL PARA ESCOLARIDAD -->
<div class="modal fade" id="modalEscolaridad" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('escolaridades.store') }}" method="POST">
                @csrf
                <input type="hidden" name="legajo_id" value="{{ $legajo->id }}">

                <div class="modal-header">
                    <h5 class="modal-title">
                        Escolaridad – Legajo Nº {{ $legajo->numero }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                @php
                    $esc = $legajo->escolaridad;
                @endphp

                <div class="modal-body">

                    <!-- CHECK -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            ¿Concurre a una institución educativa?
                        </label>

                        <div>
                            <input type="radio"
                                name="concurre"
                                value="1"
                                class="concurre-radio"
                                {{ isset($esc) && $esc->concurre ? 'checked' : '' }}>
                            Sí
                        </div>

                        <div>
                            <input type="radio"
                                name="concurre"
                                value="0"
                                class="concurre-radio"
                                {{ isset($esc) && !$esc->concurre ? 'checked' : '' }}>
                            No
                        </div>
                    </div>

                    <!-- CAMPOS -->
                    <div id="camposEscolaridad" style="display: none;">

                        <div class="mb-3">
                            <label>Institución</label>
                            <input type="text" name="institucion" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Nivel</label>
                            <select name="nivel" class="form-control">
                                <option value="">Seleccione</option>
                                <option value="Primario">Primario</option>
                                <option value="Secundario">Secundario</option>
                                <option value="Secundario Técnico">Secundario Técnico</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Año</label>
                            <input type="text" name="anio" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Dirección de la institución</label>
                            <input type="text" name="direccion_institucion" class="form-control">
                        </div>

                    </div>

                <div class="modal-footer">
                    <button class="btn btn-primary w-100">
                        Guardar Escolaridad
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<style>
    .btn-soft {
    background: #f1f5ff;
    border-radius: 20px;
    padding: 4px 12px;
    font-size: 1.2rem;
    color: #0d6efd;
    border: 1px solid #d6e2ff;
    box-shadow: none;
}

.btn-soft::after {
    transform: scale(0.7);
}

.btn-soft:not(.collapsed) {
    background: #e3ecff;
}

.btn-soft:focus {
    box-shadow: none;
}

</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const formCud = document.getElementById('formCUD');
    if (!formCud) return;

    formCud.addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => {
            console.log('STATUS:', res.status);
            return res.text();
        })
        .then(txt => {
            console.log('RESPUESTA:', txt);

            Swal.fire({
                title: "CUD cargado",
                text: "El CUD se agregó correctamente al legajo",
                icon: "success",
                confirmButtonColor: "#67A2F9"
            }).then(() => {
                location.reload();
            });
        })
        .catch(err => {
            console.error(err);
            Swal.fire({
                title: "Error CUD",
                text: "Ocurrió un error al cargar el CUD",
                icon: "error"
            });
        });
    });
});
</script>

<script>

const formReferente = document.getElementById('formReferente');

formReferente.addEventListener('submit', function(e) {
    e.preventDefault(); 

    let formData = new FormData(this);

    fetch("{{ route('referente_familiar.store') }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(res => {
        if (!res.ok) throw new Error();
        return res.json(); // ahora sí esperamos JSON
    })
    .then(data => {
        Swal.fire({
            title: "Referente agregado",
            text: "El referente familiar se agregó con éxito",
            icon: "success",
            confirmButtonColor: "#67A2F9"
        }).then(() => {
            location.reload(); // 🔄 recarga para que se vea en la lista
        });
    })
    .catch(() => {
        Swal.fire({
            title: "Error Referente Familiar",
            text: "Ocurrió un error al agregar referente",
            icon: "error",
            confirmButtonColor: "#67A2F9"
        });
    });
});

</script>

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: "{{ session('success') }}",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
});
</script>
@endif

<script>
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".concurre-check").forEach(check => {
        check.addEventListener("change", function () {

            const modal = this.closest(".modal");
            const campos = modal.querySelector(".campos-escolaridad");

            if (this.checked) {
                campos.classList.remove("d-none");
            } else {
                campos.classList.add("d-none");
            }
        });
    });

});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const radios = document.querySelectorAll(".concurre-radio");
    const campos = document.getElementById("camposEscolaridad");

    function toggleCampos() {
        const seleccionado = document.querySelector(".concurre-radio:checked");

        if (seleccionado && seleccionado.value === "1") {
            campos.style.display = "block";
        } else {
            campos.style.display = "none";

            // Limpia los campos si es NO
            campos.querySelectorAll("input, select").forEach(el => el.value = "");
        }
    }

    radios.forEach(radio => {
        radio.addEventListener("change", toggleCampos);
    });

    toggleCampos(); // Ejecuta al cargar
});
</script>
@endsection
