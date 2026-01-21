@extends('layouts.adminapp')

@section('content')
<div class="content"> 

<div class="container mt-4"> 

    <div class="card"> 
        <div class="card-header custom-header">
            Barrios
        </div>
        <div class="card-body custom-table">

      

        @if (session('success'))
            <div class="alert alert-success mt-2">
                {{ session('success') }}
            </div>
        @endif


        <div class="table-responsive text-center">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Localidad</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($barrios as $barrio)
                        <tr>
                            <td>{{ $barrio->id }}</td>
                            <td>{{ $barrio->nombre }}</td>
                            <td>{{ $barrio->localidad->nombre }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Modal de Confirmación -->
        <div class="modal fade" id="deleteModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirmar Eliminación</h5>
                        <button type="button" class="modalclose" data-bs-dismiss="modal">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="deleteForm" method="POST">
                            @csrf
                            @method('DELETE')
                            <p>¿Por qué quieres eliminar este barrio?</p>
                            <div class="mb-3">
                                <textarea class="form-control" name="motivo" rows="3" required></textarea>
                            </div>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-danger">Aceptar y Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        </div>
    </div>
</div>


@endsection
