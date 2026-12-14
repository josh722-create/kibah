/**
 * Galería de la ficha (RF-40) y visor a pantalla completa (RF-41).
 *
 * Entrada: [data-gallery] con enlaces a[data-gallery-index] (cada uno apunta a su imagen: sin JS se abre la foto).
 * - Móvil: la lista es un carrusel con desplazamiento horizontal; el contador «1 / N» sigue la foto visible.
 * - Clic en una foto o en «Ver las N fotos»: abre un <dialog> con la foto grande, anterior/siguiente,
 *   contador, teclado (← → Esc) y deslizamiento táctil (desplazamiento horizontal con snap).
 * Al cerrar, el foco vuelve al enlace que abrió el visor.
 * Sin integración con backend (las imágenes vienen en el HTML).
 */
let lightbox;

function buildLightbox(images) {
  const dlg = document.createElement('dialog');
  dlg.className = 'lightbox';
  dlg.setAttribute('aria-label', 'Fotografías de la propiedad');
  dlg.innerHTML = `
    <div class="lightbox__bar">
      <p class="lightbox__count numeric" aria-live="polite"><span data-lb-current>1</span> / ${images.length}</p>
      <button class="lightbox__btn" type="button" data-lb-close><span class="visually-hidden">Cerrar</span><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
    </div>
    <ul class="lightbox__track" data-lb-track>
      ${images.map((im, i) => `<li class="lightbox__slide"><img src="${im.src}" alt="${im.alt.replace(/"/g, '&quot;')}" loading="${i < 2 ? 'eager' : 'lazy'}" decoding="async"></li>`).join('')}
    </ul>
    <button class="lightbox__btn lightbox__nav lightbox__nav--prev" type="button" data-lb-prev><span class="visually-hidden">Foto anterior</span><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15 5l-7 7 7 7"/></svg></button>
    <button class="lightbox__btn lightbox__nav lightbox__nav--next" type="button" data-lb-next><span class="visually-hidden">Foto siguiente</span><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M9 5l7 7-7 7"/></svg></button>`;
  document.body.append(dlg);

  const track = dlg.querySelector('[data-lb-track]');
  const current = dlg.querySelector('[data-lb-current]');
  const smooth = () => (matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth');
  const index = () => Math.round(track.scrollLeft / track.clientWidth);
  const go = (i, behavior = smooth()) => {
    const n = Math.max(0, Math.min(images.length - 1, i));
    track.scrollTo({ left: n * track.clientWidth, behavior });
    current.textContent = String(n + 1);
  };
  track.addEventListener('scroll', () => { current.textContent = String(index() + 1); }, { passive: true });
  dlg.querySelector('[data-lb-prev]').addEventListener('click', () => go(index() - 1));
  dlg.querySelector('[data-lb-next]').addEventListener('click', () => go(index() + 1));
  dlg.querySelector('[data-lb-close]').addEventListener('click', () => dlg.close());
  dlg.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft') { e.preventDefault(); go(index() - 1); }
    if (e.key === 'ArrowRight') { e.preventDefault(); go(index() + 1); }
  });
  dlg.addEventListener('close', () => document.documentElement.classList.remove('has-dialog'));
  return { dlg, go };
}

export function initGallery(root) {
  if (!root) return;
  const links = [...root.querySelectorAll('.ficha-gallery__item a[data-gallery-index]')];
  const images = links.map((a) => { const img = a.querySelector('img'); return { src: img.currentSrc || img.src, alt: img.alt }; });
  if (!images.length) return;

  // Contador del carrusel móvil
  const track = root.querySelector('[data-gallery-track]');
  const counter = root.querySelector('[data-gallery-current]');
  track?.addEventListener('scroll', () => {
    const first = track.firstElementChild;
    if (!first || !counter) return;
    counter.textContent = String(Math.round(track.scrollLeft / first.getBoundingClientRect().width) + 1);
  }, { passive: true });

  if (typeof HTMLDialogElement === 'undefined') return;   // sin <dialog>: los enlaces abren la imagen
  root.addEventListener('click', (e) => {
    const link = e.target.closest('a[data-gallery-index]');
    if (!link || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey) return;
    e.preventDefault();
    lightbox ??= buildLightbox(images);
    const { dlg, go } = lightbox;
    document.documentElement.classList.add('has-dialog');
    dlg.showModal();
    go(Number(link.dataset.galleryIndex), 'auto');
    dlg.querySelector('[data-lb-next]').focus();
    dlg.addEventListener('close', () => link.focus(), { once: true });
  });
}
