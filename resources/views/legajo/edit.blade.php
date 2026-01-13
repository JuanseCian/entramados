<<<<<<< HEAD
@extends('layouts.app')
=======
<!-- resources/views/legajo/edit.blade.php -->
@extends('layouts.app') <!-- O tu layout de aplicación -->
>>>>>>> ecc33a88e32e91e55ac31bef5c22754581a8edcb

@section('content')
<div class="container mt-4">
    <div class="custom-header">
        <h2 id="titulolegajo">Editar legajo</h2>
    </div>
<<<<<<< HEAD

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

                    <div class="col-md-6 mb-3">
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
                        <div class="col-md-6">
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

                                <input type="hidden" name="id_referente_familiar"
                                       value="{{ $legajo->id_referente_familiar }}">
                                @if($legajo->referenteFamiliar)
                                    <button type="button" class="btn btn-light w-100"
                                            onclick="window.open('{{ route('ref.edit', $legajo->referenteFamiliar->id) }}','_blank')">
                                        Editar referente familiar
                                    </button>
                                @else
                                    <button class="btn btn-light w-100" disabled>
                                        Referente familiar no asignado
                                    </button>
                                @endif

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-grid gap-3">

                                <button type="button" class="btn btn-outline-info w-100"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalIntervenciones">
                                    Ver intervenciones
                                </button>

                                <a href="{{ route('intervencion.create', $legajo->id) }}"
                                   class="btn btn-outline-primary w-100">
                                    Agregar intervención
                                </a>

                            </div>
=======
    <div class="card p-4 transparent-card" id="contenedorlegajo">
  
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

    <form action="{{ route('legajo.update', $legajo->id) }}" method="POST">
        @csrf
        @method('PUT')
<br>
        <div class="section1">
          <h2 style= "margin: 0px; height: 25px;" class="titulosection1">Datos personales</h2>
        </div>   
        <div class="borde">
        
 
        <div class="row g-3">
        <div class="col-md-6 mb-3">
            <label for="numero">Número</label>
            <input type="text" name="numero" id="numero" class="form-control" value="{{ old('numero', $legajo->numero) }}" required>
        </div>
                

  
<br>
<br>
                <div class="col-md-3 mb-3" >
                    <label for="nombre">Nombre</label>
                    <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre', $legajo->nombre) }}" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="apellido">Apellido</label>
                    <input type="text" name="apellido" id="apellido" class="form-control" value="{{ old('apellido', $legajo->apellido) }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label for="id_localidad">Localidad</label>
                    <select name="id_localidad" id="id_localidad" class="form-control">
                        @foreach($localidades as $localidad)
                            <option value="{{ $localidad->id }}" {{ $localidad->id == $legajo->id_localidad ? 'selected' : '' }}>
                                {{ $localidad->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                  <label for="id_barrio">Barrio</label>
                   <select name="id_barrio" id="id_barrio" class="form-control">
                    @foreach($barrios as $barrio)
                        <option value="{{ $barrio->id }}" {{ $barrio->id == $legajo->id_barrio ? 'selected' : '' }}>
                            {{ $barrio->nombre }}
                        </option>
                    @endforeach
                   </select>
                </div>


                <div class="col-md-3 mb-3">
                    <label for="fecha_nacimiento">Fecha de nacimiento</label>
                    <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $legajo->fecha_nacimiento) }}" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label for="dni">DNI</label>
                    <input type="number" name="dni" id="dni" class="form-control" value="{{ old('dni', $legajo->dni) }}" required>
                </div>
                
                <div class="col-md-3 mb-3">
                    
                <label for="telefono">Teléfono</label>
                <input type="number" class="form-control" id="telefono" name="telefono" value="{{ old('telefono', $legajo->telefono) }}">
                </div>

                <div class="col-md-3 mb-3">
                    <label for="direccion">Dirección</label>
                    <input type="text" name="direccion" id="direccion" class="form-control" value="{{ old('direccion', $legajo->direccion) }}" required>
                </div>
  

               

                <!-- BLOQUE DE ACCIONES DEL LEGAJO -->
                <div class="row mt-4">

                    <!-- IZQUIERDA (VERDE EN TU IMAGEN) -->
                    <div class="col-md-6">
                        <div class="d-grid gap-3">

                            <!-- CUD -->
                            <input type="hidden" name="id_cud" value="{{ $legajo->id_cud }}">
                            @if ($legajo->cud)
                                <button id="botoncud"
                                        type="button"
                                        class="btn btn-light w-100"
                                        onclick="window.open('{{ route('cud.edit', $legajo->cud->id) }}', '_blank')">
                                    Editar CUD
                                </button>
                            @else
                                <button class="btn btn-light w-100" disabled>
                                    CUD no asignado
                                </button>
                            @endif

                            <!-- REFERENTE FAMILIAR -->
                            <input type="hidden"
                                name="id_referente_familiar"
                                value="{{ old('id_referente_familiar', $legajo->id_referente_familiar) }}">
                            @if($legajo->referenteFamiliar)
                                <button id="botonreferente"
                                        type="button"
                                        class="btn btn-light w-100"
                                        onclick="window.open('{{ route('ref.edit', $legajo->referenteFamiliar->id) }}', '_blank')">
                                    Editar referente familiar
                                </button>
                            @else
                                <button class="btn btn-light w-100" disabled>
                                    Referente familiar no asignado
                                </button>
                            @endif

                        </div>
                    </div>

                    <!-- DERECHA (ROJO EN TU IMAGEN) -->
                    <div class="col-md-6">
                        <div class="d-grid gap-3">

                            <!-- VER INTERVENCIONES -->
                            <button type="button"
                                    class="btn btn-outline-info w-100"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalIntervenciones">
                                Ver intervenciones
                            </button>

                            <!-- CREAR INTERVENCIÓN -->
                            <a href="{{ route('intervencion.create', $legajo->id) }}"
                            class="btn btn-outline-primary w-100">
                                Agregar intervención
                            </a>

