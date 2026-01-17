@extends('layouts.adminapp')

@section('content')
<div class="container">
    <h3 class="mb-4">➕ Crear Genero</h3>

    <form action="{{ route('genero.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Descripcion</label>
            <input type="text" name="descripcion" class="form-control" required>
            @error('descripcion')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button class="btn btn-success">💾 Guardar</button>
        <a href="{{ route('genero.index') }}" class="btn btn-secondary">↩ Volver</a>
    </form>
</div>
@endsection
