@extends('layouts.adminapp')

@section('content')
<div class="container">
    <div class="container mt-4"> 
        <div class="card" style="width: 100%;"> 
            <div class="headerlegajo">
                Registros Eliminados
            </div>

            <div class="card-body custom-table">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive text-center">
                <table class="table table-striped table-bordered">
                    <thead >
                        <tr>
                            <th>DNI</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Motivo</th>
                            <th style="white-space: nowrap;">Eliminado por</th>
                            <th style="white-space: nowrap;">Fecha de Eliminación</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($registrosEliminados as $registro)
                            <tr>
                                <td>{{ $registro->dni }}</td>
                                <td>{{ $registro->nombre}}</td>
                                <td>{{ $registro->apellido }}</td>
                                <td>{{ $registro->motivo }}</td>
                                <td>{{ $registro->deleted_by }}</td>
                                <td>{{ $registro->deleted_at }}</td>
                                <td>
                                    <form action="{{ route('registros_eliminados.destroy', $registro->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Eliminar Permanentemente</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            </div>
        </div>
    </div>
</div>

@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: '{{ session('success') }}',
            confirmButtonText: 'Aceptar'
        });
    </script>
@endif
@endsection
