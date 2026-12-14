<footer class="site-footer">
  <div class="container">
    <div class="site-footer__main">
      <div class="site-footer__contact">
        <p class="site-footer__name">KIBAH</p>
        <ul class="site-footer__info"><li>Ciudad de México</li><li><a href="tel:{{ config('kibah.telefono_href') }}">{{ config('kibah.telefono') }}</a></li><li><a href="mailto:{{ config('kibah.correo') }}">{{ config('kibah.correo') }}</a></li></ul>
        <div class="site-footer__actions">
          <a class="button button--light" href="/contacto">Contáctanos</a>
          <a class="button button--outline" href="/contacto?motivo=vender" data-contact-reason="vender">Vende tu propiedad</a>
        </div>
      </div>
      <nav class="site-footer__groups" aria-label="Pie de página">
        <details class="site-footer__group" open>
          <summary><h2 id="f-comprar">Comprar</h2></summary>
          <ul aria-labelledby="f-comprar"><li><a href="/propiedades">Propiedades</a></li><li><a href="/propiedades?estatus=preventa">Preventas</a></li><li><a href="/#high-end">High End Selection</a></li></ul>
        </details>
        <details class="site-footer__group" open>
          <summary><h2 id="f-zonas">Zonas</h2></summary>
          <ul aria-labelledby="f-zonas">@foreach ($footerZones as $zona)<li><a href="/propiedades?zona={{ $zona['id'] }}">{{ $zona['name'] }}</a></li>@endforeach</ul>
        </details>
        <details class="site-footer__group" open>
          <summary><h2 id="f-servicios">Servicios</h2></summary>
          <ul aria-labelledby="f-servicios"><li><a href="/contacto?motivo=vender" data-contact-reason="vender">Vende tu propiedad</a></li><li><a href="/contacto?motivo=desarrollador" data-contact-reason="desarrollador">Para desarrolladores</a></li></ul>
        </details>
        <details class="site-footer__group" open>
          <summary><h2 id="f-kibah">Empresa</h2></summary>
          <ul aria-labelledby="f-kibah"><li><a href="/#somos">Nosotros</a></li><li><a href="/contacto?motivo=empleo" data-contact-reason="empleo">Trabaja con nosotros</a></li><li><a href="/contacto">Contacto</a></li></ul>
        </details>
        <details class="site-footer__group" open>
          <summary><h2 id="f-legal">Legal</h2></summary>
          <ul aria-labelledby="f-legal"><li><a href="/legal/aviso-de-privacidad">Aviso de privacidad</a></li></ul>
        </details>
      </nav>
    </div>
    <div class="site-footer__bottom">
      <div class="site-footer__meta">
        {{-- Redes de KIBAH: las pinta js/components/site-footer.js desde public/js/data/mock/social.json. --}}
        <div class="site-footer__social" data-footer-social hidden></div>
        <p class="site-footer__copy">© {{ date('Y') }} KIBAH Inmobiliaria Digital, S.A. de C.V.</p>
      </div>
      <div class="site-footer__legal">
        <p class="site-footer__note">Precios sujetos a cambio sin previo aviso. Imágenes, superficies y características ilustrativas; no constituyen una oferta vinculante. <em>(Texto legal provisional, pendiente de validación.)</em></p>
        <a href="#">Volver arriba ↑</a>
      </div>
    </div>
    <div class="site-footer__mark" aria-hidden="true"><svg viewBox="12 21 825 174" focusable="false"><g fill="currentColor" fill-rule="evenodd"><path d="M12 21H44V101L114 21H156L102 83L198 195H155L79 107L12 176Z M63 162H96V195H63Z"/><path d="M227 23H262V195H227Z"/><path d="M311 23H383C416 23 437 42 437 70C437 87 429 99 416 107C435 115 445 129 445 148C445 177 423 195 390 195H311Z M345 53V94H382C396 94 405 86 405 73C405 61 396 53 382 53Z M345 123V165H386C400 165 409 157 409 144C409 131 400 123 386 123Z"/><path d="M473 195L543 23H581L651 195H613L598 157H524L508 195Z M536 126H586L561 63Z"/><path d="M687 23H722V93H802V23H837V195H802V125H722V195H687Z"/></g></svg></div>
  </div>
</footer>
