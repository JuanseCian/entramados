@extends('layouts.adminapp')

@section('content')
<div class="container">
    <h3 class="mb-4">✏️ Editar Genero</h3>

    <form action="{{ route('genero.update', $genero) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Descripcion</label>
            <input type="text" name="descripcion" class="form-control" value="{{ $genero->descripcion }}" required>
            @error('descripcion')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button class="btn btn-primary">🔄 Actualizar</button>
        <a href="{{ route('genero.index') }}" class="btn btn-secondary">↩ Volver</a>
    </form>
</div>
@endsection
