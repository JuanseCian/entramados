@extends('layouts.adminapp')

@section('content')
<div class="card">
    <div class="card-header bg-teal text-white">
        <h4 class="mb-0">Crear Causa Penal</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('causas.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Artículo</label>
                <input type="text" name="articulo" class="form-control">
            </div>

            <button class="btn btn-success">Guardar</button>
            <a href="{{ route('causas.index') }}" class="btn btn-secondary">Volver</a>
        </form>
    </div>
</div>
@endsection
