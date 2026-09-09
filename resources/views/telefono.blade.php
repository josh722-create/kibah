@php
    // Número al que llama el botón flotante (Iñaki).
    $telefonoLlamada = '+525564217478';
@endphp

<style>
 /* Va encima del botón de WhatsApp (que mide 56px y está a 18px del borde). */
 .telefono-float{
  position: fixed;
  right: 18px;
  bottom: 86px;
  width: 56px;
  height: 56px;
  border-radius: 999px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: var(--color-primary, #0A2342);
  box-shadow: 0 10px 24px rgba(0,0,0,.25);
  z-index: 99999;
  transition: transform .2s ease, box-shadow .2s ease;
}

.telefono-float:hover{
  transform: translateY(-2px);
  box-shadow: 0 14px 30px rgba(0,0,0,.28);
}

.telefono-float svg{
  width: 26px;
  height: 26px;
  fill: #fff;
  display: block;
}

/* móvil */
@media (max-width: 480px){
  .telefono-float{ right: 14px; bottom: 78px; width: 54px; height: 54px; }
}
</style>
<a
  href="tel:{{ $telefonoLlamada }}"
  class="telefono-float"
  aria-label="Llamar a un asesor"
  title="Llamar"
>
  <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
    <path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1L6.6 10.8z"/>
  </svg>
</a>
