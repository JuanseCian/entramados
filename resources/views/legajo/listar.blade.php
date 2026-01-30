@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <div class="card border-0 shadow rounded-4 overflow-hidden">
        <div class="card-header bg-white border-bottom">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h4 class="mb-0 fw-semibold text-dark">
                        Archivos del legajo Nº {{ $legajo->numero }}
                    </h4>
                    <small class="text-muted">
                        Seleccione el archivo que desea descargar
                    </small>
                </div>
                <span class="badge bg-primary text-white px-3 py-2 rounded-pill">
                    {{ $actas->count() + $imagenes->count() }} archivos
                </span>
            </div>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th class="ps-4">Documento</th>
                            <th class="text-center">Acción</th>
                        </tr>
                    </thead>
                    <tbody>

                        {{-- ACTAS PDF --}}
                        @foreach($actas as $acta)
                            <tr class="border-bottom">
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-danger-subtle text-danger rounded-3 d-flex align-items-center justify-content-center"
                                             style="width:40px;height:40px;">
                                            <i class="bi bi-file-earmark-pdf fs-5"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold text-dark">
                                                {{ $acta->nombre }}
                                            </div>
                                            <small class="text-muted">
                                                Archivo PDF
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('actas.descargar', $acta->id) }}"
                                       class="btn btn-outline-primary btn-sm rounded-pill px-4">
                                        <i class="bi bi-download me-1"></i>
                                        Descargar
                                    </a>
                                </td>
                            </tr>
                        @endforeach

                        {{-- IMÁGENES --}}
                        @foreach($imagenes as $img)
                            <tr class="border-bottom">
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ asset($img) }}"
                                             style="width:40px;height:40px;object-fit:cover"
                                             class="rounded-3 border">

                                        <div>
                                            <div class="fw-semibold text-dark">
                                                {{ basename($img) }}
                                            </div>
                                            <small class="text-muted">
                                                Imagen
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <a href="{{ asset($img) }}" target="_blank"
                                       class="btn btn-outline-secondary btn-sm rounded-pill px-3 me-2">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('imagen.descargar', ['ruta' => $img]) }}"
                                       class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                        <i class="bi bi-download"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach

                        {{-- ZIP --}}
                        <tr>
                            <td colspan="2" class="text-center py-4">
                                <a href="{{ route('legajo.descargar.zip', $legajo->id) }}"
                                   class="btn btn-primary rounded-pill px-5">
                                    <i class="bi bi-file-zip me-2"></i>
                                    Descargar todos los archivos (ZIP)
                                </a>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

        </div>

        <div class="card-footer bg-white text-end border-top">
            <a href="javascript:window.close()"
               class="btn btn-light rounded-pill px-4">
                Cerrar
            </a>
        </div>
    </div>

</div>
@endsection
