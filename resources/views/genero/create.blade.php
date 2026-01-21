@extends('layouts.adminapp')

@section('content')
<div class="content"> 
<div class="container mt-4"> 

    <div class="card"> 
        <div class="card-header custom-header">
            Crear Género
        </div>
        <div class="card-body custom-table">

        <form id="createForm" action="{{ route('genero.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <input type="text" id="descripcion" name="descripcion" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Crear</button>
        </form>

        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    $('#createForm').on('submit', function(e) {
        e.preventDefault();
        let form = $(this);

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            success: function(response) {
                Swal.fire({
                    title: 'Éxito',
                    text: 'El género fue creado correctamente.',
                    icon: 'success',
                    confirmButtonText: 'Aceptar'
                }).then(() => {
                    window.location.href = "{{ route('genero.index') }}";
                });
            },
            error: function() {
                Swal.fire({
                    title: 'Error',
                    text: 'Hubo un error al crear el género.',
                    icon: 'error',
                    confirmButtonText: 'Aceptar'
                });
            }
        });
    });
});
</script>
@endsection
