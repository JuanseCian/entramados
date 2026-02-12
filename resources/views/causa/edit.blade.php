@extends('layouts.adminapp')

@section('content')
<div class="card">
    <div class="card-header bg-teal text-white">
        <h4 class="mb-0">Editar Causa Penal</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('causas.update', $causa) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" value="{{ $causa->nombre }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Artículo</label>
                <input type="text" name="articulo" value="{{ $causa->articulo }}" class="form-control">
            </div>

            <button class="btn btn-success">Actualizar</button>
            <a href="{{ route('causas.index') }}" class="btn btn-secondary">Volver</a>
        </form>
    </div>
</div>
@endsection
