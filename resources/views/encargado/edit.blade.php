@extends('layouts.adminapp')

@section('content')
<div class="content"> 

<div class="container mt-4"> 

    <div class="card"> 
        <div class="card-header custom-header">
            Editar Encargado
        </div>
        <div class="card-body custom-table">
        <form action="{{ route('encargado.update', ['encargado' => $encargado->id]) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" class="form-control" value="{{ $encargado->nombre }}" required>
            </div>
            <div class="form-group">
                <label for="apellido">Apellido</label>
                <input type="text" id="apellido" name="apellido" class="form-control" value="{{ $encargado->apellido }}" required>
            </div>
            <div class="form-group">
                <label for="dni">DNI</label>
                <input type="text" id="dni" name="dni" class="form-control" value="{{ $encargado->dni }}" required>
            </div>
            <div class="form-group">
                <label for="telefono">Teléfono</label>
                <input type="text" id="telefono" name="telefono" class="form-control" value="{{ $encargado->telefono }}" required>
            </div>
            <div class="form-group">
                <label for="direccion">Dirección</label>
                <input type="text" id="direccion" name="direccion" class="form-control" value="{{ $encargado->direccion }}" required>
            </div>
            <div class="form-group">
                <label for="id_localidad">Localidad</label>
                <select name="id_localidad" id="id_localidad" class="form-control">
                    @foreach ($localidades as $localidad)
                        <option value="{{ $localidad->id }}" {{ $encargado->id_localidad == $localidad->id ? 'selected' : '' }}>{{ $localidad->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar Encargado</button>
        </form>
        </div>
    </div>
</div>
</div>
@endsection
