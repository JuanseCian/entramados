@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <div class="card border-0 shadow rounded-4 overflow-hidden">
        <div class="card-header bg-white border-bottom">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h4 class="mb-0 fw-semibold text-dark">
                        Actas del legajo Nº {{ $legajo->numero }}
                    </h4>
                    <small class="text-muted">
                        Seleccione el acta que desea descargar
                    </small>
                </div>
                <span class="badge bg-primary text-white px-3 py-2 rounded-pill">
                    {{ $actas->count() }} archivos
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
                        <td>
                            <a href="{{ route('legajo.descargar.zip', $legajo->id) }}"
   class="btn btn-primary">
    Descargar todas las actas (ZIP)
</a>
                        </td>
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
