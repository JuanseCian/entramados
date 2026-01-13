@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="container mt-4"> 
            <div class="card" style="width: 100%;"> 
                <div class="headerlegajo">
                    Resultados de la Búsqueda
                </div>

                @if($results->isEmpty())
                    <div style="margin: 20px;"class="text-center">
                        <p>No se encontraron resultados.</p>
                    </div>
                @else
                    <div class="table-responsive text-center">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Número de Legajo</th>
                                    <th>DNI</th>
                                    <th>Nombre</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($results as $legajo)
                                    <tr>
                                        <td>{{ $legajo->numero }}</td>
                                        <td>{{ $legajo->dni }}</td>
                                        <td>{{ $legajo->nombre }}</td>
                                        <td>
                                        <a href="{{ route('legajo.edit', $legajo->id) }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-pen-to-square"></i></a>
                                        <form action="{{ route('legajo.destroy', $legajo->id) }}" method="POST" style="display:inline;">
                                            @csrf              
                                                                  </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
