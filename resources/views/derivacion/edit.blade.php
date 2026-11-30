@extends('layouts.adminapp')

@section('content')
<div class="content"> 

<div class="container mt-4"> 

    <div class="card"> 
        <div class="card-header custom-header">
        Editar Derivación
            </div>
        <div class="card-body custom-table">
 
        <form action="{{ route('derivacion.update', $derivacion->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="descripcion">Nombre</label>
                <input type="text" id="descripcion" name="descripcion"
                    class="form-control"
                    value="{{ $derivacion->descripcion }}" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Actualizar
            </button>
        </form>

        </div>
    </div>
</div>
</div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    $('#editForm').on('submit', function(e) {
        e.preventDefault();

        var form = $(this);

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        title: 'Actualizado',
                        text: response.message,
                        icon: 'success',
                        confirmButtonText: 'Aceptar'
                    }).then(() => {
                        window.location.href = "{{ route('derivacion.index') }}";
                    });
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';

                    $.each(errors, function(key, value) {
                        errorMessages += value[0] + '<br>';
                    });

                    Swal.fire({
                        title: 'Atención',
                        html: errorMessages,
                        icon: 'warning',
                        confirmButtonText: 'Aceptar'
                    });
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: 'Error inesperado al actualizar.',
                        icon: 'error',
                        confirmButtonText: 'Aceptar'
                    });
                }
            }
        });
    });
});
</script>
@endsection
