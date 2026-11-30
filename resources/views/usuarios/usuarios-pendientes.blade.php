
@extends('layouts.adminapp') 

 

 

@section('content') 

 

<!--  Panel de Administrador - Usuarios pendientes de aprobacion -->                  

 

 <!-- contenido --> 

 

         

 <div class="content"> 

        <div class="container mt-4"> 

            <div class="card"> 

                <div class="card-header custom-header"> 

                    Usuarios pendientes de aprobación 

                </div> 

                <div class="card-body custom-table"> 
                @if ($usuariosPendientes->isEmpty())
                    <p>No hay usuarios pendientes de aprobación.</p>
                @else
                    <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Username</th>
                                <th>Correo Electrónico</th>
                                <th>Nombre Completo</th>
                                <th>Nivel</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($usuariosPendientes as $usuario)
                                <tr>
                                    <td>{{ $usuario->username }}</td>
                                    <td>{{ $usuario->correo }}</td>
                                    <td>{{ $usuario->nombre_completo }}</td>
                                    <td>
                                        <form action="{{ route('aprobar.usuario', ['id' => $usuario->id]) }}" method="POST">
                                            @csrf
                                            <div class="form-group">
                                                <select class="form-control" name="nivel_id">
                                                    @foreach ($nivel as $nivel)
                                                        <option value="{{ $nivel->id }}">{{ $nivel->nivel }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <button type="submit" class="btn btn-success">Aprobar</button>
                                        </form>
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


@section