@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="custom-header">
        <h2>Nueva Intervención</h2>
    </div>

    <div class="card p-4 transparent-card shadow-sm rounded-4">

        <p>
            <strong>Legajo:</strong>
            {{ $legajo->numero }} - {{ $legajo->apellido }}, {{ $legajo->nombre }}
        </p>

        {{-- ERRORES --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('intervencion.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="legajo_id" value="{{ $legajo->id }}">

            {{-- FECHA --}}
            <div class="mb-3">
                <label class="form-label">Fecha de la intervención</label>
                <input type="date"
                       name="fecha"
                       class="form-control rounded-3 shadow-sm"
                       required
                       value="{{ old('fecha') }}">
            </div>

            {{-- DERIVACIÓN --}}
            <div class="mb-3">
                <label class="form-label">Derivación</label>
                <select name="derivacion_id" class="form-select rounded-3 shadow-sm" required>
                    <option value="">Seleccione una derivación</option>
                    @foreach ($derivaciones as $derivacion)
                        <option value="{{ $derivacion->id }}"
                            {{ old('derivacion_id') == $derivacion->id ? 'selected' : '' }}>
                            {{ $derivacion->descripcion }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- PROBLEMÁTICA --}}
            <div class="mb-3">
                <label class="form-label">Problemática</label>
                <select name="problematica_id" id="problematica_id" class="form-select rounded-3 shadow-sm" required>
                <option value="">Seleccione una problemática</option>
                    @foreach ($problematicas as $problematica)
                        <option value="{{ $problematica->id }}"
                            {{ old('problematica_id') == $problematica->id ? 'selected' : '' }}>
                            {{ $problematica->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- SUB PROBLEMÁTICA --}}
            <div class="mb-3">
                <label class="form-label">Sub-problemática</label>
                <select name="sub_problematica_id" id="sub_problematica_id" class="form-select rounded-3 shadow-sm">
                    <option value="">Seleccione una sub-problemática</option>
                </select>
            </div>

            {{-- TIPO --}}
            <div class="mb-3">
                <label class="form-label">Tipo de intervención</label>
                <select name="tipo_intervencion_id" class="form-select rounded-3 shadow-sm" required>
                    <option value="">Seleccione un tipo</option>
                    @foreach ($tiposIntervencion as $tipo)
                        <option value="{{ $tipo->id }}"
                            {{ old('tipo_intervencion_id') == $tipo->id ? 'selected' : '' }}>
                            {{ $tipo->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- DESCRIPCIÓN --}}
            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion"
                          class="form-control rounded-3 shadow-sm"
                          rows="4"
                          required>{{ old('descripcion') }}</textarea>
            </div>

            {{-- ARCHIVOS --}}
            <div class="mb-3">
                <label class="form-label">Adjuntar archivos (PDF / JPG / PNG)</label>
                <input type="file"
                       name="archivos[]"
                       class="form-control rounded-3 shadow-sm"
                       accept="application/pdf,image/jpeg,image/png"
                       multiple>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Crear intervención
            </button>

            <a href="{{ route('legajo.edit', $legajo->id) }}"
               class="btn btn-secondary w-100 mt-2">
                Volver al legajo
            </a>

        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const selectProblematica = document.getElementById('problematica_id');
    const selectSub = document.getElementById('sub_problematica_id');

    if (selectProblematica && selectSub) {
        selectProblematica.addEventListener('change', function () {
            const id = this.value;
            selectSub.innerHTML = '<option value="">Cargando...</option>';

            if (!id) {
                selectSub.innerHTML = '<option value="">Seleccione una sub-problemática</option>';
                return;
            }

            fetch(`/get-sub-problematicas/${id}`)
                .then(res => res.ok ? res.json() : [])
                .then(data => {
                    selectSub.innerHTML = '<option value="">Seleccione una sub-problemática</option>';
                    data.forEach(s => {
                        selectSub.innerHTML += `<option value="${s.id}">${s.nombre}</option>`;
                    });
                })
                .catch(() => {
                    selectSub.innerHTML = '<option value="">Error al cargar</option>';
                });
        });
    }

});
</script>

@endsection
