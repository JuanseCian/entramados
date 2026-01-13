@extends('layouts.adminapp')

@section('content')
<div class="container mt-4">

    <div id="cardeditproblematicas" class="card">
        <div class="card-header custom-header">
            Crear Sub Problematica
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

            <form action="{{ route('subproblematicas.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="id_problematica">Problemática Asociada</label>
                    <select id="id_problematica" name="id_problematica" class="form-control">
                        <option value="">Selecciona una problematica</option>
                        @foreach ($problematicas as $problematica)
                            <option value="{{ $problematica->id }}">{{ $problematica->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Crear</button>
            </form>
        </div>
    </div>
</div>

</div>
@endsection
