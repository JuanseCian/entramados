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
                    <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
                    <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="fecha_ingreso" class="form-label">Fecha de ingreso</label>
                    <input type="date" class="form-control" id="fecha_ingreso" name="fecha_ingreso" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="dni" class="form-label">DNI</label>
                    <input type="number" class="form-control" id="dni" name="dni">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="codigo_postal" class="form-label">Código postal</label>
                    <input type="text" class="form-control" id="codigo_postal" name="codigo_postal" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="provincia" class="form-label">Provincia</label>
                    <select id="provincia" class="form-select">
                        <option selected>Elija...</option>
                        <option value="Córdoba">Córdoba</option>
                        <option value="Buenos Aires">Buenos Aires</option>
                        <option value="Santa Fe">Santa Fe</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="id_problematicas">ID Problemáticas</label>
                    <input type="number" class="form-control" id="id_problematicas" name="id_problematicas" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="id_sub">ID Sub</label>
                    <input type="number" class="form-control" id="id_sub" name="id_sub" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="cud">CUD</label>
                    <input type="checkbox" class="form-control" id="cud" name="cud" value="1" required>
                </div>

                <div class="col-md-12 mb-3">
                    <label for="comentarios" class="form-label">Motivo de ingreso</label>
                    <textarea class="form-control" rows="5" id="comentarios" name="comentarios"></textarea>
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