>>>>>>> ecc33a88e32e91e55ac31bef5c22754581a8edcb
                        </div>
                    </div>

                </div>
<<<<<<< HEAD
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
=======


                

            
    
        <div class="col-md-6 mb-3">
            <div class="d-flex align-items-center">
           
                
                  
             
        </div>            


            </div> <!-- fin de borde -->


                
    </div>
    </div>
            <br>
    
            
                
    <div class="section1" style="  margin: 0px; height: 25px;">
            <h2 class="titulosection1">Información de ingreso</h2>
        </div>   
            <div class="borde">
                <br>
                <div class="container">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                        <label for="fecha_ingreso">Fecha de Ingreso</label>
                <input type="date" name="fecha_ingreso" id="fecha_ingreso" class="form-control" 
        value="{{ old('fecha_ingreso', \Carbon\Carbon::parse($legajo->fecha_ingreso)->format('Y-m-d')) }}" required>
                                        </div>

                                        <div class="col-md-6 mb-3">
                        <label for="id_encargado">Encargado</label>
                        <select name="id_encargado" id="id_encargado" class="form-control" required>
                            @foreach ($encargados as $encargado)
                                <option value="{{ $encargado->id }}" {{ $encargado->id == old('id_encargado', $legajo->id_encargado) ? 'selected' : '' }}>
>>>>>>> ecc33a88e32e91e55ac31bef5c22754581a8edcb
                                    {{ $encargado->nombre }} {{ $encargado->apellido }}
                                </option>
                            @endforeach
                        </select>
                    </div>
