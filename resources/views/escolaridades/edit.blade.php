@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-lg" style="border-radius: 15px; overflow: hidden; border: none;">
        
        <div class="card-header text-white" style="background-color: #2c5e6d; padding: 15px 25px;">
            <h3 class="mb-0" style="font-size: 1.5rem;">Editar Escolaridad</h3>
        </div>

        <div class="card-body p-4" style="background-color: rgba(255, 255, 255, 0.9);">
            
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('escolaridades.update', $escolaridad->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="position-relative mt-3 mb-4 p-4" style="border: 1px solid #2c5e6d; border-radius: 10px;">
                    <div class="position-absolute" style="top: -15px; left: 20px; background-color: #2c5e6d; color: white; padding: 2px 15px; border-radius: 5px; font-weight: 500;">
                        Información escolar
                    </div>

                    <div class="row">
                        <div class="form-group col-md-12 mb-3">
                            <label class="font-weight-bold" for="concurre">¿Concurre a una institución educativa?</label>
                            <select name="concurre" id="concurre" class="form-control" required>
                                <option value="1" {{ old('concurre', $escolaridad->concurre) == 1 ? 'selected' : '' }}>Sí</option>
                                <option value="0" {{ old('concurre', $escolaridad->concurre) == 0 ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                    </div>

                    <div id="camposEscolaridad" class="row" style="{{ old('concurre', $escolaridad->concurre) == 1 ? '' : 'display:none;' }}">
                        
                        <div class="form-group col-md-6 mb-3">
                            <label class="font-weight-bold" for="institucion">Institución:</label>
                            <input type="text" name="institucion" id="institucion" class="form-control" value="{{ old('institucion', $escolaridad->institucion) }}">
                        </div>

                        <div class="form-group col-md-6 mb-3">
                            <label class="font-weight-bold" for="nivel">Nivel:</label>
                            <select name="nivel" id="nivel" class="form-control">
                                <option value="">Seleccione</option>
                                <option value="Primario" {{ old('nivel', $escolaridad->nivel) == 'Primario' ? 'selected' : '' }}>Primario</option>
                                <option value="Secundario" {{ old('nivel', $escolaridad->nivel) == 'Secundario' ? 'selected' : '' }}>Secundario</option>
                                <option value="Secundario Técnico" {{ old('nivel', $escolaridad->nivel) == 'Secundario Técnico' ? 'selected' : '' }}>Secundario Técnico</option>
                            </select>
                        </div>

                        <div class="form-group col-md-4 mb-3">
                            <label class="font-weight-bold" for="anio">Año:</label>
                            <input type="text" name="anio" id="anio" class="form-control" value="{{ old('anio', $escolaridad->anio) }}">
                        </div>

                        <div class="form-group col-md-8 mb-3">
                            <label class="font-weight-bold" for="direccion_institucion">Dirección de la institución:</label>
                            <input type="text" name="direccion_institucion" id="direccion_institucion" class="form-control" value="{{ old('direccion_institucion', $escolaridad->direccion_institucion) }}">
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary btn-block mb-2 py-2" style="font-weight: bold; font-size: 1.1rem;">
                        Actualizar
                    </button>
                    <a href="{{ route('legajo.edit', $escolaridad->legajo_id) }}" class="btn btn-secondary btn-block py-2" style="background-color: #6c757d; border: none;">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const selectConcurre = document.getElementById("concurre");
    const campos = document.getElementById("camposEscolaridad");

    function toggleCampos() {
        if (selectConcurre.value === "1") {
            campos.style.display = "flex"; // Usamos flex para mantener la grilla de Bootstrap
        } else {
            campos.style.display = "none";
        }
    }

    selectConcurre.addEventListener("change", toggleCampos);
});
</script>
@endsection