<!-- resources/views/admin/legajos/edit.blade.php -->

@extends('layouts.adminapp')

@section('title', 'Editar Legajo')

@section('content')
<div class="container mt-4">
    <h2>Editar Legajo</h2>
    
    <form action="{{ route('admin.legajo.update', $legajo->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ $legajo->nombre }}">
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ $legajo->email }}">
        </div>
        
        <button type="submit" class="btn btn-primary mt-2">Guardar Cambios</button>
    </form>
</div>
@endsection
