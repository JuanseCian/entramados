@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="card p-4 shadow-sm rounded-4">
        <h3 class="mb-3">
            Editar intervención
        </h3>

        <p class="text-muted">
            Legajo Nº {{ $legajo->numero }} — {{ $legajo->apellido }}, {{ $legajo->nombre }}
        </p>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('intervenciones.update', $intervencion->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="fecha" class="form-label">Fecha de la intervención</label>
                <input type="date"
                    name="fecha"
                    id="fecha"
                    class="form-control rounded-3 shadow-sm"
                    required
                    value="{{ old('fecha', $intervencion->fecha) }}">
            </div>

            <div class="mb-3">
                <label for="derivacion_id" class="form-label">Derivación</label>
                <select name="derivacion_id" id="derivacion_id" class="form-select rounded-3 shadow-sm" required>
                    @foreach($derivaciones as $derivacion)
                        <option value="{{ $derivacion->id }}"
                            {{ $derivacion->id == old('derivacion_id', $intervencion->derivacion_id) ? 'selected' : '' }}>
                            {{ $derivacion->descripcion }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="problematica_id" class="form-label">Problemática</label>
                <select name="problematica_id" id="problematica_id" class="form-select rounded-3 shadow-sm" required>
                    @foreach($problematicas as $problematica)
                        <option value="{{ $problematica->id }}"
                            {{ $problematica->id == old('problematica_id', $intervencion->problematica_id) ? 'selected' : '' }}>
                            {{ $problematica->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="sub_problematica_id" class="form-label">Sub problemática</label>
                <select name="sub_problematica_id" id="sub_problematica_id" class="form-select rounded-3 shadow-sm">
                    <option value="">Cargando sub-problemáticas...</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="tipo_intervencion_id" class="form-label">
                    Tipo de Intervención
                </label>

                <select 
                    name="tipo_intervencion_id" 
                    id="tipo_intervencion_id" 
                    class="form-select rounded-3 shadow-sm"
                >
                    <option value="">Sin tipo de intervención</option>

                    @foreach($tiposIntervencion as $tipo)
                        <option value="{{ $tipo->id }}"
                            {{ (int) old('tipo_intervencion_id', $intervencion->tipo_intervencion_id) === $tipo->id ? 'selected' : '' }}>
                            {{ $tipo->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea name="descripcion"
                        id="descripcion"
                        rows="4"
                        class="form-control rounded-3 shadow-sm"
                        required>{{ old('descripcion', $intervencion->descripcion) }}</textarea>
            </div>

            {{-- ✅ IMÁGENES --}}
            @if(isset($imagenes) && $imagenes->count())
            <div class="mb-3">
                <label class="form-label">Imágenes de la intervención</label>

                <div class="row g-3">
                    @foreach($imagenes as $img)
                        <div class="col-md-3">
                            <div class="border rounded-3 p-2 text-center">

                                <img src="{{ asset($img) }}"
                                     class="img-fluid rounded mb-2"
                                     style="height:120px; object-fit:cover; width:100%;">

                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ asset($img) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-secondary">
                                        👁
                                    </a>

                                    <a href="{{ route('imagen.descargar', ['ruta' => $img]) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        ⬇
                                    </a>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">
                    Actualizar intervención
                </button>

                <a href="{{ route('legajo.edit', $legajo->id) }}"
                class="btn btn-secondary w-100">
                    Cancelar
                </a>
            </div>

        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const selectProblematica = document.getElementById('problematica_id');
    const selectSub = document.getElementById('sub_problematica_id');
    const subSeleccionada = "{{ old('sub_problematica_id', $intervencion->sub_problematica_id) }}";

    function cargarSub(problemId, selectedId = null) {
        if (!problemId) {
            selectSub.innerHTML = '<option value="">Seleccione una Sub Problemática</option>';
            return;
        }

        fetch(`/get-sub-problematicas/${problemId}`)
            .then(res => res.ok ? res.json() : [])
            .then(data => {
                selectSub.innerHTML = '<option value="">Seleccione una Sub Problemática</option>';
                data.forEach(s => {
                    const opt = document.createElement('option');
                    opt.value = s.id;
                    opt.textContent = s.nombre;
                    if (selectedId && s.id == selectedId) {
                        opt.selected = true;
                    }
                    selectSub.appendChild(opt);
                });
            })
            .catch(() => {
                selectSub.innerHTML = '<option value="">Error al cargar</option>';
            });
    }

    if (selectProblematica && selectSub) {
        cargarSub(selectProblematica.value, subSeleccionada);

        selectProblematica.addEventListener('change', function () {
            cargarSub(this.value, null);
        });
    }

});
</script>

@endsection