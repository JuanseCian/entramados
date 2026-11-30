<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Usuarios - ENTRAMADOS</title>
    <link rel="stylesheet"  href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" href="{{ asset('assets/img/entramados_logo.png') }}" type="image/x-icon">


    <link href="https://cdn.lineicons.com/4.0/lineicons.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    @yield('head')
    <!-- Bootstrap CSS -->
    <!-- <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    -->
</head>

<body>

    <div id="pageload-skeleton" class="pageload-skeleton" aria-hidden="true">
        <div class="pageload-skeleton__bar"></div>
        <div class="pageload-skeleton__body">
            <div class="skeleton" style="width:45%;height:30px;"></div>
            <div class="skeleton" style="width:100%;height:140px;"></div>
            <div class="skeleton" style="width:100%;height:140px;"></div>
            <div class="skeleton" style="width:70%;height:30px;"></div>
        </div>
    </div>
    <script>
        (function () {
            var el = document.getElementById('pageload-skeleton');
            if (!el) return;
            function hide() {
                if (!el) return;
                el.classList.add('pageload-skeleton--hide');
                setTimeout(function () { if (el && el.parentNode) el.parentNode.removeChild(el); }, 300);
                el = null;
            }
            window.addEventListener('load', hide);
            setTimeout(hide, 2000);
        })();
    </script>

<nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="navbar-header">
            <h2 class="tituloadmin"><i class="fa-solid fa-gauge"></i> Panel de Administrador</h2>
        </div>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
<!--                         <button type="submit" class="btn btn-link nav-link">Cerrar sesión</button>
 -->                    </form>
                        <a href="{{ route('home') }}" class="sidebar-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Salir del Panel de administrador</a>
                        <!--    <form class="form-inline my-2 my-lg-0 ml-3" action="/search" method="GET" id="buscador">
                                                <input class="form-control mr-sm-2" type="search" placeholder="Buscar legajo" aria-label="Buscar" name="q">
                                                <button class="btn btn-outline-light my-2 my-sm-0" type="submit">Buscar</button>
                                            </form> -->
                </ul>
            </div>
        </div>
    </nav>

    <div class="wrapper">
        <aside id="sidebar" >
            <div class="d-flex">
                <button class="toggle-btn" type="button">
                        <!--  <i class="lni lni-grid-alt"></i>  --> 
                        <img src="{{ asset('assets/img/entramados_logo.png') }}" alt="Logo" class="logo-icon">
                </button>
                <div class="sidebar-logo">
                <img src="{{ asset('assets/img/entramados_horizontal1.png') }}" alt="Logo" class="logo-logotipo">
                <!--    <a href="#">Entramados</a> -->
                </div>
            </div>
            <ul class="sidebar-nav">
                <li class="sidebar-item">
                    <!-- Opciones de la barra lateral -->
                    @if(Auth::user()->nivel_id == 4 || Auth::user()->nivel_id == 2)
                    <a href="{{ route('usuarios.pendientes') }}" class="sidebar-link">
                    <i class="fas fa-users-cog"></i>
                        <!-- <i class="lni lni-user"></i> -->
                        <span>Panel de Usuarios</span>
                    </a>
                </li>
                @endif
                <!--  <li class="sidebar-item">
                    <a href="#" class="sidebar-link">
                        <i class="lni lni-agenda"></i>
                        <span>Medidas de Abrigo 60/180</span>
                    </a>
                </li> -->
                <li class="sidebar-item">
                    <a href="{{ route('registros_eliminados.index') }}" class="sidebar-link">
                    <i class="fa-solid fa-trash-can"></i>
                        <span>Registros Eliminados</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('derivado.index') }}" class="sidebar-link">
                    <i class="fa-solid fa-people-arrows"></i>
                        <span>Derivaciones Recibidas</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="#" class="sidebar-link collapsed has-dropdown" data-bs-toggle="collapse"
                        data-bs-target="#problematicasMenu" aria-expanded="false" aria-controls="problematicasMenu">
                        <i class="fas fa-th-list"></i>
                        <span>Problemáticas</span>
                    </a>
                    <ul id="problematicasMenu" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                        <li class="sidebar-item">
                            <a href="{{ route('derivacion.index') }}" class="sidebar-link">Derivaciones</a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{ route('problematicas.index') }}" class="sidebar-link">Problematicas</a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{ route('subproblematicas.index') }}" class="sidebar-link">Subproblematicas</a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{ route('tipo_intervencion.index') }}" class="sidebar-link">Tipos de Intervenciones</a>
                        </li>
                    </ul> 
                </li> 

                <li class="sidebar-item">
                    <a href="#" class="sidebar-link collapsed has-dropdown" data-bs-toggle="collapse"
                        data-bs-target="#zonasMenu" aria-expanded="false" aria-controls="zonasMenu">
                        <i class="fa-solid fa-map-location-dot" style="font-size:18px;"></i>
                        <span>Zonas y Barrios</span>
                    </a>
                    <ul id="zonasMenu" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                        <li class="sidebar-item">
                            <a href="{{ route('zona_barrio.index') }}" class="sidebar-link">Zonas</a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{ route('barrio.index') }}" class="sidebar-link">Barrios</a>
                        </li>
                    </ul> 
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('causas.index') }}" class="sidebar-link">
                        <i class="fa-solid fa-gavel"></i>
                        <span>Causas Penales</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('organismo.index') }}" class="sidebar-link">
                        <i class="fa-solid fa-hand-holding-heart"></i>
                        <span>Organismos</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('encargado.index') }}" class="sidebar-link">
                        <i class="fa-regular fa-address-book"></i>
                        <span>Encargado</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('genero.index') }}" class="sidebar-link">
                        <i class="fa-solid fa-transgender"></i>
                        <span>Genero</span>
                    </a>
                </li>
                <li class="sidebar-item">
                <a href="{{ route('home') }}" class="sidebar-link">
                <i class="fa-solid fa-arrow-right-from-bracket"></i> 
                        <span>Volver al inicio</span>
                    </a>
                </li>
                <ul class="sidebar-nav">


    <!-- Otros elementos del sidebar -->
