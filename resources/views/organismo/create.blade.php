@extends('layouts.adminapp')

@section('content')
<div class="content"> 
<div class="container mt-4"> 
    <div class="card"> 
        <div class="card-header custom-header">
            Crear Organismo
        </div>
        <div class="card-body custom-table">
            <form id="createForm" action="{{ route('organismo.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Descripción</label>
                    <input type="text" name="descripcion" class="form-control" required>
                </div>
                <button class="btn btn-primary">Crear</button>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$('#createForm').submit(function(e){
    e.preventDefault();
    $.post($(this).attr('action'), $(this).serialize(), function(resp){
        Swal.fire('Éxito', resp.message, 'success').then(() => {
            window.location.href = "{{ route('organismo.index') }}";
        });
    });
});
</script>
@endsection
