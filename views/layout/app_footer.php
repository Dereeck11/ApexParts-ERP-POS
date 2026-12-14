<?php
if (!empty($GLOBALS['APEX_PARTIAL'])) {
    return;
}
$apexRoute = isset($_GET['url']) ? (string) $_GET['url'] : 'dashboard';
?>
    </main>

    <div id="apex-spa-curtain" class="apex-spa-curtain" aria-hidden="true"></div>

    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }

        document.addEventListener('click', (e) => {
            const sidebar = document.querySelector('.sidebar');
            if (!sidebar) return;
            const toggles = document.querySelectorAll('.menu-toggle');
            const clickedToggle = Array.from(toggles).some(t => t.contains(e.target));
            if (window.innerWidth <= 1024 &&
                sidebar.classList.contains('active') &&
                !sidebar.contains(e.target) &&
                !clickedToggle) {
                sidebar.classList.remove('active');
            }
        });

        function actualizarBurbujaSidebar() {
            try {
                const carrito = JSON.parse(localStorage.getItem('carrito')) || [];
                const badge = document.getElementById('cart-count');
                if (badge) {
                    const totalItems = carrito.length;
                    if (totalItems > 0) {
                        badge.innerText = totalItems;
                        badge.style.display = 'inline-block';
                        badge.animate(
                            [{ transform: 'scale(1)' }, { transform: 'scale(1.2)' }, { transform: 'scale(1)' }],
                            { duration: 200 }
                        );
                    } else {
                        badge.style.display = 'none';
                    }
                }
            } catch (e) {
                console.error('Error al sincronizar burbuja');
            }
        }

        document.addEventListener('DOMContentLoaded', actualizarBurbujaSidebar);
        window.addEventListener('storage', (e) => {
            if (e.key === 'carrito') actualizarBurbujaSidebar();
        });
        setInterval(actualizarBurbujaSidebar, 1500);

        (function () {
            const SPA_ROUTES = new Set([
                'dashboard', 'usuarios', 'empleados', 'clientes', 'proveedores', 'inventario',
                'productos', 'factura', 'reporte-ventas', 'cuadrar-caja', 'movimientos', 'ventas', 'configuracion'
            ]);

            const main = document.getElementById('apex-main');
            const curtain = document.getElementById('apex-spa-curtain');
            if (!main) return;

            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            function setActiveNav(route) {
                document.querySelectorAll('.nav-item').forEach((li) => {
                    li.classList.remove('active');
                });
                const link = document.querySelector('.nav-link[data-apex-route="' + route + '"]');
                if (link && link.closest('.nav-item')) {
                    link.closest('.nav-item').classList.add('active');
                }
            }

            function buildPartialUrl(route) {
                const sep = route.indexOf('?') >= 0 ? '&' : '?';
                return route + sep + 'partial=1';
            }

            function injectFragmentHtml(raw, activeRoute) {
                const doc = new DOMParser().parseFromString(raw, 'text/html');
                const scripts = Array.from(doc.querySelectorAll('script'));
                scripts.forEach((s) => s.remove());
                main.innerHTML = doc.body.innerHTML;
                scripts.forEach((oldScript) => {
                    const s = document.createElement('script');
                    Array.from(oldScript.attributes).forEach((attr) => {
                        s.setAttribute(attr.name, attr.value);
                    });
                    if (oldScript.src) {
                        s.src = oldScript.src;
                        s.async = false;
                    } else {
                        s.textContent = oldScript.textContent;
                    }
                    document.body.appendChild(s);
                    s.remove();
                });
                const key = (activeRoute || 'dashboard').split('?')[0];
                setActiveNav(key);
                window.dispatchEvent(new CustomEvent('apex:contentloaded', { bubbles: true }));
            }

            async function navigate(route, { push = true, skipAnim = false } = {}) {
                const baseRoute = route.split('?')[0];
                if (!SPA_ROUTES.has(baseRoute)) {
                    window.location.href = route;
                    return;
                }

                const url = buildPartialUrl(route);
                if (curtain) {
                    curtain.classList.add('apex-spa-curtain--on');
                }
                main.classList.add('apex-spa-main--loading');
                if (!prefersReduced && !skipAnim) {
                    main.classList.add('apex-spa-main--out');
                }

                try {
                    const res = await fetch(url, {
                        method: 'GET',
                        credentials: 'same-origin',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            Accept: 'text/html'
                        }
                    });

                    const raw = await res.text();

                    if (res.status === 401) {
                        try {
                            const j = JSON.parse(raw);
                            if (j && j.login) {
                                window.location.href = 'login';
                                return;
                            }
                        } catch (_) {}
                        window.location.href = 'login';
                        return;
                    }

                    if (res.redirected && res.url && res.url.indexOf('login') !== -1) {
                        window.location.href = res.url;
                        return;
                    }

                    const applyHtml = () => {
                        injectFragmentHtml(raw, baseRoute);
                    };

                    if (!prefersReduced && document.startViewTransition) {
                        await document.startViewTransition(() => applyHtml()).finished;
                    } else {
                        applyHtml();
                    }
                } catch (err) {
                    console.error(err);
                    window.location.href = route;
                    return;
                } finally {
                    main.classList.remove('apex-spa-main--loading', 'apex-spa-main--out');
                    if (curtain) curtain.classList.remove('apex-spa-curtain--on');
                }

                if (push) {
                    history.pushState({ apexRoute: baseRoute }, '', route);
                }

                window.scrollTo({ top: 0, behavior: prefersReduced ? 'auto' : 'smooth' });
                try {
                    main.focus({ preventScroll: true });
                } catch (_) {}
            }

            document.querySelectorAll('.nav-link[data-apex-route]').forEach((a) => {
                a.addEventListener('click', (e) => {
                    if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
                    const route = a.getAttribute('data-apex-route');
                    if (!route || route === 'logout') return;
                    const href = a.getAttribute('href');
                    if (!href || href === '#') return;
                    e.preventDefault();
                    navigate(href, { push: true });
                });
            });

            window.addEventListener('popstate', () => {
                let path = location.pathname.replace(/\/+$/, '');
                const parts = path.split('/').filter(Boolean);
                let seg = parts.length ? parts[parts.length - 1] : 'dashboard';
                if (seg === 'index.php') seg = 'dashboard';
                const qs = location.search || '';
                navigate(seg + qs, { push: false, skipAnim: prefersReduced });
            });

            const initial = <?= json_encode($apexRoute) ?>;
            if (!history.state || !history.state.apexRoute) {
                history.replaceState({ apexRoute: String(initial).split('?')[0] }, '', location.href);
            }
            setActiveNav(String(initial).split('?')[0]);
        })();
    </script>
</body>
</html>
