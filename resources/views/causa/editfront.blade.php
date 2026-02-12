@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="custom-header">
        <h2>Editar Causa</h2>
    </div>

    <div class="card p-4 transparent-card">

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

        <form action="{{ route('causas.updatefront', [$legajo->id, $causa->id]) }}"
              method="POST">
            @csrf
            @method('PUT')

            {{-- FECHA --}}
            <div class="mb-3">
                <label class="form-label">Fecha de la Causa</label>
                <input type="date"
                       name="fecha"
                       class="form-control"
                       required
                       value="{{ old('fecha', $causa->pivot->fecha) }}">
            </div>

            {{-- IPP --}}
            <div class="mb-3">
                <label class="form-label">Número IPP</label>
                <input type="text"
                       name="ipp"
                       class="form-control"
                       required
                       placeholder="Ej: IPP-123/2025"
                       value="{{ old('ipp', $causa->pivot->IPP) }}">
            </div>

            {{-- TIPO DE CAUSA --}}
            <div class="mb-3">
                <label class="form-label">Causa</label>
                <select name="tipo_causa_id" class="form-select" required>
                    <option value="">Seleccione una causa</option>
                    @foreach ($Causa as $c)
                        <option value="{{ $c->id }}"
                            {{ $c->id == $causa->id ? 'selected' : '' }}>
                            {{ $c->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>


            {{-- DESCRIPCIÓN --}}
            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion"
                          class="form-control"
                          rows="4"
                          required>{{ old('descripcion', $causa->pivot->descripcion) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Actualizar causa
            </button>

            <a href="{{ route('legajo.edit', $legajo->id) }}"
               class="btn btn-secondary w-100 mt-2">
                Volver al legajo
            </a>

        </form>
    </div>
</div>

@endsection
