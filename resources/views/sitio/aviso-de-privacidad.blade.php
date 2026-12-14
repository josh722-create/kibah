@extends('layouts.sitio')

@section('page', 'legal')
@section('title', 'Aviso de privacidad · KIBAH')
@section('description', 'Cómo KIBAH Inmobiliaria Digital, S.A. de C.V. trata los datos personales que compartes en este sitio y cómo ejercer tus derechos ARCO.')


@section('content')
<main id="contenido" class="legal">
  <div class="container">
    <nav class="breadcrumb" aria-label="Ruta de navegación">
      <ol><li><a href="/">Inicio</a></li><li aria-current="page">Aviso de privacidad</li></ol>
    </nav>
    <article class="legal__article">
      <header class="legal__head">
        <h1 class="legal__title">Aviso de privacidad</h1>
      </header>
      <p class="legal__intro">En KIBAH Inmobiliaria Digital, S.A. de C.V. cuidamos los datos personales que nos compartes en este sitio. Este aviso explica qué datos recabamos, para qué los usamos, con quién podríamos compartirlos y cómo puedes ejercer tus derechos, conforme a la Ley Federal de Protección de Datos Personales en Posesión de los Particulares.</p>

<section class="legal__section" aria-labelledby="l-responsable">
  <h2 id="l-responsable">1. Responsable de tus datos</h2>
  <p><strong>KIBAH Inmobiliaria Digital, S.A. de C.V.</strong> (en adelante, «KIBAH») es responsable del tratamiento de tus datos personales.</p>
  <ul>
    <li>Domicilio: Panamá 36, colonia Las Américas, C.P. 58270, Morelia, Michoacán, México.</li>
    <li>Correo para temas de privacidad: <a href="mailto:{{ config('kibah.correo') }}">{{ config('kibah.correo') }}</a>.</li>
    <li>Teléfono: <a href="tel:{{ config('kibah.telefono_href') }}">{{ config('kibah.telefono') }}</a>.</li>
  </ul>
</section>

<section class="legal__section" aria-labelledby="l-datos">
  <h2 id="l-datos">2. Datos que recabamos</h2>
  <p>Solo recabamos los datos que tú nos das al llenar un formulario del sitio:</p>
  <ul>
    <li><strong>Identificación y contacto:</strong> nombre, teléfono y correo electrónico.</li>
    <li><strong>Sobre tu solicitud:</strong> el motivo de contacto (comprar, vender, preventa, servicios para desarrolladores, empleo u otro), la propiedad o preventa que te interesa, la tipología, la fecha y el horario que prefieres para una visita o llamada, y el mensaje que escribas.</li>
    <li><strong>Si quieres vender:</strong> la información sobre tu inmueble que decidas compartirnos.</li>
    <li><strong>Si te interesa trabajar con nosotros:</strong> la información profesional que incluyas en tu mensaje.</li>
  </ul>
  <p>No te pedimos datos personales sensibles (por ejemplo, de salud, creencias u origen) ni datos bancarios a través del sitio. Te pedimos no incluirlos en tus mensajes.</p>
</section>

<section class="legal__section" aria-labelledby="l-finalidades">
  <h2 id="l-finalidades">3. Para qué usamos tus datos</h2>
  <p><strong>Finalidades necesarias</strong>, que dan origen a la relación contigo:</p>
  <ul>
    <li>Atender tu solicitud y ponernos en contacto contigo por teléfono, WhatsApp o correo.</li>
    <li>Agendar y confirmar visitas a propiedades o citas en la sala de ventas de una preventa.</li>
    <li>Enviarte la información que pediste: precios, disponibilidad, planos o características de una propiedad o preventa.</li>
    <li>Asesorarte si quieres vender tu propiedad, y valorar y comercializar el inmueble si así lo acordamos.</li>
    <li>Atender a desarrolladores interesados en nuestros servicios de comercialización.</li>
    <li>Evaluar tu perfil si te postulas para trabajar en KIBAH.</li>
    <li>Dar seguimiento a tu solicitud y llevar un registro de nuestras comunicaciones contigo.</li>
  </ul>
  <p><strong>Finalidades adicionales</strong>, que no son necesarias para atenderte:</p>
  <ul>
    <li>Enviarte novedades de propiedades y preventas por correo, solo si marcaste la casilla correspondiente en el formulario.</li>
  </ul>
  <p>Si no quieres que usemos tus datos para la finalidad adicional, no marques esa casilla o escríbenos en cualquier momento al correo de la sección 1. Negarte no afecta la atención de tu solicitud.</p>
