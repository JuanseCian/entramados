<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/style-login.css') }}">
    <link rel="icon" href="{{ asset('assets/img/entramados_logo.png') }}">
    <title>Entramados - Recuperar contraseña</title>

    <style>
        body { 
            background-image: url('{{ asset('assets/img/fondo_entramados.jpeg') }}'); 
            background-size: cover; background-position: center;
            min-height: 100vh; display: flex; align-items: center;
        }
        .card { border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,.2); }
        .background-image {
            background-image: linear-gradient(rgba(31,61,73,.75), rgba(42,94,115,.85)),
            url('{{ asset('assets/img/fondo-03.png') }}');
            background-size: cover; background-position: center;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card border-0">
        <div class="row g-0">
            <div class="col-md-6 background-image d-none d-md-flex align-items-center justify-content-center text-white p-5">
                <img src="{{ asset('assets/img/entramados_horizontal.png') }}" class="img-fluid">
            </div>
            <div class="col-md-6 p-4 p-xl-5 bg-white">
                <h3>Recuperar contraseña</h3>
                <p class="text-muted small">Ingresá tu email y te enviamos un enlace para crear una nueva.</p>

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Enviar enlace</button>
                </form>

                <p class="mt-3 text-center">
                    <a href="{{ route('login') }}">← Volver al login</a>
                </p>
            </div>
        </div>
    </div>
</div>

@include('auth.partials.toast')
</body>
</html>
