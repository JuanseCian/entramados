@extends('layouts.app')

@section('content')
<div class="container mt-4 intervencion-create-page">

    <div class="custom-header intervencion-create-header">
        <div class="intervencion-create-header-left">
            <span class="intervencion-create-icon"><i class="fa-solid fa-diagram-project"></i></span>
            <div>
                <h2 class="m-0">Nueva Intervención</h2>
                <p class="intervencion-create-subtitle mb-0">
                    Legajo Nº {{ $legajo->numero }} — {{ $legajo->apellido }}, {{ $legajo->nombre }}
                </p>
            </div>
        </div>
        <a href="{{ route('legajo.edit', $legajo->id) }}" class="btn btn-outline-light btn-sm">
            <i class="fa-solid fa-arrow-left"></i> Volver al legajo
        </a>
    </div>

    <div class="card p-4 transparent-card">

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

            <div class="form-section-title">
                <i class="fa-solid fa-circle-info"></i> Datos de la intervención
            </div>

            <div class="form-section-body">
                <div class="row g-3">

                    {{-- FECHA --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fecha de la intervención</label>
                        <input type="date"
                               name="fecha"
                               class="form-control"
                               required
                               value="{{ old('fecha') }}">
                    </div>

                    {{-- DERIVACIÓN --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Derivación</label>
                        <select name="derivacion_id" class="form-control" required>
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
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Problemática</label>
                        <select name="problematica_id" id="problematica_id" class="form-control" required>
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
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Sub-problemática</label>
                        <select name="sub_problematica_id" id="sub_problematica_id" class="form-control">
                            <option value="">Seleccione una sub-problemática</option>
                        </select>
                    </div>

                    {{-- TIPO --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tipo de intervención</label>
                        <select name="tipo_intervencion_id" class="form-control" required>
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
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion"
                                  class="form-control"
                                  rows="4"
                                  required>{{ old('descripcion') }}</textarea>
                    </div>

                </div>
            </div>

            <div class="form-section-title">
                <i class="fa-solid fa-paperclip"></i> Archivos adjuntos
            </div>

            <div class="form-section-body">
                <div class="mb-1">
                    <label class="form-label">Adjuntar archivos (PDF / JPG / PNG)</label>
                    <input type="file"
                           name="archivos[]"
                           class="form-control"
                           accept="application/pdf,image/jpeg,image/png"
                           multiple>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Crear intervención
                </button>

                <a href="{{ route('legajo.edit', $legajo->id) }}" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-xmark me-1"></i> Cancelar
                </a>
            </div>

        </form>
    </div>
</div>

<style>
.intervencion-create-page .custom-header {
    height: auto;
    width: 100%;
    margin: 0 0 1rem;
    padding: 1rem 1.5rem;
    border-radius: var(--radius-lg, 14px) !important;
}

.intervencion-create-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    flex-wrap: wrap;
}

.intervencion-create-header-left {
    display: flex;
    align-items: center;
    gap: .9rem;
}

.intervencion-create-icon {
    width: 46px;
    height: 46px;
    border-radius: 50%;
    background: rgba(255,255,255,.15);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
    flex-shrink: 0;
}

.intervencion-create-page h2 {
    color: #fff;
    font-size: 1.3rem;
}

.intervencion-create-subtitle {
    color: rgba(255,255,255,.85);
    font-size: .85rem;
    font-weight: 500;
}

.intervencion-create-page .form-section-title {
    display: flex;
    align-items: center;
    gap: .55rem;
    font-size: .8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .05em;
    color: var(--brand-700, #1c4b5e);
    margin: 1.75rem 0 .9rem;
    padding-bottom: .6rem;
    border-bottom: 2px solid var(--brand-100, #e7f1f5);
}

.intervencion-create-page .form-section-title:first-of-type {
    margin-top: .25rem;
}

.intervencion-create-page .form-section-body {
    background-color: #fff;
    border: 1px solid var(--border-soft, #e4eaf0);
    border-radius: var(--radius-lg, 14px);
    box-shadow: var(--shadow-xs, 0 1px 2px rgba(15,35,45,.06));
    padding: 1.5rem 1.5rem .75rem;
    margin-bottom: 1.25rem;
}

.intervencion-create-page .form-actions {
    display: flex;
    gap: .75rem;
    margin-top: .5rem;
}

.intervencion-create-page .form-actions .btn {
    flex: 1;
}

@media (max-width: 575.98px) {
    .intervencion-create-page .form-actions {
        flex-direction: column;
    }
}
</style>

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
