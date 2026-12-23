<div class="es-overlay" id="esOverlay"></div>

<aside class="es-sidebar" id="esSidebar" aria-label="Menú principal">
    <div class="es-sidebar__header">
        <button type="button" class="es-btn" id="esToggle" aria-label="Expandir o contraer el menú" aria-controls="esSidebar" aria-expanded="false">
            <i class="fa-solid fa-bars"></i>
        </button>
        <img src="{{ asset('assets/img/entramados_horizontal1.png') }}" alt="Entramados">
    </div>

    <nav class="es-sidebar__nav">
        <a href="{{ route('legajo.create') }}" class="es-link {{ request()->routeIs('legajo.create') ? 'active' : '' }}" title="Crear Legajo">
            <i class="fa-solid fa-paperclip"></i> <span>Crear Legajo</span>
        </a>
        <a href="{{ route('legajos.index') }}" class="es-link {{ request()->routeIs('legajos.index') ? 'active' : '' }}" title="Legajos">
            <i class="fa-solid fa-folder"></i> <span>Legajos</span>
        </a>

        <div class="es-group">Estadísticas</div>
        <a href="{{ route('estadistica.legajos') }}" class="es-link {{ request()->routeIs('estadistica.legajos') ? 'active' : '' }}" title="De Legajos">
            <i class="fa-solid fa-chart-column"></i> <span>Legajos</span>
        </a>
        <a href="{{ route('estadistica.intervenciones') }}" class="es-link {{ request()->routeIs('estadistica.intervenciones') ? 'active' : '' }}" title="De Intervenciones">
            <i class="fa-solid fa-chart-line"></i> <span>Intervenciones</span>
        </a>

        <div class="es-group">Manuales</div>
        <a href="{{ asset('manuales/manual-usuario.pdf') }}" class="es-link" title="Manual de Usuario" download>
            <i class="fa-solid fa-book"></i> <span>Manual de Usuario</span>
        </a>
        @if(Auth::check() && Auth::user()->nivel_id == 4)
            <a href="{{ asset('manuales/manual-desarrollador.pdf') }}" class="es-link" title="Manual de Programador" download>
                <i class="fa-solid fa-code"></i> <span>Manual de Programador</span>
            </a>
        @endif

        @if(Auth::check() && in_array(Auth::user()->nivel_id, [2, 4]))
            <div class="es-group">Administración</div>
            <a href="{{ route('usuarios.pendientes') }}" class="es-link" title="Panel Administrador">
                <i class="fa-solid fa-gauge"></i> <span>Panel Administrador</span>
            </a>
        @endif
    </nav>

</aside>

<style>
    :root { --es-rail: 64px; --es-wide: 250px; }
    body { padding-left: var(--es-rail); transition: padding-left .25s; }
    .es-sidebar {
        position: fixed; top: 0; bottom: 0; left: 0; z-index: 1030;
        width: var(--es-rail); overflow: hidden;
        display: flex; flex-direction: column;
        background: #295f74; color: #fff;
        transition: width .25s;
    }
    .es-overlay { position: fixed; inset: 0; z-index: 1029; background: rgba(0,0,0,.45); display: none; }
    body.es-open .es-sidebar { width: var(--es-wide); }

    .es-sidebar__header {
        display: flex; align-items: center; flex-shrink: 0; height: 60px;
        border-bottom: 1px solid rgba(255,255,255,.15);
    }
    .es-sidebar__header img { max-width: 160px; max-height: 36px; margin-left: 8px; visibility: hidden; }
    body.es-open .es-sidebar__header img { visibility: visible; }
    .es-btn {
        width: var(--es-rail); flex-shrink: 0; height: 44px;
        background: none; border: 0; color: #fff; font-size: 1.3rem; cursor: pointer;
    }
    .es-sidebar__nav { flex: 1; overflow-x: hidden; overflow-y: auto; padding: 8px 0; }
    .es-group {
        padding: 14px 20px 4px; font-size: .8rem; white-space: nowrap;
        color: transparent; border-bottom: 1px solid rgba(255,255,255,.2);
    }
    body.es-open .es-group { color: rgba(255,255,255,.65); border-color: transparent; }
    .es-link {
        display: flex; align-items: center; height: 46px; white-space: nowrap;
        border-left: 4px solid transparent; color: #fff;
    }
    .es-link i { width: 56px; flex-shrink: 0; text-align: center; font-size: 1.1rem; }
    .es-link span { opacity: 0; transition: opacity .2s; }
    body.es-open .es-link span { opacity: 1; }
    .es-link:hover, .es-link.active {
        background: rgba(255,255,255,.12); color: #fff;
        text-decoration: none; border-left-color: #67A2F9;
    }

    @media (min-width: 992px) {
        body.es-open { padding-left: var(--es-wide); }
    }
    @media (max-width: 991.98px) {
        body.es-open .es-overlay { display: block; }
    }
    @media (prefers-reduced-motion: reduce) {
        body, .es-sidebar, .es-link span { transition: none; }
    }
</style>

<script>
    (function () {
        var btn = document.getElementById('esToggle');
        var overlay = document.getElementById('esOverlay');
        var desktop = window.matchMedia('(min-width: 992px)');

        function setOpen(open) {
            document.body.classList.toggle('es-open', open);
            btn.setAttribute('aria-expanded', open);
        }
        function save(open) {
            // solo se recuerda el estado en pantallas grandes
            if (!desktop.matches) return;
            try { localStorage.setItem('es-sidebar', open ? '1' : '0'); } catch (e) {}
        }

        try { if (desktop.matches && localStorage.getItem('es-sidebar') === '1') setOpen(true); } catch (e) {}

        btn.addEventListener('click', function () {
            var open = !document.body.classList.contains('es-open');
            setOpen(open);
            save(open);
        });
        overlay.addEventListener('click', function () { setOpen(false); });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !desktop.matches) setOpen(false);
        });
    })();
</script>