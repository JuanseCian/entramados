
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet"  href="{{ asset('css/style-login.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/bs-brain@2.0.4/components/logins/login-5/assets/css/login-5.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
      .background-image {
                background-image: url('./assets/img/fondo-03.png'); /* Reemplaza con la URL de tu imagen */
              
            }
    body{
    background-image: url('assets/img/fondo-body.png');
    }
      </style>

        <title>Iniciar sesión</title>
</head>
<body>
    <!-- Login 5 - Bootstrap Brain Component -->
<!--      caja izquierda
 --><section class="p-3 p-md-4 p-xl-5">
  <div class="container">
    <div class="card border-light-subtle shadow-sm" id="login">
      <div class="row g-0">
        <div class="col-12 col-md-6  background-image"><!-- text-bg-primary -->
          <div class="d-flex align-items-center justify-content-center h-100">
            <div class="col-10 col-xl-8 py-3">
              <img class="img-fluid rounded mb-4 logo-adjustment" loading="lazy" src="./assets/img/prodenia horizontal_Mesa de trabajo 1_Mesa de trabajo 1.png" width="500" height="105,1314 " alt="Logo Prodenya">
              <hr class="border-primary-subtle mb-4">
              <h2 class="h2 mb-4">Protección y promoción de los derechos de niños, niñas y adolescentes.</h2>
              <p class="lead m-0">San Nicolás De Los Arroyos</p>
            </div>
          </div>
        </div>
        <!--caja derecha -->
        <div class="col-12 col-md-6">
          <div class="card-body p-3 p-md-4 p-xl-5">
            <div class="row">
              <div class="col-12">
                <div class="mb-5">
                  <h3 class= "text-dark">Iniciar Sesión</h3>
                </div>
              </div>
            </div>
            <form method="POST" action="{{ route('login.submit') }}">

            @csrf

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
              <div class="row gy-3 gy-md-4 overflow-hidden">
                <div class="col-12">
                  <label for="username" class="form-label">Usuario <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" required autocomplete="username" autofocus>
                  @error('username')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                </div>
                <div class="col-12">
                  <label for="password" class="form-label">Contraseña <span class="text-danger">*</span></label>
                  <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                  @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                </div>
                         
                <div class="col-12">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label text-secondary" for="remember">
                      Recordarme
                    </label>
                  </div>
                </div>
                <div class="col-12">
                  <div class="d-grid">
                    <button class="btn bsb-btn-xl btn-dark" type="submit">Ingresar</button>
                  </div>
                </div>
              </div>
            </form>
            <div class="row">
              <div class="col-12">
                <hr class="mt-5 mb-4 border-secondary-subtle">
                <div class="d-flex gap-2 gap-md-4 flex-column flex-md-row justify-content-md-end">
                <span class="text-secondary">¿No tienes una cuenta? <a href="{{ route('registro') }}" class="register-link">Registrate</a></span>
                <a href="#!" class="link-secondary text-decoration-none">¿Olvidaste tu contraseña?</a>
                </div>
              </div>
            </div>
            </div>
              </div>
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
        <p>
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

</body>
</html>

