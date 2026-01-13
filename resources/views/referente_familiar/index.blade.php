<!-- resources/views/referente_familiar/index.blade.php -->
@extends('layouts.app') <!-- O tu layout de aplicación -->

@section('content')
<div class="container">
    <h1>Lista de Referentes Familiares</h1>

    <!-- Mostrar mensajes de éxito o error -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tabla de Referentes Familiares -->
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Teléfono</th>
                <th>DNI</th>
                <th>Edad</th>
                <th>Estado Civil</th>
                <th>Representante</th>
                <th>Dirección</th>
                <th>Relación</th>
                <th>ID Localidad</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        @foreach($referentes as $referente)
        <tr>
                    <td>{{ $referente->id }}</td>
                    <td>{{ $referente->nombre }}</td>
                    <td>{{ $referente->apellido }}</td>
                    <td>{{ $referente->telefono }}</td>
                    <td>{{ $referente->dni }}</td>
                    <td>{{ $referente->edad }}</td>
                    <td>{{ $referente->estado_civil }}</td>
                    <td>{{ $referente->representante ? 'Sí' : 'No' }}</td>
                    <td>{{ $referente->direccion }}</td>
                    <td>{{ $referente->relacion }}</td>
                    <td>{{ $referente->id_localidad }}</td>
                    <td>
                        <!-- Enlace para editar -->
                        <a href="{{ route('referente_familiar.edit', $referente->id) }}" class="btn btn-warning btn-sm">Editar</a>
                        <!-- Formulario para eliminar -->
                        <form action="{{ route('referente_familiar.destroy', $referente->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que deseas eliminar este referente familiar?');">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Botón para agregar nuevo referente familiar -->
    <a href="{{ route('referente_familiar.create') }}" class="btn btn-primary">Agregar Nuevo</a>
</div>
@endsection
