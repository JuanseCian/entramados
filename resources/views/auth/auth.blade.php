<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/style-login.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>Prodenya - Acceso</title>
    <style>
        /* 1. Mantenemos el fondo pero permitimos que el contenido dicte la altura */
        body { 
            background-image: url('{{ asset('assets/img/fondo_entramados.jpeg') }}'); 
            background-attachment: fixed; /* Para que el fondo no se mueva al hacer scroll */
            background-size: cover;
            min-height: 100vh; 
            display: flex; 
            flex-direction: column; 
            margin: 0;
        }

        /* 2. Reducimos el margen superior e inferior para acercar el footer */
        .flip-card-container { 
            perspective: 1000px; 
            width: 100%; 
            max-width: 1000px; 
            margin: 20px auto; /* Reducido de 40px a 20px */
            min-height: 550px; /* Ajustado para que el footer suba más */
        }

        .flip-card-inner { 
            position: relative; 
            width: 100%; 
            height: 100%; 
            transition: transform 0.8s; 
            transform-style: preserve-3d; 
        }

        .is-flipped { transform: rotateY(180deg); }

        .flip-card-front, .flip-card-back { 
            position: absolute; 
            width: 100%; 
            height: 100%;
            backface-visibility: hidden; 
            -webkit-backface-visibility: hidden; 
        }

        .flip-card-front { z-index: 2; }
        .flip-card-back { transform: rotateY(180deg); z-index: 1; }

        .is-flipped .flip-card-front { z-index: 1; }
        .is-flipped .flip-card-back { z-index: 2;}

        .background-image {
            background-image: 
                linear-gradient(rgba(31, 61, 73, 0.75), rgba(42, 94, 115, 0.85)),
                url('{{ asset('assets/img/fondo-03.png') }}');
            background-size: cover;
            background-position: center;
        }


        .card { 
            border-radius: 15px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
        }

        /* 3. ¡CAMBIO CLAVE!: Quitamos el flex: 1 para que la sección no empuje el footer al fondo */
        section {
            flex: 0 1 auto; /* Cambiado de 1 a 0 para que no crezca artificialmente */
            padding-bottom: 0 !important; /* Eliminamos padding inferior */
        }

        footer {
            flex-shrink: 0;
            margin-top: 8.5px;/* El footer ahora se pegará al final de la sección */
        }
    </style>
</head>
<body>

<section class="pt-4 px-3 px-md-5">
    <div class="container flip-card-container">
        <div class="flip-card-inner {{ Request::is('registro') || $errors->any() ? 'is-flipped' : '' }}" id="cardInner">
            
            <div class="flip-card-front">
                <div class="card border-0">
                    <div class="row g-0">
                        <div class="col-md-6 background-image d-none d-md-block">
                             <div class="d-flex align-items-center justify-content-center h-100 p-5 text-white">
                                <div>
                                    <img src="{{ asset('assets/img/entramados_horizontal.png') }}" class="img-fluid mb-4">
                                </div>
                             </div>
                        </div>
                        <div class="col-md-6 p-4 p-xl-5 bg-white">
                            <h3>Iniciar Sesión</h3>
                            <form method="POST" action="{{ route('login.submit') }}">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Usuario</label>
                                    <input type="text" name="username" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Contraseña</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <button type="submit" class="btn btn-dark w-100">Ingresar</button>
                            </form>
                            <p class="mt-4 text-center">¿No tienes cuenta? <a href="javascript:void(0)" onclick="flip(true)">Regístrate</a></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flip-card-back">
                <div class="card border-0">
                    <div class="row g-0">
                        <div class="col-md-6 background-image d-none d-md-block">
                             <div class="d-flex align-items-center justify-content-center h-100 p-5 text-white">
                                <h2 class="h3">Crea tu cuenta para comenzar.</h2>
                             </div>
                        </div>
                        <div class="col-md-6 p-4 p-xl-5 bg-white">
                            <h3 class="text-primary">Registro</h3>
                            @if ($errors->any())
                                <div class="alert alert-danger py-2" style="font-size: 0.8rem;">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <form method="POST" action="{{ route('registro.submit') }}">
                                @csrf
                                <div class="row g-2">
                                    <div class="col-12"><input type="text" name="username" class="form-control" placeholder="Usuario" required></div>
                                    <div class="col-6"><input type="password" name="password" class="form-control" placeholder="Contraseña" required></div>
                                    <div class="col-6"><input type="password" name="password_confirmation" class="form-control" placeholder="Confirmar" required></div>
                                    <div class="col-12"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
                                    <div class="col-6"><input type="text" name="nombre" class="form-control" placeholder="Nombre" required></div>
                                    <div class="col-6"><input type="text" name="apellido" class="form-control" placeholder="Apellido" required></div>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 mt-3">Registrar</button>
                            </form>
                            <p class="mt-4 text-center">¿Ya tienes cuenta? <a href="javascript:void(0)" onclick="flip(false)">Inicia Sesión</a></p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- footer -->
<footer class="bg-dark text-white py-3">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-3 text-center text-md-start">
      <a href="https://www.sannicolasciudad.gob.ar/" target="_blank">
      <img src="./assets/img/escudo-6bf53e62ccbff61affd77071b53a840f39442aaa4d88138b7128bc4cb3d29389.png" alt="Logo Footer" width="150" class="footer-logo">
      </a>
      </div>
      <div class="col-md-9 text-center text-md-end">
        <p class="mb-0">
          <i class="fas fa-map-marker-alt"></i> Alte. Brown & José Luis Lazarte<br>
          San Nicolás de Los Arroyos, Provincia de Buenos Aires<br>
          <a href="mailto:prodenya.sn@gmail.com" class="text-white text-decoration-none">
            <i class="fas fa-envelope"></i> prodenya.sn@gmail.com
          </a>
        </p>
      </div>
    </div>
  </div>
</footer>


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


<script>
    function flip(showRegister) {
        const card = document.getElementById('cardInner');
        if (showRegister) {
            card.classList.add('is-flipped');
            window.history.pushState({}, '', '{{ route('registro') }}');
        } else {
            card.classList.remove('is-flipped');
            window.history.pushState({}, '', '{{ route('login') }}');
        }
    }
</script>


</body>
</html>