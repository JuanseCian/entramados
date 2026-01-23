@extends('layouts.adminapp')

@section('content')
<div class="content"> 
<div class="container mt-4"> 
    <div class="card"> 
        <div class="card-header custom-header">
            Editar Organismo
        </div>
        <div class="card-body custom-table">

        <form id="editForm" action="{{ route('organismo.update', $organismo->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Descripción</label>
                <input type="text" name="descripcion" class="form-control" value="{{ $organismo->descripcion }}" required>
            </div>

            <button class="btn btn-primary w-100">Actualizar</button>
        </form>

        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$('#editForm').submit(function(e){
    e.preventDefault();
    $.post($(this).attr('action'), $(this).serialize(), function(resp){
        Swal.fire('Actualizado', resp.message, 'success').then(() => {
            window.location.href = "{{ route('organismo.index') }}";
        });
    });
});
</script>
@endsection
