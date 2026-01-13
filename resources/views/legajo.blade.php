<!-- resources/views/admin/legajos.blade.php -->

@extends('layouts.admin')

@section('title', 'Legajo')

@section('content')
<div class="container mt-4">
    <h2>Legajos</h2>
    <div class="card mt-4">
        <div class="card-header">Listado de Legajos</div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($legajos as $legajo)
                    <tr>
                        <td>{{ $legajo->id }}</td>
                        <td>{{ $legajo->nombre }}</td>
                        <td>{{ $legajo->email }}</td>
                        <td>
                            <!-- Botón Editar -->
                            <a href="{{ route('admin.legajo.edit', $legajo->id) }}" class="btn btn-sm btn-warning">Editara</a>
                            
                            <!-- Botón Borrar -->
                            <form action="{{ route('admin.legajo.destroy', $legajo->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de que quieres eliminar este legajo?');">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
