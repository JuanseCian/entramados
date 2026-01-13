@extends('layouts.adminapp')

@section('content')
<div class="content"> 

<div class="container mt-4"> 

    <div class="card"> 
        <div class="card-header custom-header">
            Crear Tipo de Intervención
        </div>

        <div class="card-body custom-table">

            <form id="createForm" action="{{ route('tipo_intervencion.store') }}" method="POST">
                @csrf

                <div class="form-group mb-3">
                    <label for="nombre">Nombre</label>
                    <input 
                        type="text" 
                        id="nombre" 
                        name="nombre" 
                        class="form-control" 
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary">
                    Crear
                </button>

            </form>

        </div>
    </div>
</div>
</div>

{{-- JS --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@push('scripts')
<script>
$(function () {

    console.log('JS cargado'); // ← PRUEBA CLAVE

    $('#createForm').on('submit', function (e) {
        e.preventDefault();

        $.ajax({
            url: this.action,
            method: 'POST',
            data: $(this).serialize(),
            success: function (response) {
                Swal.fire({
                    title: 'Éxito',
                    text: response.message,
                    icon: 'success'
                }).then(() => {
                    window.location.href = "{{ route('tipo_intervencion.index') }}";
                });
            },
            error: function (xhr) {
                Swal.fire({
                    title: 'Error',
                    text: 'Error inesperado',
                    icon: 'error'
                });
            }
        });
    });

});
</script>
@endpush

@endsection
