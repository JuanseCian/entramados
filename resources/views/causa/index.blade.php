@extends('layouts.adminapp')

@section('content')
<div class="card">
    <div class="card-header custom-header">
        <h4 class="mb-0">Causas Penales</h4>
    </div>

    <div class="card-body">
        <a href="{{ route('causas.create') }}" class="btn btn-primary mb-3">
            Crear causa
        </a>

        <table class="table table-bordered table-hover text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Artículo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($causas as $causa)
                    <tr>
                        <td>{{ $causa->id }}</td>
                        <td class="fw-semibold text-uppercase">{{ $causa->nombre }}</td>
                        <td>{{ $causa->articulo }}</td>
                        <td>
                            <a href="{{ route('causas.edit', $causa) }}" class="btn btn-sm btn-primary">
                                <i class="fa-regular fa-pen-to-square"></i> Editar
                            </a>

                            <form action="{{ route('causas.destroy', $causa) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar causa?')">
                                <i class="fa-solid fa-trash"></i> Borrar
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
