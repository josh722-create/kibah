/**
 * Reproductor de recorridos en ventana (High End Selection, RF-81: YouTube con fachada).
 *
 * Entrada: un contenedor con enlaces `a[data-video-id]` (las tarjetas de video-card.js).
 * Al pulsar un enlace abre un <dialog> nativo con el video de YouTube (dominio youtube-nocookie.com).
 * Nada de YouTube se carga antes del clic. Al cerrar se retira el iframe (el audio se detiene)
 * y el foco vuelve al enlace. Ctrl/Cmd/Mayús + clic o clic central conservan el enlace normal.
 * Sin JS, los enlaces abren el video en YouTube.
 * Integración: los IDs vendrán del CMS o de la API del canal; no requiere backend.
 */
let dialog;

function buildDialog() {
  dialog = document.createElement('dialog');
  dialog.className = 'video-dialog';
  dialog.innerHTML = `<div class="video-dialog__inner">
    <div class="video-dialog__bar">
      <p class="video-dialog__title"></p>
      <button class="video-dialog__close" type="button"><span class="visually-hidden">Cerrar video</span><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="1.5" fill="none"/></svg></button>
    </div>
    <div class="video-dialog__frame"></div>
    <a class="video-dialog__out link-arrow" target="_blank" rel="noopener">Ver en YouTube<span class="visually-hidden"> (se abre en una pestaña nueva)</span></a>
  </div>`;
  document.body.append(dialog);
  dialog.querySelector('.video-dialog__close').addEventListener('click', () => dialog.close());
  // Clic en el fondo (fuera del contenido) cierra
  dialog.addEventListener('click', (e) => { if (e.target === dialog) dialog.close(); });
  dialog.addEventListener('close', () => {
    dialog.querySelector('.video-dialog__frame').replaceChildren();
    document.documentElement.classList.remove('has-dialog');
  });
}

function open(link) {
  if (!dialog) buildDialog();
  const id = link.dataset.videoId;
  const title = link.dataset.videoTitle || link.firstChild?.textContent?.trim() || 'Recorrido en video';
  const iframe = document.createElement('iframe');
  iframe.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(id)}?autoplay=1&rel=0&modestbranding=1&playsinline=1`;
  iframe.title = title;
  iframe.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
  iframe.allowFullscreen = true;
  dialog.querySelector('.video-dialog__title').textContent = title;
  dialog.querySelector('.video-dialog__out').href = link.href;
  dialog.querySelector('.video-dialog__frame').replaceChildren(iframe);
  dialog.setAttribute('aria-label', title);
  document.documentElement.classList.add('has-dialog');
  dialog.showModal();
  dialog.querySelector('.video-dialog__close').focus();
}

export function initVideoDialog(root) {
  if (!root || typeof HTMLDialogElement === 'undefined') return;
  root.addEventListener('click', (e) => {
    const link = e.target.closest('a[data-video-id]');
    if (!link || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    e.preventDefault();
    open(link);
  });
}
