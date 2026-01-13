
@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="container mt-4"> 
            <div class="card" style="width: 100%;"> 
            <div class="headerlegajo">
                    Lista de legajos borrados
                </div>
                <div class="table-responsive text-center">
                <table class="table table-striped table-bordered">
                    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>DNI</th>
            <th>Fecha de Ingreso</th>
            <th>Motivo de Ingreso</th>
            <th>Problemática</th>
            <th>Acciones</th>
            <th>Borrado por</th>
        </tr>
    </thead>
                        <tbody>
                            @foreach($legajos as $legajo)
                                <tr>
                                    <td>{{ $legajo->id }}</td>
                                    <td>{{ $legajo->nombre }}</td>
                                    <td>{{ $legajo->apellido }}</td>
                                    <td>{{ $legajo->dni }}</td>
                                    <td>{{ $legajo->fecha_ingreso }}</td>
                                    <td>{{ $legajo->motivo_ingreso }}</td>
                                    
                                    <td>{{ $legajo->id_problematica }}</td>
                                    

                                    <td>
                                        <a href="{{ route('legajo.edit', $legajo->id) }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-pen-to-square"></i></a>
                                        <form action="{{ route('legajo.destroy', $legajo->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
