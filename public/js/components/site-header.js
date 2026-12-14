/**
 * Encabezado: menú móvil (pantalla completa), submenú "Servicios" (disclosure), estado al hacer scroll
 * enlace de búsqueda móvil y contador de favoritos. Sin estado global: todo se lee del propio marcado.
 * Entrada: elemento .site-header con [data-menu-toggle], #mobile-menu, [data-submenu-toggle],
 * [data-search-link] (href con #buscar: si la página tiene buscador lo enfoca; si no, navega) y [data-fav-count].
 */

/**
 * Marca con aria-current="page" los enlaces (escritorio y menú móvil) que apuntan a la página actual.
 * Coincide la ruta; si el enlace lleva parámetros (p. ej. ?estatus=preventa), deben estar todos en la URL,
 * y gana el enlace más específico. Los enlaces a anclas (#zonas) y la portada no se marcan.
 */
function markCurrent(header) {
  const here = new URL(location.href);
  if (here.pathname === '/') return;
  const score = (a) => {
    const url = new URL(a.href, here);
    if (url.hash || url.origin !== here.origin || url.pathname !== here.pathname) return -1;
    const params = [...url.searchParams];
    return params.every(([k, v]) => here.searchParams.get(k) === v) ? params.length : -1;
  };
  const links = [...header.querySelectorAll('a[href]')].map((a) => [a, score(a)]).filter(([, s]) => s >= 0);
  const best = Math.max(...links.map(([, s]) => s));
  links.filter(([, s]) => s === best).forEach(([a]) => a.setAttribute('aria-current', 'page'));
}

export function initSiteHeader(header) {
  if (!header) return;
  const toggle = header.querySelector('[data-menu-toggle]');
  const menu = header.querySelector('#mobile-menu');

  const setMenu = (open) => {
    toggle?.setAttribute('aria-expanded', String(open));
    if (menu) menu.hidden = !open;
    header.classList.toggle('is-menu-open', open);
    document.documentElement.style.overflow = open ? 'hidden' : '';
  };
  toggle?.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));
  menu?.addEventListener('click', (e) => { if (e.target.closest('a')) setMenu(false); });

  // Submenú de Servicios
  header.querySelectorAll('[data-submenu-toggle]').forEach((btn) => {
    const panel = document.getElementById(btn.getAttribute('aria-controls'));
    const set = (open) => { btn.setAttribute('aria-expanded', String(open)); panel.hidden = !open; };
    btn.addEventListener('click', () => set(btn.getAttribute('aria-expanded') !== 'true'));
    btn.parentElement.addEventListener('focusout', (e) => { if (!btn.parentElement.contains(e.relatedTarget)) set(false); });
    document.addEventListener('click', (e) => { if (!btn.parentElement.contains(e.target)) set(false); });
  });

  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    const openBtn = header.querySelector('[data-submenu-toggle][aria-expanded="true"]');
    if (openBtn) { openBtn.click(); openBtn.focus(); return; }
    if (toggle?.getAttribute('aria-expanded') === 'true') { setMenu(false); toggle.focus(); }
  });

  // Búsqueda (móvil): lleva al buscador de la página y enfoca su primer campo.
  // Sin buscador en la página, el enlace sigue su href normal.
  header.querySelectorAll('[data-search-link]').forEach((link) => {
    link.addEventListener('click', (e) => {
      const { hash } = new URL(link.href);
      const target = hash ? document.getElementById(hash.slice(1)) : null;
      const field = target?.querySelector('select, input');
      if (!field) return;
      e.preventDefault();
      setMenu(false);
      const smooth = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      target.scrollIntoView({ behavior: smooth ? 'smooth' : 'auto', block: 'center' });
      field.focus({ preventScroll: true });
    });
  });

  // Sección actual (RF-04). El marcado del encabezado es idéntico en todas las páginas
  // (partials/site-header.html); si el servidor ya marcó aria-current, se respeta.
  if (!header.querySelector('[aria-current="page"]')) markCurrent(header);

  // Estado al hacer scroll (sin escuchar scroll: un centinela al inicio de la página)
  const sentinel = document.createElement('div');
  sentinel.style.cssText = 'position:absolute;top:0;height:8px;width:1px;pointer-events:none';
  document.body.prepend(sentinel);
  new IntersectionObserver(([entry]) => header.classList.toggle('is-scrolled', !entry.isIntersecting)).observe(sentinel);
}
