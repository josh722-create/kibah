<header class="site-header">
  <nav class="container site-header__bar" aria-label="Principal">
    <button class="site-header__toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="Menú">
      <span class="site-header__toggle-icon" aria-hidden="true"><span></span><span></span><span></span></span>
    </button>
    <ul class="site-header__list site-header__list--start">
      <li><a class="site-header__link" href="/propiedades">Propiedades</a></li>
      <li><a class="site-header__link" href="/propiedades?estatus=preventa">Preventas</a></li>
      <li><a class="site-header__link" href="/#zonas">Zonas</a></li>
    </ul>
    <a class="site-header__logo" href="/" aria-label="KIBAH, inicio"><svg class="logo" viewBox="12 21 825 174" aria-hidden="true" focusable="false"><g fill="currentColor" fill-rule="evenodd"><path d="M12 21H44V101L114 21H156L102 83L198 195H155L79 107L12 176Z M63 162H96V195H63Z"/><path d="M227 23H262V195H227Z"/><path d="M311 23H383C416 23 437 42 437 70C437 87 429 99 416 107C435 115 445 129 445 148C445 177 423 195 390 195H311Z M345 53V94H382C396 94 405 86 405 73C405 61 396 53 382 53Z M345 123V165H386C400 165 409 157 409 144C409 131 400 123 386 123Z"/><path d="M473 195L543 23H581L651 195H613L598 157H524L508 195Z M536 126H586L561 63Z"/><path d="M687 23H722V93H802V23H837V195H802V125H722V195H687Z"/></g></svg></a>
    <ul class="site-header__list site-header__list--end">
      <li class="site-header__item">
        <button class="site-header__link" type="button" data-submenu-toggle aria-expanded="false" aria-controls="submenu-servicios">Servicios</button>
        <ul class="site-header__submenu" id="submenu-servicios" hidden>
          <li><a href="/contacto?motivo=vender" data-contact-reason="vender">Vende tu propiedad</a></li>
          <li><a href="/contacto?motivo=desarrollador" data-contact-reason="desarrollador">Servicios para desarrolladores</a></li>
          {{-- KIBAH Marketing: único acceso, discreto. Se habilita (quitar hidden y poner href) cuando exista /marketing/ (RF-07, D-05). --}}
          <li hidden><a class="is-discreet" data-future-href="/marketing/">KIBAH Marketing</a></li>
        </ul>
      </li>
      <li><a class="site-header__link" href="/#somos">Nosotros</a></li>
      <li><a class="site-header__link" href="/contacto">Contacto</a></li>
      {{-- Destacados (RF-32): el corazón guarda propiedades en el perfil; components/favorite.js pinta el número. --}}
      <li><a class="site-header__link site-header__fav" href="/destacados" data-fav-link aria-label="Destacados"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/></svg><span class="site-header__count" data-fav-count></span></a></li>
    </ul>
    <a class="site-header__search-mobile" href="/#buscar" aria-label="Buscar propiedades" data-search-link><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5 21 21"/></svg></a>
  </nav>
  <div class="mobile-menu" id="mobile-menu" hidden>
    <ul class="mobile-menu__list">
      <li><a href="/propiedades">Propiedades</a></li>
      <li><a href="/propiedades?estatus=preventa">Preventas</a></li>
      <li><a href="/#zonas">Zonas</a></li>
      <li><a href="/#somos">Nosotros</a></li>
      <li><a href="/contacto">Contacto</a></li>
      <li><a href="/destacados">Destacados</a></li>
    </ul>
    <div class="mobile-menu__group">
      <p class="eyebrow">Servicios</p>
      <ul class="mobile-menu__list">
        <li><a href="/contacto?motivo=vender" data-contact-reason="vender">Vende tu propiedad</a></li>
        <li><a href="/contacto?motivo=desarrollador" data-contact-reason="desarrollador">Servicios para desarrolladores</a></li>
        <li hidden><a data-future-href="/marketing/">KIBAH Marketing</a></li>
      </ul>
    </div>
  </div>
</header>
