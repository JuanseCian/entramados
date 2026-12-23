<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entramados</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('assets/img/entramados_logo.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}?v={{ filemtime(public_path('css/theme.css')) }}">

    <style>
        #fondo-body {
            background-image: url("{{ asset('assets/img/fondo_entramados.jpeg') }}");
            background-size: cover;
            background-attachment: fixed;
        }

        .navbar-custom {
            background-color: #295f74f7 !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .logonav {
            height: 42px; 
            width: auto; 
            object-fit: contain; 
            margin: 0 10px 0 5px;
        }

        .navbar-custom .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            transition: all 0.2s ease;
        }
        
        .navbar-custom .nav-link:hover {
            color: #67A2F9 !important;
            transform: translateY(-1px);
        }

        #legajoboton:hover {
            color: #fff;
            transform: scale(1.05);
        }

        footer {
            background-color: #295f74f7 !important;
        }




        

        /* --- ESTILOS DEL MODAL --- */
        .modal-narrow {
            max-width: 500px; /* Más angosto y elegante */
        }

        .modal-content {
            border-radius: 15px;
            overflow: hidden;
        }

        .modal-header {
            background-color: #295f74 !important;
            color: #fff;
            border-bottom: none;
        }

        .info-card {
            background: #fff;
            border-radius: 10px;
            border: 1px solid #d1d9e6;
            padding: 15px;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            cursor: default;
            box-shadow: 2px 2px 5px rgba(0,0,0,0.05);
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.12);
            border-color: #295f74;
        }

        .avatar-circle {
            width: 42px;
            height: 42px;
            background-color: #295f74;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 12px;
            flex-shrink: 0;
        }

        .text-label {
            font-size: 0.75rem;
            text-uppercase;
            letter-spacing: 0.5px;
            color: #6c757d;
        }

        .text-value {
            font-weight: 600;
            color: #2d3748;
            font-size: 0.95rem;
        }

        /* Ajuste específico para el campo largo del proyecto */
        .project-card {
            min-height: 220px; /* Altura ajustada a la marca verde */
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            background-color: #fdfdfd;
        }

        .project-text {
            font-size: 0.85rem;
            line-height: 1.5;
            color: #4a5568;
            text-align: justify;
        }

        .section-title {
            letter-spacing: 1px;
            color: #555;
        }
        
        .modal-footer {
            background-color: #295f74f7 !important;
        }

        @media (max-width: 576px) {
            .modal-narrow {
                max-width: 95% !important; /* ocupa casi todo el ancho del celu */
                margin: 0 auto !important;
            }

            .modal-dialog {
                margin: 1rem auto !important; /* centrado horizontal */
            }

            .modal-content {
                width: 100% !important;
                border-radius: 15px;
            }
        }

        
    </style>
    <style>
        .info-float-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: #295f74f7;
            color: #fff;
            border: none;
            box-shadow: 0 6px 15px rgba(0,0,0,0.35);
            font-size: 22px;
            z-index: 1055;
            transition: all 0.2s ease-in-out;
        }
        .info-float-btn:hover {
            transform: scale(1.1);
        }
        .info-float-btn.hide-btn {
            opacity: 0;
            pointer-events: none;
            transform: scale(1.5);
        }
        /* el botón queda en la esquina del footer, no flotando sobre la página */
        footer { position: relative; }
        footer > .container { padding-right: 70px; }
        footer .info-float-btn { position: absolute; top: auto; left: auto; right: 12px; bottom: 12px; margin: 0; }

        .es-nombre { font-size: 1.25rem; font-weight: 800; letter-spacing: .06em; vertical-align: middle; margin-left: 10px; color: #fff; }
        @media (max-width: 480px) { .es-nombre { display: none; } }

        /* filas intercaladas */
        .table > tbody > tr:nth-of-type(odd) > * { background-color: #fff; }
        .table > tbody > tr:nth-of-type(even) > * { background-color: #f1f5f8; }
        .table > tbody > tr:hover > * { background-color: #e8f0fe; }

        .es-search { width: 100%; margin: .25rem 0; }
        @media (min-width: 768px) { .es-search { width: 320px; margin: 0; } }

    </style>
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}?v={{ filemtime(public_path('css/dark.css')) }}">
    <script>
        // se aplica antes de dibujar la página para que no parpadee en claro
        try { if (localStorage.getItem('es-theme') === 'dark') document.documentElement.setAttribute('data-theme', 'dark'); } catch (e) {}
    </script>
</head>

<body class="d-flex flex-column min-vh-100" id="fondo-body">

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

    <nav class="navbar navbar-dark navbar-custom py-1">
        <a class="navbar-brand mr-auto" href="{{ route('home') }}">
            <img class="logonav" src="{{ asset('./assets/img/entramados_logo.png') }}" alt="ENTRAMADOS">
            <span class="es-nombre">ENTRAMADOS</span>
        </a>

        <form class="es-search order-3 order-md-2" action="{{ route('search') }}" method="GET" id="buscador">
            <div class="input-group">
                <input class="form-control" type="search" placeholder="Buscar legajo" name="q">
                <div class="input-group-append">
                    <button class="btn btn-outline-light" type="submit">Buscar</button>
                </div>
            </div>
        </form>

        <div class="d-flex align-items-center order-2 order-md-3 ml-2">
            <button type="button" class="btn btn-sm btn-outline-light mr-2" id="esTheme" aria-label="Cambiar entre modo claro y oscuro" title="Modo claro / oscuro">
                <i class="fa-solid fa-moon"></i>
            </button>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button class="btn btn-sm btn-outline-light" type="submit" title="Cerrar sesión">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> <span class="d-none d-sm-inline">Cerrar sesión</span>
                </button>
            </form>
        </div>
    </nav>

    @include('partials.sidebar')

    <div class="container flex-grow-1 my-4">
        @yield('content')
    </div>

    <footer class="mt-auto text-white py-3">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3 text-center text-md-left">
                    <a href="https://www.sannicolasciudad.gob.ar/" target="_blank">
                        <img src="{{ asset('assets/img/escudo-6bf53e62ccbff61affd77071b53a840f39442aaa4d88138b7128bc4cb3d29389.png') }}" alt="Logo" style="height: 50px;">
                    </a>
                </div>
                <div class="col-md-9 text-md-right small">
                    <p class="mb-0">
                        <i class="fas fa-map-marker-alt"></i> Colon N°000<br>
                        <i class="fas fa-envelope"></i> entramados.sannicolas@gmail.com
                    </p>
                </div>
            </div>
        </div>
        <button type="button" class="info-float-btn" data-bs-toggle="modal" data-bs-target="#modalSistema" aria-label="Información del sistema" title="Información del sistema">
            <i class="fa-solid fa-circle-info"></i>
        </button>
    </footer>

    <div class="modal fade" id="modalSistema" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-narrow modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa-solid fa-circle-info"></i> Información del Sistema</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                
                <div class="modal-body" style="background-color: #f8fafc; padding: 1.5rem;">
                    
                    <div class="section-title mb-3 fw-bold text-muted small text-uppercase">Información General</div>
                    <div class="row g-3 mb-4">
                        <div class="col-12 mb-2">
                            <div class="info-card d-flex justify-content-between align-items-center">
                                <span class="text-label">Versión</span>
                                <span class="text-value">1.0</span>
                            </div>
                        </div>
                        <div class="col-12 mb-2">
                            <div class="info-card d-flex justify-content-between align-items-center">
                                <span class="text-label">Licencia</span>
                                <span class="text-value">Institucional Restringida</span>
                            </div>
                        </div>
                        <div class="col-12 mb-2">
                            <div class="info-card d-flex justify-content-between align-items-center">
                                <span class="text-label">Propósito</span>
                                <span class="text-value">Gestión Integral</span>
                            </div>
                        </div>
                    </div>

                    <div class="section-title mb-3 fw-bold text-muted small text-uppercase">Equipo de Desarrollo</div>
                    <div class="row g-3 mb-4">
                        <div class="col-12 mb-2">
                            <div class="info-card d-flex align-items-center">
                                <div class="avatar-circle">VH</div>
                                <div>
                                    <div class="text-value">Vilchez Hernan</div>
                                    <div class="small text-muted">Analista en Sistemas</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="info-card d-flex align-items-center">
                                <div class="avatar-circle">CS</div>
                                <div>
                                    <div class="text-value">Cian Juan Segundo</div>
                                    <div class="small text-muted">Analista en Sistemas</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="section-title mb-2 fw-bold text-muted small text-uppercase">Sobre este proyecto</div>
                    <div class="info-card project-card mb-4">
                        <div class="project-text">
                            <p class="project-text mb-0">
                            Este Sistema fue desarrollado para la <strong>Municipalidad de San Nicolás</strong>. Su funcionamiento principal esta destinado para la <strong>Secretaría de Desarrollo Humano</strong> a cargo de la Sec. María Rosa Mendez. Para el <strong>Programa Entramados</strong> bajo la coordinacion del Psi. José Pablo Correa.
                        </p>
                        <br>
                        <p class="project-text mb-0">
                            Su Objetivo principal es facilitar al equipo técnico del programa, información acerca de jóvenes hasta 21 años de edad, quienes poseen responsabilidades penales.
                            Además de organizar el trabajo para el equipo técnico con la creacion sencilla de legajos, intervenciones e IPP. Proporcionando un sistema de estadísticas y descarga de gráficos.
                        </p>
                        </div>
                    </div>  

                    <div class="section-title mb-2 fw-bold text-muted small text-uppercase">Licenciamiento</div>
                        <div class="info-card project-card mb-4">
                            <div class="project-text">
                                <p class="project-text mb-1">
                                Este sistema se encuentra bajo una licencia de uso institucional restringido. 
                                Está destinado exclusivamente a organismos y áreas autorizadas, y no puede ser 
                                distribuido, modificado ni reutilizado fuera del ámbito para el cual fue desarrollado 
                                sin consentimiento expreso de la institución responsable.
                                <br>
                                <br>
                                Su utilización está limitada a fines administrativos, sociales y de gestión interna, 
                                garantizando la protección de la información, los procesos y la identidad institucional. 
                                Cualquier uso indebido, cesión a terceros o adaptación no autorizada podrá dar lugar 
                                a responsabilidades legales conforme a la normativa vigente en materia de propiedad 
                                intelectual y derechos de autor.
                                </p>
                                <a href="https://www.argentina.gob.ar/justicia/derechodeautor" 
                                target="_blank" 
                                class="project-text text-primary text-decoration-underline">
                                🔗 Ver más sobre este tipo de licenciamiento
                                </a>
                            </div>
                        </div>

                    <div class="section-title mb-3 fw-bold text-muted small text-uppercase">Tecnologías</div>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-white text-dark border p-2 shadow-sm"><i class="fa-brands fa-php text-primary"></i> Laravel</span>
                        <span class="badge bg-white text-dark border p-2 shadow-sm"><i class="fa-brands fa-bootstrap text-purple"></i> Bootstrap</span>
                        <span class="badge bg-white text-dark border p-2 shadow-sm"><i class="fa-solid fa-database text-info"></i> MySQL</span>
                    </div>

                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const themeBtn = document.getElementById('esTheme');
            const root = document.documentElement;
            const paintIcon = () => {
                themeBtn.querySelector('i').className = root.getAttribute('data-theme') === 'dark' ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
            };
            paintIcon();

            // Marca las cajas con fondo claro que las hojas de estilo no cubren
            const colores = txt => (txt.match(/rgba?\([^)]+\)/g) || []).map(t => t.match(/[\d.]+/g).map(Number));
            const opaco = c => c.length < 4 || c[3] > 0.4;
            const claro = c => opaco(c) && Math.min(c[0], c[1], c[2]) > 200;
            const brillo = c => 0.299 * c[0] + 0.587 * c[1] + 0.114 * c[2];
            const fondoOscuro = el => {
                for (; el && el !== document.body; el = el.parentElement) {
                    const s = getComputedStyle(el);
                    const c = colores(s.backgroundColor + s.backgroundImage).find(opaco);
                    if (c) return brillo(c) < 110;
                }
                return true;
            };
            const contenido = () => Array.from(document.querySelectorAll('body *:not(input):not(select):not(textarea):not(option):not(canvas):not(img):not(script):not(style)'))
                .filter(el => !el.closest('#esSidebar, .navbar, .pageload-skeleton, .swal2-container'));

            const marcarClaros = () => {
                if (root.getAttribute('data-theme') !== 'dark') {
                    document.querySelectorAll('[data-es-color]').forEach(el => {
                        el.style.color = el.dataset.esColor;
                        el.removeAttribute('data-es-color');
                    });
                    return;
                }
                // 1. fondos claros, lisos o con degradado
                contenido().forEach(el => {
                    // los cuadritos de color de las leyendas se dejan como están
                    if (el.offsetWidth !== 0 && el.offsetWidth < 24) return;
                    const s = getComputedStyle(el);
                    const degradado = colores(s.backgroundImage).some(claro);
                    const liso = !el.matches('.btn') && colores(s.backgroundColor).some(claro);
                    if (degradado || liso) el.classList.add('es-claro');
                });
                // 2. textos oscuros que quedaron sobre fondo oscuro
                contenido().forEach(el => {
                    const conTexto = el.tagName === 'I' || Array.from(el.childNodes).some(n => n.nodeType === 3 && n.textContent.trim());
                    if (!conTexto) return;
                    const c = colores(getComputedStyle(el).color)[0];
                    if (!c || brillo(c) > 110 || !fondoOscuro(el)) return;
                    el.dataset.esColor = el.style.color;
                    el.style.setProperty('color', '#e4e9ee', 'important');
                });
            };
            let pendiente;
            new MutationObserver(() => {
                clearTimeout(pendiente);
                pendiente = setTimeout(marcarClaros, 100);
            }).observe(document.body, { childList: true, subtree: true });
            window.addEventListener('load', marcarClaros);
            marcarClaros();

            themeBtn.addEventListener('click', function () {
                const dark = root.getAttribute('data-theme') !== 'dark';
                root.setAttribute('data-theme', dark ? 'dark' : 'light');
                try { localStorage.setItem('es-theme', dark ? 'dark' : 'light'); } catch (e) {}
                paintIcon();
                marcarClaros();
                setTimeout(marcarClaros, 400); // al terminar las transiciones de color
            });

            const modal = document.getElementById('modalSistema');
            const infoBtn = document.querySelector('.info-float-btn');

            if (modal && infoBtn) {
                modal.addEventListener('show.bs.modal', function () {
                    infoBtn.classList.add('hide-btn');
                });

                modal.addEventListener('hidden.bs.modal', function () {
                    infoBtn.classList.remove('hide-btn');
                });
            }
        });
    </script>

</body>
</html>