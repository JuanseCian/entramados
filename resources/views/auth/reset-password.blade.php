<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/style-login.css') }}">
    <link rel="icon" href="{{ asset('assets/img/entramados_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <title>Entramados - Nueva contraseña</title>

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
                <h2 class="h4">Creá tu nueva contraseña</h2>
            </div>
            <div class="col-md-6 p-4 p-xl-5 bg-white">
                <h3>Nueva contraseña</h3>

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="mb-2">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>
                    <div class="mb-2 position-relative">
                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control" placeholder="Nueva contraseña" required>
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>

                        <div id="passwordAlert" class="alert alert-warning position-absolute d-none"
                            style="top: 0; right: 100%; width: 260px; font-size: 0.8rem;">
                            <strong>La contraseña debe tener:</strong>
                            <ul class="mb-0 ps-3">
                                <li id="a-length" class="text-danger">✖ Mínimo 8 caracteres</li>
                                <li id="a-lower" class="text-danger">✖ Al menos una letra minúscula</li>
                                <li id="a-special" class="text-danger">✖ Al menos un carácter especial</li>
                            </ul>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="input-group">
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="form-control" placeholder="Confirmar contraseña" required>
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password_confirmation">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <small id="matchAlert" class="text-danger d-none">❌ Las contraseñas no coinciden</small>
                    </div>

                    <button class="btn btn-success w-100">Actualizar contraseña</button>
                </form>

                <p class="mt-3 text-center">
                    <a href="{{ route('login') }}">← Volver al login</a>
                </p>
            </div>
        </div>
        
    </div>
</div>

@include('auth.partials.toast')

<script>
const passInput = document.getElementById('password');
const passConfirm = document.getElementById('password_confirmation');
const passAlert = document.getElementById('passwordAlert');
const matchAlert = document.getElementById('matchAlert');

if (passInput && passConfirm) {

    function validatePassword() {
        const value = passInput.value;
        let errors = 0;

        function markRule(id, condition) {
            const el = document.getElementById(id);
            if (condition) {
                el.classList.remove('text-danger');
                el.classList.add('text-success');
                el.innerHTML = el.innerHTML.replace('✖', '✔');
            } else {
                el.classList.remove('text-success');
                el.classList.add('text-danger');
                el.innerHTML = el.innerHTML.replace('✔', '✖');
                errors++;
            }
        }

        markRule('a-length', value.length >= 8);
        markRule('a-lower', /[a-z]/.test(value));
        markRule('a-special', /[!@#$%^&*()_+{}\[\]:;"'<>,.?~`]/.test(value));

        if (errors > 0 && value !== '') {
            passAlert.classList.remove('d-none');
        } else {
            passAlert.classList.add('d-none');
        }

        return errors === 0;
    }

    function checkMatch() {
        if (passConfirm.value && passConfirm.value !== passInput.value) {
            matchAlert.classList.remove('d-none');
            return false;
        } else {
            matchAlert.classList.add('d-none');
            return true;
        }
    }

    passInput.addEventListener('input', validatePassword);
    passConfirm.addEventListener('input', checkMatch);

    document.querySelector('form').addEventListener('submit', function(e){
        const validPass = validatePassword();
        const match = checkMatch();

        if (!validPass || !match) {
            e.preventDefault();
            passInput.focus();
        }
    });
}
</script>


<script>
document.querySelectorAll('.toggle-password').forEach(btn => {
    btn.addEventListener('click', function () {
        const input = document.getElementById(this.dataset.target);
        const icon = this.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    });
});
</script>



</body>
</html>
