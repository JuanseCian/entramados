@extends('layouts.adminapp')

@section('content')
<div class="container">
    <h3 class="mb-4">📋 Listado de Generos</h3>

    <a href="{{ route('genero.create') }}" class="btn btn-primary mb-3">➕ Nuevo Genero</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Descripcion</th>
                <th width="150">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($generos as $genero)
                <tr>
                    <td>{{ $genero->id }}</td>
                    <td>{{ $genero->descripcion }}</td>
                    <td>
                        <a href="{{ route('genero.edit', $genero) }}" class="btn btn-sm btn-warning">✏️</a>

                        <form action="{{ route('genero.destroy', $genero) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar?')">🗑</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
