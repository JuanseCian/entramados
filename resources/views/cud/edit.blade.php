@extends('layouts.app')

@php
    use Illuminate\Support\Str;

    // Buscar legajo asociado al CUD
    $legajo = \App\Models\Legajo::where('id_cud', $cud->id)->first();
    $archivo = null;

    if ($legajo) {
        $carpeta = public_path('archivos/legajo_' . $legajo->id);
        $archivo = collect(glob($carpeta.'/cud.*'))->first();
    }
@endphp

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

            {{-- MENSAJE ÉXITO --}}
            @if (session('success'))
                <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: '{{ session('success') }}',
                        confirmButtonText: 'Aceptar'
                    }).then(() => {
                        window.open('', '_self').close();
                    });
                </script>
            @endif

            <form action="{{ route('cud.update', $cud->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- ARCHIVO ACTUAL --}}
                @if($archivo)
                    <div class="mb-4">
                        <label class="fw-semibold">Archivo CUD actual:</label>

                        <div class="d-flex align-items-center gap-3 mt-2">

                            {{-- PREVIEW --}}
                            @if(Str::endsWith($archivo, ['jpg','jpeg','png','webp']))
                                <img src="{{ asset('archivos/legajo_'.$legajo->id.'/'.basename($archivo)) }}"
                                     class="img-thumbnail"
                                     style="max-width:180px">
                            @else
                                <div class="bg-danger-subtle text-danger rounded-3 d-flex align-items-center justify-content-center"
                                     style="width:60px;height:60px;">
                                    <i class="bi bi-file-earmark-pdf fs-3"></i>
                                </div>
                            @endif

                            {{-- BOTONES --}}
                            <div class="d-flex gap-2">
                                <a href="{{ asset('archivos/legajo_'.$legajo->id.'/'.basename($archivo)) }}"
                                   target="_blank"
                                   class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-eye"></i> Ver
                                </a>

                                <a href="{{ route('cud.descargar', $cud->id) }}"
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-download"></i> Descargar
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- SUBIR / REEMPLAZAR ARCHIVO --}}
                <div class="col-md-12 mb-3">
                    <label>Subir archivo CUD (imagen o PDF):</label>
                    <input type="file"
                           class="form-control"
                           name="archivo_cud"
                           accept=".pdf,.jpg,.jpeg,.png,.webp">
                    <small class="text-muted">
                        Si sube un archivo nuevo, reemplazará el actual.
                    </small>
                </div>

                {{-- NÚMERO --}}
                <div class="col-md-12 mb-3">
                    <label>Número CUD:</label>
                    <input type="text"
                           class="form-control"
                           name="numero_cud"
                           value="{{ $cud->numero_cud }}"
                           required>
                </div>

                {{-- FECHAS --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Vigencia:</label>
                        <input type="date"
                               class="form-control"
                               name="vigencia"
                               value="{{ $cud->vigencia }}"
                               required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Vencimiento:</label>
                        <input type="date"
                               class="form-control"
                               name="vencimiento"
                               value="{{ $cud->vencimiento }}"
                               required>
                    </div>
                </div>

                {{-- PROVINCIA --}}
                <div class="col-md-12 mb-3">
                    <label>Provincia:</label>
                    <select name="provincia" class="form-control" required>
                        <option value="" disabled>Seleccione su provincia</option>
                        @foreach([
                            'Buenos Aires','Catamarca','Chaco','Chubut','Córdoba',
                            'Corrientes','Entre Ríos','Formosa','Jujuy','La Pampa',
                            'La Rioja','Mendoza','Misiones','Neuquén','Río Negro',
                            'Salta','San Juan','San Luis','Santa Cruz','Santa Fe',
                            'Santiago del Estero','Tierra del Fuego','Tucumán'
                        ] as $prov)
                            <option value="{{ $prov }}"
                                {{ $cud->provincia == $prov ? 'selected' : '' }}>
                                {{ $prov }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- OBSERVACIONES --}}
                <div class="col-md-12 mb-3">
                    <label>Observaciones:</label>
                    <textarea class="form-control"
                              name="observaciones">{{ $cud->observaciones }}</textarea>
                </div>

                {{-- BOTONES --}}
                <button type="submit"
                        id="botonlegajo"
                        class="btn btn-primary w-100 mb-3">
                    Actualizar
                </button>

                <a href="#" class="btn btn-secondary  w-100 mb-3" onclick="cerrarPestana()">
                    Cerrar
                </a>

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
