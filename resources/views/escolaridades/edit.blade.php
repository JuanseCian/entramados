@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">

        <div class="card-header custom-header">
            <h3 class="mb-0">Editar Escolaridad</h3>
        </div>

        <div class="card-body p-4">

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

                <div class="position-relative mt-3 mb-4 p-4 borde">
                    <div class="position-absolute" style="top: -15px; left: 20px; background-color: var(--brand-700); color: white; padding: 2px 15px; border-radius: 5px; font-weight: 500;">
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

                <div class="mt-4 d-grid gap-2">
                    <button type="submit" class="btn btn-primary py-2">
                        Actualizar
                    </button>
                    <a href="{{ route('legajo.edit', $escolaridad->legajo_id) }}" class="btn btn-secondary py-2">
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