</section>

<section class="legal__section" aria-labelledby="l-transferencias">
  <h2 id="l-transferencias">4. Con quién compartimos tus datos</h2>
  <p>Podemos apoyarnos en proveedores que tratan datos por cuenta nuestra (por ejemplo, alojamiento del sitio, correo electrónico o sistemas de gestión de clientes). Están obligados a usarlos solo para prestarnos el servicio y a protegerlos.</p>
  <p>Si solicitas información de una preventa, podemos compartir tu nombre y tus datos de contacto con el desarrollador de ese proyecto para que te dé precios, disponibilidad y seguimiento. No compartimos tus datos con otros terceros sin tu consentimiento, salvo en los casos que la ley permite o cuando una autoridad competente lo requiera.</p>
</section>

<section class="legal__section" aria-labelledby="l-arco">
  <h2 id="l-arco">5. Tus derechos ARCO y cómo revocar tu consentimiento</h2>
  <p>Tienes derecho a <strong>acceder</strong> a tus datos, <strong>rectificarlos</strong> si son inexactos, <strong>cancelarlos</strong> cuando consideres que no se usan conforme a la ley y <strong>oponerte</strong> a su uso para fines específicos. También puedes revocar el consentimiento que nos hayas dado.</p>
  <p>Para hacerlo, envía un correo a la dirección de la sección 1 con:</p>
  <ol>
    <li>Tu nombre y un medio para responderte.</li>
    <li>Una copia de tu identificación oficial o, si actúas en nombre de otra persona, el documento que acredite la representación.</li>
    <li>La descripción clara de los datos y del derecho que quieres ejercer.</li>
    <li>Cualquier documento que ayude a localizar tus datos.</li>
  </ol>
  <p>Te responderemos dentro de los 20 días hábiles siguientes a la recepción de tu solicitud por el mismo medio, y si procede, la haremos efectiva dentro de los plazos que marca la ley.</p>
</section>

<section class="legal__section" aria-labelledby="l-limitar">
  <h2 id="l-limitar">6. Cómo limitar el uso de tus datos</h2>
  <p>Puedes pedirnos dejar de recibir comunicaciones escribiendo al correo de la sección 1. También puedes inscribirte en el Registro Público para Evitar Publicidad (REPEP) de la Procuraduría Federal del Consumidor.</p>
</section>

<section class="legal__section" aria-labelledby="l-cookies">
  <h2 id="l-cookies">7. Cookies y tecnologías similares</h2>
  <p>Este sitio <strong>no usa cookies</strong> propias ni de analítica o publicidad.</p>
  <p>Los videos de recorridos se muestran desde YouTube (youtube-nocookie.com) y solo se cargan cuando pulsas «Ver recorrido». A partir de ese momento, YouTube puede usar sus propias tecnologías conforme a su política de privacidad. Los enlaces a redes sociales te llevan a sitios de terceros con sus propios avisos.</p>
  <p>Si en el futuro usamos herramientas de medición, actualizaremos esta sección y, cuando corresponda, te pediremos tu consentimiento.</p>
</section>

<section class="legal__section" aria-labelledby="l-menores">
  <h2 id="l-menores">8. Menores de edad</h2>
  <p>Este sitio está dirigido a personas mayores de edad. No recabamos a sabiendas datos de menores.</p>
</section>

<section class="legal__section" aria-labelledby="l-cambios">
  <h2 id="l-cambios">9. Cambios a este aviso</h2>
  <p>Podemos actualizar este aviso por cambios en la ley, en nuestros servicios o en nuestras prácticas. Publicaremos la versión vigente en esta página con su fecha de actualización.</p>
  <p>Si consideras que tu derecho a la protección de datos personales ha sido vulnerado, puedes acudir a la autoridad competente en la materia.</p>
</section>

<p class="legal__date">Última actualización: 8 de diciembre de 2026.</p>
    </article>
  </div>
</main>
@endsection
