@extends('layouts.adminapp')

@section('content')
<div class="container mt-4"> 
    <div id="cardeditproblematicas" class="card"> 
        <div class="card-header custom-header">
            Editar Sub Problematica
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('subproblematicas.update', $sub_problematica->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" value="{{ $sub_problematica->nombre }}" required>
                </div>
                <div class="form-group">
                    <label for="id_problematica">Problemática Asociada</label>
                    <select id="id_problematica" name="id_problematica" class="form-control">
                        <option value="">Selecciona una problematica</option>
                        @foreach ($problematicas as $problematica)
                            <option value="{{ $problematica->id }}" {{ $sub_problematica->id_problematica == $problematica->id ? 'selected' : '' }}>{{ $problematica->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Actualizar</button>
            </form>
        </div>
    </div>
</div>
@endsection