<<<<<<< HEAD
                </div>

                <div class="row">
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

                    <div class="col-md-12 mb-3">
                        <label>Motivo de Ingreso</label>
                        <textarea name="motivo_ingreso" class="form-control" required>{{ old('motivo_ingreso', $legajo->motivo_ingreso) }}</textarea>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 mt-3">Actualizar</button>
            <a href="{{ route('legajo.index') }}" class="btn btn-secondary w-100 mt-2">Cancelar</a>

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
=======
                                    </div>
                                <br>

                                <div class="row">
                                <div class="col-md-6 mb-6">
                                <label for="id_problematica">Problematica</label>
                                <select name="id_problematica" id="id_problematica" class="form-control" required>
                                            @foreach ($problematicas as $problematica)
                                                <option value="{{ $problematica->id }}" {{ $problematica->id == old('id_problematica', $legajo->id_problematica) ? 'selected' : '' }}>
                                                    {{ $problematica->nombre }}
                                                </option>
                                            @endforeach
                                        </select>
                                </div>

        <div class="col-md-6 mb-3">
        <label for="id_sub">Sub Problematica </label>
        <select name="id_sub" id="id_sub" class="form-control">
                                            <option value="">Seleccionar Subproblemática</option>
                                            @foreach ($subProblematicas as $subProblematica)
                                                <option value="{{ $subProblematica->id }}" {{ $subProblematica->id == old('id_sub', $legajo->id_sub) ? 'selected' : '' }}>
                                                    {{ $subProblematica->nombre }}
                                                </option>
                                            @endforeach
                                        </select>
    </div>

    <div class="col-md-12 mb-3">
                                <br>
                                <label for="motivo_ingreso">Motivo de Ingreso</label>
                                <textarea name="motivo_ingreso" id="motivo_ingreso" class="form-control" required>{{ old('motivo_ingreso', $legajo->motivo_ingreso) }}</textarea>

    
        </div>
                </div>
                </div>
                </div>
            <!-- Botones de Acción -->
            
        
            <button type="submit" id="botonlegajo" style="width: 100%; margin:5px;"class="btn btn-primary">Actualizar</button>
            <br>
        
            <a href="{{ route('legajo.index') }}"  style="width: 100%; margin:5px;" class="btn btn-secondary">Cancelar</a>
        </form>
    

    </div>
    <br>

    <br>

    </div>
    </div>
    </div>


    <!-- MODAL VER INTERVENCIONES -->
    <div class="modal fade" id="modalIntervenciones" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        Intervenciones del legajo Nº {{ $legajo->numero }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    @if($legajo->intervenciones->count())
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Derivado por </th>
                                    <th>Problematica</th>
                                    <th>Tipo de Intervención</th>
                                    <th>Descripción</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($legajo->intervenciones as $intervencion)
                                    <tr>
                                        <td>
                                            {{ \Carbon\Carbon::parse($intervencion->fecha)->format('d/m/Y') }}
                                        </td>
                                        <td>{{ $intervencion->derivacion->descripcion ?? '—' }}</td>
                                        <td>{{ $intervencion->problematica->nombre ?? '—' }}</td>
                                        <td>{{ $intervencion->tipoIntervencion->nombre ?? '—' }}</td>
                                        <td>{{ Str::limit($intervencion->descripcion, 60) }}</td>
                                        <td class="d-flex gap-1">
                                        <a href="{{ route('intervenciones.edit', $intervencion->id) }}"
                                        class="btn btn-sm btn-outline-primary">
                                            Ver / Editar
                                        </a>

                                        @if($legajo->actas->count())
                                            <a href="{{ route('actas.descargar', $legajo->id) }}"
                                            class="btn btn-sm btn-outline-success">
>>>>>>> ecc33a88e32e91e55ac31bef5c22754581a8edcb
                                                Descargar
                                            </a>
                                        @else
                                            <button class="btn btn-sm btn-outline-secondary" disabled>
                                                Sin actas
                                            </button>
                                        @endif

                                    </td>
<<<<<<< HEAD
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
=======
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
                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                        Cerrar
                    </button>
                </div>

            </div>
        </div>
    </div>

                           

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Cerrar
                </button>
>>>>>>> ecc33a88e32e91e55ac31bef5c22754581a8edcb
            </div>

        </div>
    </div>
</div>
<<<<<<< HEAD
@endsection
=======


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script>
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: '{{ session('success') }}',
                confirmButtonText: 'Aceptar'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirige a la URL específica
                    window.location.href = "{{ session('redirect_url') }}";
                }
            });
        @endif
    </script>

    <style>
        .btn {
            min-height: 42px;
        }

    </style>
@endsection
>>>>>>> ecc33a88e32e91e55ac31bef5c22754581a8edcb
