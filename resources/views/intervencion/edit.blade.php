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

        {{-- Errores --}}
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


            {{-- Fecha --}}
            <div class="mb-3">
                <label for="fecha" class="form-label">Fecha de la intervención</label>
                <input type="date"
                    name="fecha"
                    id="fecha"
                    class="form-control rounded-3 shadow-sm"
                    required
                    value="{{ old('fecha', $intervencion->fecha) }}">
            </div>

            {{-- Derivación --}}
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

            {{-- Problemática --}}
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

            {{-- Sub problematica --}}
            <div class="mb-3">
                <label for="sub_problematica_id" class="form-label">Sub problemática</label>
                <select name="sub_problematica_id" id="sub_problematica_id" class="form-select rounded-3 shadow-sm">
                    <option value="">Sin sub problemática</option>
                    @foreach($subProblematicas as $sub)
                        <option value="{{ $sub->id }}"
                            {{ $sub->id == old('sub_problematica_id', $intervencion->sub_problematica_id) ? 'selected' : '' }}>
                            {{ $sub->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tipo de intervención --}}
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


            {{-- Descripción --}}
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea name="descripcion"
                          id="descripcion"
                          rows="4"
                          class="form-control rounded-3 shadow-sm"
                          required>{{ old('descripcion', $intervencion->descripcion) }}</textarea>
            </div>

            {{-- Botones --}}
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


@endsection
