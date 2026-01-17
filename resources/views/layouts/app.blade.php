<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entramados</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet"  href="{{ asset('css/app.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" href="{{ asset('assets/img/faviconnegro_Mesa de trabajo 1.ico') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<style>

    #fondo-body {
            background-image: url("{{ asset('assets/img/fondo_entramados.jpeg') }}");
    
        }

        
    .navbar {
        background-color: #204058;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .logonav {
        height: 90px; 
        width: auto; 
        display: block;
        object-fit: contain; 
        margin-left: 5px;
        margin-right: 10px;
    }

    .navbar-brand {
        padding-top: 0;
        padding-bottom: 0;
        display: flex;
        align-items: center;
        
    }

    .navbar-custom {
        background-color: #295f74f7 !important;
    }

    /* Esto asegura que los links se vean blancos */
    .navbar-custom .nav-link {
        color: rgba(0, 0, 0, 0.8) !important;
    }
    
    .navbar-custom .nav-link:hover {
        color: #295f74f7 !important;
    }

    /* Color del icono de hamburguesa en móviles */
    .navbar-custom .navbar-toggler-icon {
        filter: invert(1);
    }

    footer{
        background-color: #295f74f7 !important;
    }
</style>
    
</head>
<body class="d-flex flex-column min-vh-100" id="fondo-body">

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
<a class="navbar-brand" href="{{ route('home') }}">
  <img class="logonav"src="{{ asset('./assets/img/entramados_logo.png') }}" alt="ENTRAMADOS">
  </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul id="listas" class="navbar-nav mr-auto">
        <!-- boton de craar legajo -->
        <li  class="nav-item active">
            <a class="nav-link btn btn-light" href="{{ route('legajo.create') }}" id="legajoboton"><i class="fa-solid fa-paperclip"></i> Crear Legajo</a>
        </li>
        <!-- boton de legajos -->
        <li class="nav-item">
            <a id="hoverli" class="nav-link" href="{{ route('legajos.index') }}"><i class="fa-solid fa-folder"></i> Legajos</a>
        </li>
        <!-- boton de estadisticas-->
        <li class="nav-item dropdown">
            <a id="hoverli"
            class="nav-link dropdown-toggle"
            href="#"
            id="navbarDropdownEstadisticas"
            role="button"
            data-toggle="dropdown"
            aria-haspopup="true"
            aria-expanded="false">

                <i class="fa-solid fa-chart-column"></i> Estadísticas
            </a>

            <div class="dropdown-menu custom-dropdown" aria-labelledby="navbarDropdownEstadisticas">

                <a class="nav-link"
                href="{{ route('estadistica.legajos') }}"
                style="font-size: 14px;">
                    📊 Estadísticas de Legajos
                </a>

                <div class="dropdown-divider"></div>

                <a class="nav-link"
                href="{{ route('estadistica.intervenciones') }}"
                style="font-size: 14px;">
                    📈 Estadísticas de Intervenciones
                </a>

            </div>
        </li>


        <li class="nav-item dropdown">
            <a id="hoverli" class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fa-solid fa-book"></i> Manuales
        </a>
        <div class="dropdown-menu custom-dropdown"  aria-labelledby="navbarDropdown">
        <a class="nav-link" href="{{ asset('manuales/manual-usuario.pdf') }}" style="font-size: 14px;"download="Manual_Usuario.pdf">Manual de Usuario <i  style="color: #67A2F9 !important;"class="fa-solid fa-download"></i></a>
          <div class="dropdown-divider"></div>
            <!-- Manual de Programador, solo visible si el usuario tiene nivel_id == 4 (Programador) -->
        @if(Auth::check() && Auth::user()->nivel_id == 4)
            <a class="nav-link" href="{{ asset('manuales/manual-desarrollador.pdf') }}" style="font-size: 14px;" download="manual-desarrollador.pdf">
                Manual de Programador <i style="color: #67A2F9 !important;" class="fa-solid fa-download"></i>
            </a>
        @endif
        </div>
      </li>
      @if(Auth::user()->nivel_id == 4 || Auth::user()->nivel_id == 2)
                <li class="nav-item">
                    <a id="hoverli" class="nav-link" href="{{ route('usuarios.pendientes') }}"><i class="fa-solid fa-gauge"></i> Panel de Administrador</a>
                </li>
             
          
       
        @endif
      </ul>
      <!-- Formulario de búsqueda -->
      <form id="buscador" class="form-inline my-2 my-lg-0 ml-auto d-none d-lg-flex" action="/search" method="GET">
        <div class="input-group">
          <input class="form-control" type="search" placeholder="Buscar legajo" aria-label="Buscar" name="q">
          <div class="input-group-append">
          <button id="buscadorboton"class="btn btn-outline-light my-2 my-sm-0" type="submit">Buscar</button>
                  </div>
          
        </div>
      </form>
      <ul class="navbar-nav mr-auto">
        <li class="nav-item active">
        <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button id="cerrarsesion" type="submit" class="btn btn-outline-light my-2 my-sm-0"><i class="fa-solid fa-arrow-right-from-bracket"></i> Cerrar sesión</button>
            </form>

                  </li>
      </ul>
      <!-- Buscador en el menú desplegable -->
      <form id="buscador-mobile" class="form-inline my-2 my-lg-0 d-lg-none" action="/search" method="GET">
        <div class="input-group">
        <input class="form-control" type="search" placeholder="Buscar legajo" aria-label="Buscar" name="q">
        <div class="input-group-append">
            <button class="btn btn-outline-light" type="submit">Buscar</button>
          </div>
        </div>
      </form>
    </div>
  </nav>

    <div class="container flex-grow-1 my-3">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="mt-auto text-white py-3">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3 text-center text-md-start">
                    <a href="https://www.sannicolasciudad.gob.ar/" target="_blank">
                    <img src="{{ asset('assets/img/escudo-6bf53e62ccbff61affd77071b53a840f39442aaa4d88138b7128bc4cb3d29389.png') }}" alt="Logo Footer" class="footer-logo">                    </a>
                </div>
                <div id="footeritems" class="col-md-9 text-md-right">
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

      <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
      <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

      <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
      <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
      <!--     <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
          <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script> -->
                  <!-- sweet alert -->
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </body>
</html>