/**
 * Pie de página: acordeones en móvil, columnas abiertas en escritorio.
 *
 * Entrada: el elemento <footer class="site-footer"> con grupos <details class="site-footer__group">.
 * Los grupos vienen abiertos en el HTML para que, sin JS, todos los enlaces estén visibles.
 * En móvil (< 64em) se cierran al cargar; en escritorio se mantienen abiertos y su <summary>
 * sale del orden de tabulación porque ahí funciona solo como encabezado.
 * Redes de KIBAH: si el servicio social devuelve enlaces con URL, se pintan en [data-footer-social];
 * si no hay ninguno, el bloque queda oculto (D-05). Integración: las URLs vendrán de la configuración del sitio (Q-30).
 */
export function initSiteFooter(root) {
  if (!root) return;
  const groups = [...root.querySelectorAll('.site-footer__group')];
  if (!groups.length) return;
  const desktop = matchMedia('(min-width: 64em)');

  const sync = () => {
    groups.forEach((group) => {
      group.open = desktop.matches;
      group.querySelector('summary').tabIndex = desktop.matches ? -1 : 0;
    });
  };
  groups.forEach((group) => {
    group.querySelector('summary').addEventListener('click', (e) => { if (desktop.matches) e.preventDefault(); });
  });
  desktop.addEventListener('change', sync);
  sync();
  renderSocial(root.querySelector('[data-footer-social]'));
}

async function renderSocial(el) {
  if (!el) return;
  const [{ getSocialProfiles }, { renderSocialLinks }] = await Promise.all([
    import('../services/social.js'),
    import('./social-links.js'),
  ]);
  const [profile] = await getSocialProfiles({ ids: ['kibah'] });
  if (!profile) return;
  el.innerHTML = renderSocialLinks(profile, { iconOnly: true });
  el.hidden = false;
}