</ul>

                <!--  <li class="sidebar-item">
                    <a href="#" class="sidebar-link collapsed has-dropdown" data-bs-toggle="collapse"
                        data-bs-target="#multi" aria-expanded="false" aria-controls="multi">
                        <i class="lni lni-layout"></i>
                        <span>Problematicas</span>
                    </a>
                    <ul id="multi" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                        <li class="sidebar-item">
                        <a href="{{ route('problematicas.index') }}" class="sidebar-link collapsed" data-bs-toggle="collapse"
                                data-bs-target="#multi-two" aria-expanded="false" aria-controls="multi-two">
                                Problematicas
                            </a>
                            <ul id="multi-two" class="sidebar-dropdown list-unstyled collapse">
                                <li class="sidebar-item">
                                <a href="{{ route('subproblematicas.index') }}" class="sidebar-link">Subproblematicas</a>
                                </li> -->
                               <!--  <li class="sidebar-item">
                                    <a href="#" class="sidebar-link">two link</a>
                                </li> -->
                            </ul>
                        </li>
                    </ul>
                </li>
           <!--      <li class="sidebar-item">
                    <a href="#" class="sidebar-link">
                        <i class="lni lni-popup"></i>
                        <span>Maltrato</span>
                    </a>
                </li>  -->
             <!--     <li class="sidebar-item">
                    <a href="#" class="sidebar-link">
                        <i class="lni lni-cog"></i>
                        <span>Setting</span>
                    </a>
                </li>  -->
            </ul>
            <div class="sidebar-footer">
                <form action="{{ route('logout') }}" method="POST">
                    
                <button href="#" class="sidebar-link" id="cerrar" >
                    <i class="lni lni-exit"></i>
                    @csrf
                    <span>Cerrar sesión</span>
</button>
                </form>
            </div>
        </aside>

        <div class="container flex-grow-1 my-3">
        @yield('content')
    </div>
       
    </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe"
        crossorigin="anonymous"></script>
     
    <script src="script.js"></script>
    <script>
const hamBurger = document.querySelector(".toggle-btn");

hamBurger.addEventListener("click", function () {
    document.querySelector("#sidebar").classList.toggle("expand");
});

// Función para cerrar sesión
function logout(event) {
    event.preventDefault(); // Evitar el comportamiento predeterminado del enlace
    document.getElementById('logout-form-sidebar').submit(); // Enviar el formulario de cierre de sesión
}

// Agregar evento click al enlace de cerrar sesión en el sidebar
document.getElementById("logout-form-sidebar").addEventListener("click", logout);

</script>
<!-- jQuery, Popper.js, and Bootstrap JS -->
<!-- <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script> -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@stack('scripts')
</body>

</body>

</html>