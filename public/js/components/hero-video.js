/**
 * Video de fondo de una portada, con versión por dispositivo (desktop 16:9 y mobile 9:16).
 *
 * Entrada: contenedor [data-hero-video] con
 *  - un <picture> de respaldo (póster por dispositivo, mismo criterio de medios que el video);
 *  - un <video muted loop playsinline preload="none"> SIN <source> en el HTML. Sus fuentes se declaran en
 *    data-src-desktop-webm / -mp4 y data-src-mobile-webm / -mp4, y la consulta que elige la versión móvil
 *    en data-media-mobile (por defecto «(max-aspect-ratio: 1/1)»: hero vertical);
 *  - un botón [data-hero-video-toggle] con un [data-hero-video-label].
 *
 * Salida y comportamiento:
 *  - Solo se insertan las <source> de la versión que corresponde: el navegador descarga un único video.
 *  - Reproducción automática sin audio, en bucle. Si el navegador la bloquea, queda el póster y el botón
 *    ofrece «Reproducir video».
 *  - prefers-reduced-motion o ahorro de datos: no se reproduce ni se descarga; el botón permite iniciarlo.
 *  - Si cambia la orientación y con ello la versión, se cambian las fuentes conservando el estado.
 *  - Si el archivo falla, se queda el póster sin errores visibles.
 * Sin datos de video (atributos vacíos) solo se ve la imagen y el botón no aparece.
 * Integración: archivos en assets/video/hero/ (ver docs/recursos-portada-c.md); producción en tools/video/.
 */
export function initHeroVideo(root) {
  const video = root?.querySelector('video');
  const toggle = root?.querySelector('[data-hero-video-toggle]');
  if (!video || !toggle) return;

  const d = video.dataset;
  const variants = {
    desktop: [['webm', d.srcDesktopWebm], ['mp4', d.srcDesktopMp4]].filter(([, src]) => src),
    mobile: [['webm', d.srcMobileWebm], ['mp4', d.srcMobileMp4]].filter(([, src]) => src),
  };
  if (!variants.desktop.length && !variants.mobile.length) return; // sin video: queda la fotografía

  const mobileQuery = window.matchMedia(d.mediaMobile || '(max-aspect-ratio: 1/1)');
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  const saveData = navigator.connection?.saveData === true;
  const label = toggle.querySelector('[data-hero-video-label]');
  let loaded = null; // versión cuyas fuentes están en el <video>

  const current = () => {
    const wanted = mobileQuery.matches ? 'mobile' : 'desktop';
    return variants[wanted].length ? wanted : (wanted === 'mobile' ? 'desktop' : 'mobile');
  };

  const setState = (playing) => {
    if (playing) root.classList.add('is-playing');   // en pausa se queda el fotograma, no vuelve el póster
    toggle.dataset.state = playing ? 'playing' : 'paused';
    if (label) label.textContent = playing ? 'Pausar video' : 'Reproducir video';
  };

  const load = () => {
    const v = current();
    if (loaded === v) return;
    loaded = v;
    root.classList.remove('is-playing');
    video.innerHTML = variants[v].map(([type, src]) => `<source src="${src}" type="video/${type}">`).join('');
    video.load();
  };

  const play = () => {
    load();
    video.play().then(() => setState(true)).catch(() => setState(false));
  };

  video.addEventListener('error', () => { root.classList.remove('is-playing'); toggle.hidden = true; }, true);
  toggle.addEventListener('click', () => (video.paused ? play() : (video.pause(), setState(false))));

  // Giro del dispositivo: si cambia la versión y ya había video, se cambia conservando el estado.
  mobileQuery.addEventListener('change', () => {
    if (!loaded || loaded === current()) return;
    const wasPlaying = !video.paused;
    load();
    if (wasPlaying) play();
  });

  toggle.hidden = false;
  if (reduced.matches || saveData) setState(false);
  else play();
}
