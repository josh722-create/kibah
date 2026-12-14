/**
 * Página de inicio. Pide los datos a los servicios y pinta las secciones dinámicas.
 * Cada sección se pinta por separado: si una falla, las demás siguen funcionando.
 */
import { getSelection, getFeaturedDevelopments, getZones } from '../services/catalog.js';
import { getFeaturedVideos } from '../services/videos.js';
import { getSocialProfiles } from '../services/social.js';
import { renderSocialLinks } from '../components/social-links.js';
import { renderPropertyCard } from '../components/property-card.js';
import { renderDevelopmentCard } from '../components/development-card.js';
import { renderVideoCard } from '../components/video-card.js';
import { renderZoneIndex } from '../components/zone-index.js';
import { getTeam } from '../services/team.js';
import { renderTeamCard } from '../components/team-card.js';

const listItems = (items, render) => items.map((item) => `<li>${render(item)}</li>`).join('');

async function section(name, task) {
  try {
    await task();
  } catch (error) {
    console.error(`[inicio] No se pudo cargar la sección «${name}»`, error);
  }
}

export function initHome() {
  section('destacadas', async () => {
    const el = document.querySelector('[data-render="properties"]');
    if (el) el.innerHTML = listItems(await getSelection({ limit: 6 }), (p) => renderPropertyCard(p, { badge: true }));
  });

  section('zonas', async () => {
    const el = document.querySelector('[data-render="zones"]');
    if (el) renderZoneIndex(el, await getZones({ featured: true }));
  });

  section('preventas', async () => {
    const el = document.querySelector('[data-render="developments"]');
    if (el) el.innerHTML = listItems(await getFeaturedDevelopments({ limit: 3 }), renderDevelopmentCard);
  });

  section('high-end', async () => {
    const el = document.querySelector('[data-render="videos"]');
    if (el) {
      el.innerHTML = listItems(await getFeaturedVideos({ limit: 3 }), renderVideoCard);
      import('../components/video-dialog.js').then((m) => m.initVideoDialog(el));
    }
    // Compatibilidad con la portada A (evidencia): video principal + lista
    const main = document.querySelector('[data-render="video-main"]');
    const list = document.querySelector('[data-render="video-list"]');
    if (main || list) {
      const [first, ...rest] = await getFeaturedVideos({ limit: 3 });
      if (main && first) main.innerHTML = renderVideoCard(first);
      if (list) list.innerHTML = listItems(rest, renderVideoCard);
    }
  });

  // Nuestro equipo: sin datos, la sección no se muestra (D-05).
  section('equipo', async () => {
    const el = document.querySelector('[data-render="team"]');
    if (!el) return;
    const team = await getTeam();
    if (!team.length) { el.closest('section').hidden = true; return; }
    el.innerHTML = listItems(team, renderTeamCard);
  });

  // Redes de Iñaki Inmuebles bajo los recorridos (pág. 6). Solo las que tienen URL (D-05, Q-30).
  // Las de KIBAH se pintan en el pie (site-footer.js).
  section('redes', async () => {
    const el = document.querySelector('[data-render="social"]');
    if (!el) return;
    const [profile] = await getSocialProfiles({ ids: ['inaki'] });
    if (!profile) return;
    el.innerHTML = `<div class="social-links__intro">
        <p class="social-links__name">Sigue a <em>${profile.name}</em></p>
        <p class="social-links__text">Más recorridos por casas y departamentos de la Ciudad de México.</p>
      </div>
      ${renderSocialLinks(profile)}`;
    el.hidden = false;
  });
}
