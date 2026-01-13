@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            Detalles del Usuario: {{ $usuario->username }}
        </div>
        <div class="card-body">
            <p><strong>Nombre de Usuario:</strong> {{ $usuario->username }}</p>
            <p><strong>Correo Electrónico:</strong> {{ $usuario->email }}</p>
            <p><strong>Nombre:</strong> {{ $usuario->nombre }}</p>
            <p><strong>Apellido:</strong> {{ $usuario->apellido }}</p>
            <p><strong>Nivel:</strong> {{ $usuario->nivel->nivel }}</p>
            <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </div>
@endsection
