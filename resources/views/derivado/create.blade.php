@extends('layouts.adminapp')

@section('content')
<div class="content">

<div class="container mt-4">

    <div class="card">
        <div class="card-header custom-header">
            Registrar Derivación Recibida
        </div>
        <div class="card-body custom-table">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('derivado.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nombre">Nombre</label>
                        <input type="text" id="nombre" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="apellido">Apellido</label>
                        <input type="text" id="apellido" name="apellido" class="form-control" value="{{ old('apellido') }}">
                    </div>

                    <div class="col-md-4">
                        <label for="dni">DNI</label>
                        <input type="text" id="dni" name="dni" class="form-control" value="{{ old('dni') }}">
                    </div>

                    <div class="col-md-4">
                        <label for="fecha_derivacion">Fecha de derivación</label>
                        <input type="date" id="fecha_derivacion" name="fecha_derivacion" class="form-control" value="{{ old('fecha_derivacion') }}" required>
                    </div>

                    <div class="col-md-4">
                        <label for="derivacion_id">Origen de la derivación</label>
                        <select id="derivacion_id" name="derivacion_id" class="form-control">
                            <option value="">Seleccione</option>
                            @foreach($derivaciones as $d)
                                <option value="{{ $d->id }}" {{ old('derivacion_id') == $d->id ? 'selected' : '' }}>{{ $d->descripcion }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="problematica_id">Problemática</label>
                        <select id="problematica_id" name="problematica_id" class="form-control">
                            <option value="">Seleccione</option>
                            @foreach($problematicas as $p)
                                <option value="{{ $p->id }}" {{ old('problematica_id') == $p->id ? 'selected' : '' }}>{{ $p->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="incorporado" name="incorporado" value="1" {{ old('incorporado') ? 'checked' : '' }}>
                            <label class="form-check-label" for="incorporado">Se incorporó al programa</label>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <label for="motivo_no_incorporacion">Motivo de no incorporación (si corresponde)</label>
                        <textarea id="motivo_no_incorporacion" name="motivo_no_incorporacion" class="form-control" rows="3">{{ old('motivo_no_incorporacion') }}</textarea>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mt-3">Guardar</button>
                <a href="{{ route('derivado.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection
