<!-- resources/views/ref/edit.blade.php -->
@extends('layouts.app')

@section('content')





<div class="container mt-4">
    <div class="custom-header">
        <h2 id="titulolegajo">Editar Referente Familiar</h2>
    </div>
        <div class="card p-4 transparent-card" id="contenedorlegajo">

    <br>

<!-- PRIMERA SECCION: DATOS PERSONALES -->

<div class="section1">
        <h2 class="titulosection1">Información de contacto  </h2>
</div>   
    <div class="borde">

            

        @if (session('success'))
            <div style="color: green;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="color: red;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

            <div>
                        <form action="{{ route('ref.update', $referente->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">

                                <div class=" col-md-6 mb-3">
                                    <label for="nombre" class="form-label">Nombre:</label>
                                    <input class="form-control" type="text" name="nombre" id="nombre" value="{{ old('nombre', $referente->nombre) }}" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="apellido" class="form-label">Apellido:</label>
                                    <input  class="form-control" type="text" name="apellido" id="apellido" value="{{ old('apellido', $referente->apellido) }}" required>
                                </div>
                                
                                <div class="col-md-3 mb-3">
                                    <label for="telefono" class="form-label">Teléfono:</label>
                                    <input class="form-control" type="text" name="telefono" id="telefono" value="{{ old('telefono', $referente->telefono) }}" required>
                                </div>
                                
                                <div class="col-md-3 mb-3">
                                    <label for="dni" class="form-label">DNI:</label>
                                    <input class="form-control" type="text" name="dni" id="dni" value="{{ old('dni', $referente->dni) }}" required>
                                </div>
                                
                                <div class="col-md-3 mb-3">
                                    <label for="edad" class="form-label">Edad:</label>
                                    <input class="form-control" type="text" name="edad" id="edad" value="{{ old('edad', $referente->edad) }}">
                                </div>
                                
                                <div class="col-md-3 mb-3">
                                    <label for="estado_civil" class="form-label">Estado Civil:</label>
                                    <input class="form-control" type="text" name="estado_civil" id="estado_civil" value="{{ old('estado_civil', $referente->estado_civil) }}">
                                </div>
                                
                                <div class="col-md-3 mb-3">
                                    <label for="representante" class="form-label">Representante:</label>
                                    <select class="form-control" name="representante" id="representante" required>
                                        <option value="1" {{ old('representante', $referente->representante) == 1 ? 'selected' : '' }}>Sí</option>
                                        <option value="0" {{ old('representante', $referente->representante) == 0 ? 'selected' : '' }}>No</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-3 mb-3">
                                    <label for="direccion" class="form-label">Dirección:</label>
                                    <input class="form-control" type="text" name="direccion" id="direccion" value="{{ old('direccion', $referente->direccion) }}" required>
                                </div>
                                
                                <div class="col-md-3 mb-3">
                                    <label for="relacion" class="form-label">Relación:</label>
                                    <input class="form-control" type="text" name="relacion" id="relacion" value="{{ old('relacion', $referente->relacion) }}">
                                </div>
                                
                                <div class="col-md-3 mb-3">
                                    <label for="id_localidad" class="form-label">Localidad:</label>
                                    <select class="form-control" name="id_localidad" id="id_localidad" required>
                                        @foreach ($localidades as $localidad)
                                        <option value="{{ $localidad->id }}" {{ old('id_localidad', $referente->id_localidad) == $localidad->id ? 'selected' : '' }}>
                                            {{ $localidad->nombre }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <br>
                            <br>
                            
                            <button type="submit" class="btn btn-primary w-100 mb-3">
                                Actualizar
                            </button>
                            
                            <a href="{{ route('legajo.edit', $legajoId) }}" class="btn btn-secondary w-100 mb-3">
                                Cancelar
                            </a>
                        </form>
                    
                    
            </div>






    </div>
</div>

</div>
</div>
</form>

<script>
        function cerrarPestana() {
            window.open('','_self').close();
        }
</script>

@if (session('success'))
            <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: '¡Éxito!',
                    text: '{{ session('success') }}',
                    confirmButtonText: 'Aceptar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.close();
                    }
                });
            </script>
@endif

@endsection