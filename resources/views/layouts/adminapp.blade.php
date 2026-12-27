<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel de Administrador') - ENTRAMADOS</title>
    <link rel="stylesheet"  href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" href="{{ asset('assets/img/entramados_logo.png') }}" type="image/x-icon">

    <link href="https://cdn.lineicons.com/4.0/lineicons.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}?v={{ filemtime(public_path('css/theme.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}?v={{ filemtime(public_path('css/dark.css')) }}">
    <style>
        #sidebar .toggle-btn { flex-shrink: 0; width: 46px; height: 44px; padding: 0; color: #fff; font-size: 1.2rem; }
        #sidebar .sidebar-logo { margin: 0; color: #fff; font-size: 1.2rem; font-weight: 800; letter-spacing: .06em; white-space: nowrap; }
        #sidebar:not(.expand) .d-flex { justify-content: center; padding-left: 0 !important; padding-right: 0 !important; }
        .table > tbody > tr:nth-of-type(odd) > * { background-color: #fff; }
        .table > tbody > tr:nth-of-type(even) > * { background-color: #f1f5f8; }
        .table > tbody > tr:hover > * { background-color: #e8f0fe; }
    </style>
    <script>
        try { if (localStorage.getItem('es-theme') === 'dark') document.documentElement.setAttribute('data-theme', 'dark'); } catch (e) {}
    </script>
    @yield('head')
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

    <div class="wrapper">
        <aside id="sidebar">
            <div class="d-flex">
                <button class="toggle-btn" type="button" aria-label="Abrir menú" aria-expanded="false">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
                <div class="sidebar-logo">ENTRAMADOS</div>
            </div>
            <ul class="sidebar-nav">
                @if(Auth::user()->nivel_id == 4 || Auth::user()->nivel_id == 2)
                <li class="sidebar-item">
                    <a href="{{ route('usuarios.pendientes') }}" class="sidebar-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                        <i class="fas fa-users-cog"></i>
                        <span>Panel de Usuarios</span>
                    </a>
                </li>
                @endif
                <li class="sidebar-item">
                    <a href="{{ route('registros_eliminados.index') }}" class="sidebar-link {{ request()->routeIs('registros_eliminados.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>Registros Eliminados</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('derivado.index') }}" class="sidebar-link {{ request()->routeIs('derivado.*') ? 'active' : '' }}">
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
                            <a href="{{ route('derivacion.index') }}" class="sidebar-link {{ request()->routeIs('derivacion.*') ? 'active' : '' }}">Derivaciones</a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{ route('problematicas.index') }}" class="sidebar-link {{ request()->routeIs('problematicas.*') ? 'active' : '' }}">Problematicas</a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{ route('subproblematicas.index') }}" class="sidebar-link {{ request()->routeIs('subproblematicas.*') ? 'active' : '' }}">Subproblematicas</a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{ route('tipo_intervencion.index') }}" class="sidebar-link {{ request()->routeIs('tipo_intervencion.*') ? 'active' : '' }}">Tipos de Intervenciones</a>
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
                            <a href="{{ route('zona_barrio.index') }}" class="sidebar-link {{ request()->routeIs('zona_barrio.*') ? 'active' : '' }}">Zonas</a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{ route('barrio.index') }}" class="sidebar-link {{ request()->routeIs('barrio.*') ? 'active' : '' }}">Barrios</a>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('causas.index') }}" class="sidebar-link {{ request()->routeIs('causas.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-gavel"></i>
                        <span>Causas Penales</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('organismo.index') }}" class="sidebar-link {{ request()->routeIs('organismo.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-hand-holding-heart"></i>
                        <span>Organismos</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('encargado.index') }}" class="sidebar-link {{ request()->routeIs('encargado.*') ? 'active' : '' }}">
                        <i class="fa-regular fa-address-book"></i>
                        <span>Encargado</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('genero.index') }}" class="sidebar-link {{ request()->routeIs('genero.*') ? 'active' : '' }}">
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
            </ul>
            <div class="sidebar-footer">
                <form action="{{ route('logout') }}" method="POST" id="logout-form-sidebar">
                    @csrf
                    <button class="sidebar-link" id="cerrar">
                        <i class="lni lni-exit"></i>
                        <span>Cerrar sesión</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div class="admin-topbar__left">
                    <h1 class="tituloadmin"><i class="fa-solid fa-gauge"></i> @yield('title', 'Panel de Administrador')</h1>
                </div>
                <div class="admin-topbar__right">
                    <button type="button" class="admin-topbar__exit border-0" id="esTheme" aria-label="Cambiar entre modo claro y oscuro" title="Modo claro / oscuro">
                        <i class="fa-solid fa-moon"></i>
                    </button>
                    <a href="{{ route('home') }}" class="admin-topbar__exit">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        <span>Salir del Panel</span>
                    </a>
                </div>
            </header>

            <div class="admin-content">
                @yield('content')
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
            const abierto = document.querySelector("#sidebar").classList.toggle("expand");
            hamBurger.querySelector("i").className = abierto ? "fa-solid fa-chevron-left" : "fa-solid fa-chevron-right";
            hamBurger.setAttribute("aria-label", abierto ? "Cerrar menú" : "Abrir menú");
            hamBurger.setAttribute("aria-expanded", abierto);
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @stack('scripts')
    <script src="{{ asset('js/tema.js') }}?v={{ filemtime(public_path('js/tema.js')) }}"></script>
</body>

</html>