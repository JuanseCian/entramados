<!-- resources/views/legajo/edit.blade.php -->
@extends('layouts.app') <!-- O tu layout de aplicación -->

@section('content')
<div class="container mt-4">
    <div class="custom-header">
        <h2 id="titulolegajo">Editar legajo</h2>
    </div>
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
          <h2 style= "margin: 0px; height: 30px;" class="titulosection1">Datos personales</h2>
       </div>   
        <div class="borde">
        
 
        <div class="row g-3">
        <div class="col-md-6 mb-3">
        <label for="numero">Número</label>
        <input type="number" name="numero" id="numero" class="form-control" value="{{ old('numero', $legajo->numero) }}" required>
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
                <label for="id_localidad">ID Localidad</label>
            <input type="number" name="id_localidad" id="id_localidad" class="form-control" value="{{ old('id_localidad', $legajo->id_localidad) }}" required>
        
</div>

<div class="col-md-6 mb-3">
<label for="id_barrio">ID Barrio</label>
<input type="number" name="id_barrio" id="id_barrio" class="form-control" value="{{ old('id_barrio', $legajo->id_barrio) }}">
</div>


                <div class="col-md-3 mb-3">
                <label for="fecha_nacimiento">Fecha de nacimiento</label>
                <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>

                </div>

                <div class="col-md-3 mb-3">
                <label for="dni">DNI</label>
                <input type="number" name="dni" id="dni" class="form-control" value="{{ old('dni', $legajo->dni) }}" required>
                </div>
                
                <div class="col-md-3 mb-3">
                  
            <label for="telefono">Teléfono</label>
            <input type="number" class="form-control" id="telefono" name="telefono">

                </div>

  

                <div class="col-md-3 mb-3">
                <label for="direccion">Dirección</label>
            <input type="text" name="direccion" id="direccion" class="form-control" value="{{ old('direccion', $legajo->direccion) }}" required>
                </div>
                
                <div class="col-md-6 mb-3">
                <label for="id_cud">ID CUD</label>
                <input type="number" name="id_cud" id="id_cud" class="form-control" value="{{ old('id_cud', $legajo->id_cud) }}" required>

                </div>
                <div class="col-md-6 mb-3">
            <label for="id_referente_familiar">ID Referente Familiar</label>
            <input type="number" name="id_referente_familiar" id="id_referente_familiar" class="form-control" value="{{ old('id_referente_familiar', $legajo->id_referente_familiar) }}">
        </div>
                
</div>
</div>
          <br>
          <div class="section1" style="margin: 0px; height: 30px;">
          <h2 style="bottom: 35px;"class="titulosection1">Información de ingreso</h2>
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
                                    <label for="id_encargado">ID Encargado</label>
                                    <input type="number" name="id_encargado" id="id_encargado" class="form-control" value="{{ old('id_encargado', $legajo->id_encargado) }}" required>
                        
                                    </div>
                                </div>
                            <br>

                            <div class="row">
                            <div class="col-md-6 mb-6">
                            <label for="id_problematica">ID Problematica</label>
                            <input type="number" name="id_problematica" id="id_problematica" class="form-control" value="{{ old('id_problematica', $legajo->id_problematica) }}" required>
                            </div>

    <div class="col-md-6 mb-3">
    <label for="id_sub">ID Sub</label>
    <input type="number" name="id_sub" id="id_sub" class="form-control" value="{{ old('id_sub', $legajo->id_sub) }}">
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
@endsection