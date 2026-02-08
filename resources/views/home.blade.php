<!-- resources/views/home.blade.php -->

@extends('layouts.app')

@section('content')

<div class="container1 ">
    <br>
    <br>
    
    <div class="custom-align">

        <img src="./assets/img/entramados_logo.png" alt="ENTRAMADOS" width="110" height="50" class="img-fluid d-inline-block align-top"> 
        <p class="separador">|</p>
        <p class="text-large">ENTRAMADOS</p>
    </div>

    
    <!--    <div class="button-center">
        <a href="{{ route('legajo.create') }}" class="btn custom-button ">Crear Legajo</a>
    </div>
    -->
</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'success',
    title: '{{ session('success') }}',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'error',
    title: '{{ session('error') }}',
    showConfirmButton: false,
    timer: 3500,
    timerProgressBar: true
});
</script>
@endif


@endsection
