<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet"  href="{{ asset('css/style-login.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://unpkg.com/bs-brain@2.0.4/components/logins/login-5/assets/css/login-5.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <style>
  .background-image {
            background-image: url('./assets/img/fondo-03.png'); 
           
        }
body{
 background-image: url('assets/img/fondo-body.png');
 }
  </style>

    <title>Registro de Usuario</title>
</head>
<body>
    <section class="p-3 p-md-4 p-xl-5">
        <div class="container">
            <div class="card border-light-subtle shadow-sm" id="login">
                <div class="row g-0">
                    <div class="col-12 col-md-6 background-image">
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <div class="col-10 col-xl-8 py-3">
                                <img class="img-fluid rounded mb-4 logo-adjustment" loading="lazy" src="./assets/img/prodenia horizontal_Mesa de trabajo 1_Mesa de trabajo 1.png" width="500" height="105,1314" alt="Logo Prodenya">
                                <hr class="border-primary-subtle mb-4">
                                <h2 class="h2 mb-4">Protección y promoción de los derechos de niños, niñas y adolescentes.</h2>
                                <p class="lead m-0">San Nicolás De Los Arroyos</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="card-body p-3 p-md-4 p-xl-5">
                            <div class="mb-4">
                                <h3 class="text-primary">Registro de Usuario</h3>
                            </div>
                            <form method="POST" action="{{ route('registro.submit') }}">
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

                                <div class="row g-3">
                                    <div class="col-12">
                                        <label for="username" class="form-label">Nombre de Usuario <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" required autocomplete="username" autofocus>
                                        @error('username')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        
                                        <span id="username-error" class="text-danger"></span>
                                    </div>
                                    <div class="col-12">
                                        <label for="password" class="form-label">Contraseña <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        <div id="password-errors" class="text-danger"></div>
                                    </div>
                                    <div class="col-12">
                                        <label for="password_confirmation" class="form-label">Confirmar Contraseña <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                                        @error('password_confirmation')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <label for="email" class="form-label">Correo Electrónico <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required>
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        <span id="email-error" class="text-danger"></span>
                                    </div>
                                    <div class="col-12">
                                        <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('nombre') is-invalid @enderror" name="nombre" value="{{ old('nombre') }}" required>
                                        @error('nombre')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="apellido" class="form-label">Apellido <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('nombreapellido') is-invalid @enderror" name="apellido" value="{{ old('apellido') }}" required>
                                        @error('apellido')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <div class="d-grid">
                                            <button class="btn bsb-btn-xl btn-primary" type="submit">Registrar</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <hr class="mt-4 mb-3 border-secondary-subtle">
                            <div class="d-flex gap-2 flex-column flex-md-row justify-content-md-end">
                                <span class="text-secondary">¿Ya tienes una cuenta? <a href="{{ route('login') }}" class="register-link">Iniciar Sesión</a></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const passwordInput = document.querySelector('input[name="password"]');
    const passwordConfirmInput = document.querySelector('input[name="password_confirmation"]');
    const form = document.querySelector('form');

    function validatePassword() {
        const password = passwordInput.value;
        const specialCharacterPattern = /[!@#$%^&*()_+{}\[\]:;"\'<>,.?~`]/;
        const lowercasePattern = /[a-z]/;
        const errorMessages = [];

        if (password.length < 8) {
            errorMessages.push('La contraseña debe tener al menos 8 caracteres.');
        }
        if (!lowercasePattern.test(password)) {
            errorMessages.push('La contraseña debe contener al menos una letra minúscula.');
        }
        if (!specialCharacterPattern.test(password)) {
            errorMessages.push('La contraseña debe contener al menos un carácter especial.');
        }

        return errorMessages;
    }

    function showErrors(errors) {
        const errorContainer = document.getElementById('password-errors');
        errorContainer.innerHTML = errors.join('<br>');
    }

    passwordInput.addEventListener('input', function () {
        const errors = validatePassword();
        showErrors(errors);
    });

    passwordConfirmInput.addEventListener('input', function () {
        if (passwordConfirmInput.value !== passwordInput.value) {
            showErrors(['Las contraseñas no coinciden.']);
        } else {
            showErrors(validatePassword());
        }
    });

    form.addEventListener('submit', function (event) {
        const errors = validatePassword();
        if (passwordConfirmInput.value !== passwordInput.value) {
            errors.push('Las contraseñas no coinciden.');
        }

        if (errors.length > 0) {
            event.preventDefault();
            showErrors(errors);
        }
    });
});

$(document).ready(function() {
    // Verificación en tiempo real del username
    $('input[name="username"]').on('input', function() {
        let username = $(this).val();
        $.ajax({
            url: '{{ route("validate.username") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                username: username
            },
            success: function(response) {
                if (!response) {
                    $('#username-error').text('El nombre de usuario ya está en uso.');
                } else {
                    $('#username-error').text('');
                }
            }
        });
    });

    // Verificación en tiempo real del email
    $('input[name="email"]').on('input', function() {
        let email = $(this).val();
        $.ajax({
            url: '{{ route("validate.email") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                email: email
            },
            success: function(response) {
                if (!response) {
                    $('#email-error').text('El correo electrónico ya está registrado.');
                } else {
                    $('#email-error').text('');
                }
            }
        });
    });
});
</script>

