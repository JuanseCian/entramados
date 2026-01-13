@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <div class="custom-header">
        <h2 id="titulolegajo">Editar CUD</h2>
    </div>

    <div class="card p-4 transparent-card" id="contenedorlegajo">
        <br>

        <div class="section1">
            <h2 class="titulosection1">Información de CUD</h2>
        </div>   
        <div class="borde">
            <br>

            @if (session('success'))
                <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: '{{ session('success') }}',
                        confirmButtonText: 'Aceptar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Cierra la pestaña al hacer clic en "Aceptar"
                            window.open('', '_self').close();
                        }
                    });
                </script>
            @endif

            <form action="{{ route('cud.update', $cud->id) }}" method="POST">
                @csrf
                @method('PUT') <!-- Asegúrate de incluir esta línea -->
               
                <div class="col-md-12 mb-3">
                    <label for="numero_cud">Número CUD:</label>
                    <input type="text" class="form-control" name="numero_cud" value="{{ $cud->numero_cud }}" required>
                </div>

                <div class="container">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="vigencia">Vigencia:</label>
                            <input type="date" class="form-control" name="vigencia" value="{{ $cud->vigencia }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="vencimiento">Vencimiento:</label>
                            <input type="date" class="form-control" name="vencimiento" value="{{ $cud->vencimiento }}" required>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 mb-3">
                    <label for="provincia">Provincia:</label>
                    <select id="provincia" name="provincia" class="form-control" required>
                        <option value="" disabled>Seleccione su provincia</option>
                        <option value="Buenos Aires" {{ $cud->provincia == 'Buenos Aires' ? 'selected' : '' }}>Buenos Aires</option>
                        <option value="Catamarca" {{ $cud->provincia == 'Catamarca' ? 'selected' : '' }}>Catamarca</option>
                        <option value="Chaco" {{ $cud->provincia == 'Chaco' ? 'selected' : '' }}>Chaco</option>
                        <option value="Chubut" {{ $cud->provincia == 'Chubut' ? 'selected' : '' }}>Chubut</option>
                        <option value="Córdoba" {{ $cud->provincia == 'Córdoba' ? 'selected' : '' }}>Córdoba</option>
                        <option value="Corrientes" {{ $cud->provincia == 'Corrientes' ? 'selected' : '' }}>Corrientes</option>
                        <option value="Entre Ríos" {{ $cud->provincia == 'Entre Ríos' ? 'selected' : '' }}>Entre Ríos</option>
                        <option value="Formosa" {{ $cud->provincia == 'Formosa' ? 'selected' : '' }}>Formosa</option>
                        <option value="Jujuy" {{ $cud->provincia == 'Jujuy' ? 'selected' : '' }}>Jujuy</option>
                        <option value="La Pampa" {{ $cud->provincia == 'La Pampa' ? 'selected' : '' }}>La Pampa</option>
                        <option value="La Rioja" {{ $cud->provincia == 'La Rioja' ? 'selected' : '' }}>La Rioja</option>
                        <option value="Mendoza" {{ $cud->provincia == 'Mendoza' ? 'selected' : '' }}>Mendoza</option>
                        <option value="Misiones" {{ $cud->provincia == 'Misiones' ? 'selected' : '' }}>Misiones</option>
                        <option value="Neuquén" {{ $cud->provincia == 'Neuquén' ? 'selected' : '' }}>Neuquén</option>
                        <option value="Río Negro" {{ $cud->provincia == 'Río Negro' ? 'selected' : '' }}>Río Negro</option>
                        <option value="Salta" {{ $cud->provincia == 'Salta' ? 'selected' : '' }}>Salta</option>
                        <option value="San Juan" {{ $cud->provincia == 'San Juan' ? 'selected' : '' }}>San Juan</option>
                        <option value="San Luis" {{ $cud->provincia == 'San Luis' ? 'selected' : '' }}>San Luis</option>
                        <option value="Santa Cruz" {{ $cud->provincia == 'Santa Cruz' ? 'selected' : '' }}>Santa Cruz</option>
                        <option value="Santa Fe" {{ $cud->provincia == 'Santa Fe' ? 'selected' : '' }}>Santa Fe</option>
                        <option value="Santiago del Estero" {{ $cud->provincia == 'Santiago del Estero' ? 'selected' : '' }}>Santiago del Estero</option>
                        <option value="Tierra del Fuego" {{ $cud->provincia == 'Tierra del Fuego' ? 'selected' : '' }}>Tierra del Fuego</option>
                        <option value="Tucumán" {{ $cud->provincia == 'Tucumán' ? 'selected' : '' }}>Tucumán</option>
                    </select>
                </div>
                
                <div class="col-md-12 mb-3">
                    <label for="observaciones">Observaciones:</label>
                    <textarea class="form-control" name="observaciones">{{ $cud->observaciones }}</textarea>
                </div>

                <button type="submit" style="margin-bottom: 15px;" id="botonlegajo" class="btn btn-primary">Actualizar</button>
                <a href="#" class="btn btn-secondary" onclick="cerrarPestana()">Cerrar</a>
            </form>
        </div>
    </div>
</div>

<script>
    function cerrarPestana() {
        window.open('', '_self').close();
    }
</script>

@endsection
