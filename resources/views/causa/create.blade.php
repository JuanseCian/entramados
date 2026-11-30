@extends('layouts.app')

@section('content')
<div class="container mt-4 causa-create-page">

    <div class="custom-header causa-create-header">
        <div class="causa-create-header-left">
            <span class="causa-create-icon"><i class="fa-solid fa-scale-balanced"></i></span>
            <div>
                <h2 class="m-0">Nueva Causa Penal</h2>
                <p class="causa-create-subtitle mb-0">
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

        <form action="{{ route('causa.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="legajo_id" value="{{ $legajo->id }}">

            <div class="form-section-title">
                <i class="fa-solid fa-circle-info"></i> Datos de la causa
            </div>

            <div class="form-section-body">
                <div class="row g-3">

                    {{-- FECHA --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fecha de la Causa</label>
                        <input type="date"
                               name="fecha"
                               class="form-control"
                               required
                               value="{{ old('fecha') }}">
                    </div>

                    {{-- IPP --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Número IPP</label>
                        <input type="text"
                               name="ipp"
                               class="form-control"
                               required
                               placeholder="Ej: IPP-123/2025"
                               value="{{ old('ipp') }}">
                    </div>

                    {{-- TIPO --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Causa</label>
                        <select name="tipo_causa_id" class="form-control" required>
                            <option value="">Seleccione una causa</option>
                            @foreach ($Causa as $causa)
                                <option value="{{ $causa->id }}"
                                    {{ old('tipo_causa_id') == $causa->id ? 'selected' : '' }}>
                                    {{ $causa->nombre }}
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

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Guardar causa
                </button>

                <a href="{{ route('legajo.edit', $legajo->id) }}" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-xmark me-1"></i> Cancelar
                </a>
            </div>

        </form>
    </div>
</div>

<style>
.causa-create-page .custom-header {
    height: auto;
    width: 100%;
    margin: 0 0 1rem;
    padding: 1rem 1.5rem;
    border-radius: var(--radius-lg, 14px) !important;
}

.causa-create-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    flex-wrap: wrap;
}

.causa-create-header-left {
    display: flex;
    align-items: center;
    gap: .9rem;
}

.causa-create-icon {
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

.causa-create-page h2 {
    color: #fff;
    font-size: 1.3rem;
}

.causa-create-subtitle {
    color: rgba(255,255,255,.85);
    font-size: .85rem;
    font-weight: 500;
}

.causa-create-page .form-section-title {
    display: flex;
    align-items: center;
    gap: .55rem;
    font-size: .8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .05em;
    color: var(--brand-700, #1c4b5e);
    margin: .25rem 0 .9rem;
    padding-bottom: .6rem;
    border-bottom: 2px solid var(--brand-100, #e7f1f5);
}

.causa-create-page .form-section-body {
    background-color: #fff;
    border: 1px solid var(--border-soft, #e4eaf0);
    border-radius: var(--radius-lg, 14px);
    box-shadow: var(--shadow-xs, 0 1px 2px rgba(15,35,45,.06));
    padding: 1.5rem 1.5rem .75rem;
    margin-bottom: 1.25rem;
}

.causa-create-page .form-actions {
    display: flex;
    gap: .75rem;
    margin-top: .5rem;
}

.causa-create-page .form-actions .btn {
    flex: 1;
}

@media (max-width: 575.98px) {
    .causa-create-page .form-actions {
        flex-direction: column;
    }
}
</style>

@endsection
