@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card p-4">
        <h2 class="text-primary">Crear Legajo</h2>

        <form action="{{ route('legajo.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6 mb-3">
                    <label for="nombre_del_menor" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre_del_menor" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="apellido" class="form-label">Apellido</label>
                    <input type="text" class="form-control" id="apellido">
                </div>

                <div class="col-md-12 mb-3">
                    <label for="dirreccion" class="form-label">Dirección</label>
                    <input type="text" class="form-control" id="dirreccion" placeholder="Coloque su dirección" name="dirreccion" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="telefono" class="form-label">Telefono</label>
                    <input type="number" class="form-control" id="telefono" name="telefono" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="dni" class="form-label">DNI</label>
                    <input type="number" class="form-control" id="dni" name="dni">
                </div>
          

                <div class="col-md-6 mb-3">
                    <label for="id_provincia" class="form-label">Provincia</label>
                    <select id="id_provincia" class="form-select">
                        <option selected>Elija...</option>
                        <option value="Córdoba">Córdoba</option>
                        <option value="Buenos Aires">Buenos Aires</option>
                        <option value="Santa Fe">Santa Fe</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="id_localidad" class="form-label">Localidad</label>
                    <select id="id_localidad" class="form-select">
                        <option selected>Elija...</option>
                        <option value="Córdoba">Córdoba</option>
                        <option value="Buenos Aires">Buenos Aires</option>
                        <option value="Santa Fe">Santa Fe</option>
                    </select>
                </div>

                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">Guardar Legajo</button>
                </div>
                   

            </div>
        </form>

        <br>
        <br>

    </div>
</div>
<br>
<br>

@endsection
