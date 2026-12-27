// Modo claro / oscuro, compartido por app.blade.php y adminapp.blade.php
(function () {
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
                .filter(el => !el.closest('#esSidebar, #sidebar, .navbar, .pageload-skeleton, .swal2-container'));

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
})();