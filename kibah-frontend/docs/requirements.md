# KIBAH · Requerimientos

> Versión 0.2 · 7 dic 2026 · Fase 1: Análisis de requerimientos (**aprobada con ajustes**)
> Fuente: `KIBAH_Propuesta_Visual_Web_v4.pdf`. La columna "Origen" indica la lámina (L2 = lámina 2) o si se trata de una **propuesta nuestra** (P).

Prioridad: **R1** = primera entrega del cliente · **R2** = siguiente entrega del cliente · **P** = propuesta nuestra, pendiente de aprobación.

---

## 0. Decisiones aprobadas en la Fase 1

| ID | Decisión | Efecto |
|---|---|---|
| D-01 | **Preventas** (producto inmobiliario que se compra) y **Servicios para desarrolladores** (servicio B2B de comercialización) son conceptos separados, con nombre, ubicación y flujos distintos. La palabra "Desarrollos" sola no se usa como etiqueta de navegación. | Resuelve INC-10. Afecta RF-13, RF-56, RF-70 a RF-73 |
| D-02 | **High End Selection** se define provisionalmente como una **sección editorial de recorridos inmobiliarios en video**. No es un segmento de inventario ni un filtro de precio. | Resuelve provisionalmente INC-22. Afecta RF-14 y RF-81 |
| D-03 | Los datos simulados de propiedades se **centralizan en una sola fuente** (`js/data/mock/`) y se consumen solo a través de servicios. Se define un **contrato de datos de la interfaz** (qué necesita cada vista), **no** un esquema de base de datos; ese lo decide el backend. | RNF-06, Fase 3 |
| D-04 | Los elementos legales se contemplan desde la R1 con **textos provisionales marcados como pendientes de validación** por el cliente y su asesor legal. | §2.10 |
| D-05 | **No hay páginas vacías ni enlaces sin destino funcional.** Si una sección o un enlace depende de una página que todavía no existe, se omite o apunta a un destino que sí funciona. | Regla global; resuelve INC-23 (§11) |
| D-06 | Los requisitos de **SEO y renderizado dinámico** para el backend se documentan aparte. | [seo-rendering.md](seo-rendering.md) |
| D-07 | Las preguntas al cliente se clasifican en **bloqueantes, importantes y opcionales**. No es necesario resolverlas todas para empezar a diseñar. | §10 |
| D-08 | Dirección de arte, arquitectura de información e inicio se trabajan **de forma integrada** (fases 3, 5 y 7), por indicación del cliente tras su benchmark exprés. | [art-direction.md](art-direction.md) |
| D-09 | Referentes **visuales**: Fantastic Frank y The Modern House. Referentes **solo funcionales**: The Agency, Sotheby's e Inmuebles24. BARNES México viene del benchmark del cliente; no lo inspeccionamos. | Fase 2 |
| D-10 | El inicio contempla las **9 secciones** de la propuesta. La publicación en R1 sigue sujeta a §11 (sin destinos vacíos). | RF-10 a RF-17 |
| D-11 | **KIBAH Marketing** tiene página propia, con acceso discreto desde "Servicios". | RF-70 |
| D-12 | Multidioma, cambio de moneda, mapas y alertas de propiedades similares son **mejoras pendientes de validación**, no requisitos confirmados. | §0.1 |
| D-13 | **Paleta aprobada** (7 dic 2026). Tipografía no aprobada: se exploran familias de fundidoras independientes con licencia comercial gratuita, alojadas localmente y sin sustituciones silenciosas. | [art-direction.md](art-direction.md) |
| D-14 | **Tipografía vigente: Newsreader + Hanken Grotesk** (decisión final del 7 dic 2026; sustituye a Instrument Serif + Inter, que queda como evidencia). Ambas OFL y autoalojadas. Las fuentes con licencia ITF FFL (Boska, Ranade) no se versionan en git porque esa licencia no permite entregarlas a terceros. | [art-direction.md](art-direction.md) |

---

## 0.1 Alcance por entrega

### Imprescindible en la primera entrega (R1)
Lo mínimo para que el recorrido de compra funcione completo y se pueda publicar.

| Área | Incluye |
|---|---|
| Navegación global | Encabezado (dos variantes), menú móvil, pie de página con legales, migas de pan (RF-01 a RF-06) |
| Inicio | Hero con buscador, propiedades destacadas, explorar por zonas (enlaza a resultados filtrados), preventas destacadas (RF-10 a RF-13) |
| Búsqueda | Zona y presupuesto, más filtros, chips, orden, contador, filtros en la URL, paginación, estado vacío, buscador móvil (RF-20 a RF-28) |
| Tarjeta | Datos unificados, estatus, precio "Desde", favorito local, enlace único (RF-30 a RF-32, RF-34) |
| Ficha | Galería y lightbox, datos, descripción, amenidades, contacto fijo, agendar visita, WhatsApp contextual, compartir, similares, variante de preventa (RF-40 a RF-50, RF-54, RF-56) |
| Favoritos | Guardado local en el dispositivo y página de favoritos local (RF-63; RF-62 en versión local) |
| Contacto | Página de contacto con formulario (RF-84) |
| Legales | Aviso de privacidad, términos, cookies, avisos de precio (RF-86, §2.10) |
| Formularios | Validación, consentimiento, estados, antispam, origen del prospecto (RF-90 a RF-94) |
| Errores | 404 y error genérico (RF-87) |
| Calidad | Responsive, WCAG 2.2 AA, rendimiento y SEO on-page (RNF-01 a RNF-12) |

### Posterior (R2 y siguientes)
| Área | Incluye |
|---|---|
| Cuenta | Iniciar sesión / crear cuenta, recuperación, perfil, sincronización de favoritos (RF-60, RF-61, RF-64) |
| Zonas | Índice y páginas editoriales por zona (RF-80) |
| Vender | Venta de propiedad y Servicios para desarrolladores (RF-70 a RF-74) |
| High End Selection | Sección del inicio y página de recorridos en video (RF-14, RF-81) |
| Institucional | Nosotros, Trabaja con nosotros, KIBAH Marketing (RF-15 a RF-17, RF-82, RF-83, RF-85, RF-07) |
| Por decidir | Mapa (RF-29, RF-51), compartir en tarjeta (RF-33), datos ampliados de ficha (RF-52, RF-53, RF-55), comparador, alertas, inglés y USD |

---

## 1. Necesidades de los usuarios

### Comprador
- N-01 Filtrar rápido por **zona** y **presupuesto**, los dos criterios que más pesan en CDMX.
- N-02 Comparar propiedades con **los mismos datos** en cada tarjeta (precio, m², recámaras, baños, estacionamiento).
- N-03 Ver **muchas fotos de calidad** y, de preferencia, video y planos.
- N-04 Conocer los **costos reales**: precio, cuota de mantenimiento y precio por m².
- N-05 Saber **dónde está** la propiedad (mapa o referencia de la zona) sin exponer la dirección exacta.
- N-06 Contactar **por el canal preferido** (formulario de visita o WhatsApp) sin repetir datos.
- N-07 **Guardar** propiedades y volver a ellas, idealmente sin registrarse primero.
- N-08 **Compartir** una propiedad con su pareja, familia o asesor financiero, casi siempre por WhatsApp.
- N-09 Discreción: no sentirse "cazado" por formularios invasivos.

### Comprador de preventa / inversionista
- N-10 Ver **rangos** (desde $X, 2 a 4 recámaras, 180 a 420 m²), tipologías, fecha de entrega y avance.

### Propietario y desarrollador
- N-11 Entender **cómo trabaja KIBAH** (proceso en pasos) antes de dejar datos.
- N-12 Un **formulario breve** con confirmación clara y el siguiente paso.

### Candidato
- N-13 Conocer cultura, beneficios y vacantes, y postularse con CV.

### Todos
- N-14 Navegación clara en celular, lectura cómoda y carga rápida con datos móviles.
- N-15 Accesibilidad: teclado, lector de pantalla, contraste y movimiento reducido.

---

## 2. Requerimientos funcionales

### 2.1 Navegación global
| ID | Requerimiento | Origen | Prioridad |
|---|---|---|---|
| RF-01 | Encabezado con logo y menú: Comprar, Vender, Nosotros, Contacto, Iniciar sesión y favoritos (solo el ícono del corazón) | L2–L4, L9 | R1 |
| RF-02 | Encabezado en dos variantes: transparente sobre el hero y sólido en páginas internas | L2–L4 | R1 |
| RF-03 | Menú móvil (hamburguesa) con panel accesible | L5 | R1 |
| RF-04 | Estado activo del menú según la sección | L3–L4 | R1 |
| RF-05 | Pie de página con navegación, contacto, redes, legales y aviso de privacidad | P | R1 |
| RF-06 | Migas de pan en páginas internas, con la página actual | L4 | R1 |
| RF-07 | Acceso discreto a KIBAH Marketing desde un bloque "Servicios" (menú o pie) | L7 | R2 |

### 2.2 Inicio
| ID | Requerimiento | Origen | Prioridad |
|---|---|---|---|
| RF-10 | 01 · Hero con fotografía protagonista, titular, subtítulo y buscador | L2, L5 | R1 |
| RF-11 | 02 · Propiedades destacadas (curadas) con "Ver todas las propiedades" | L2 | R1 |
| RF-12 | 03 · Explorar por zonas (enlaza a resultados filtrados o a páginas de zona) | L7 | R1 (con enlace a resultados) / R2 (páginas de zona) |
| RF-13 | 04 · Preventas destacadas | L7 | R1 |
| RF-14 | 05 · High End Selection: sección editorial con recorridos en video destacados, enlace al canal de YouTube y redes (D-02) | L6, L7 | R2 |
| RF-15 | 06 · Vende con KIBAH: resumen y enlace al flujo de venta (propietarios y desarrolladores) | L7, L8 | R2 |
| RF-16 | 07 · Somos KIBAH: resumen de marca y enlace a Nosotros | L7 | R2 |
| RF-17 | 08 · Contacto y Trabaja con nosotros | L7 | R2 |

### 2.3 Búsqueda y resultados
| ID | Requerimiento | Origen | Prioridad |
|---|---|---|---|
| RF-20 | Buscador con zona (selección o autocompletado) y presupuesto (rango) | L2, L3 | R1 |
| RF-21 | "Más filtros": tipo de inmueble, superficie, recámaras, baños, estacionamientos, estatus (venta o preventa) y amenidades | L3 | R1 |
| RF-22 | Chips de filtros activos que se eliminan uno por uno, más "Limpiar todo" | L3 | R1 |
| RF-23 | Orden: más relevantes, precio ascendente y descendente, más recientes, superficie | L3 | R1 |
| RF-24 | Título dinámico ("Propiedades en Polanco") y **contador de resultados** | L3 + P | R1 |
| RF-25 | Filtros reflejados en la **URL** (enlaces compartibles, botón Atrás funcional) | P | R1 |
| RF-26 | Paginación o "Cargar más" | P | R1 |
| RF-27 | Estado vacío con sugerencias (ampliar presupuesto, zonas cercanas) | P | R1 |
| RF-28 | Buscador compacto en celular; los filtros se abren en un panel completo | L5 + P | R1 |
| RF-29 | Vista de mapa de resultados | P | Por decidir |

### 2.4 Tarjeta de propiedad
| ID | Requerimiento | Origen | Prioridad |
|---|---|---|---|
| RF-30 | Foto, estatus (En venta / En preventa), título, ubicación, precio y datos clave **unificados** | L2, L3 | R1 |
| RF-31 | Precio "Desde" y rangos para desarrollos o preventas | L2, L3 | R1 |
| RF-32 | Botón de favorito en la tarjeta | L3 | R1 (9 dic 2026, a pedido del cliente): corazón «Destacados» en tarjetas y fichas; sin perfil pide crearlo. Página `/destacados/`. Registro e inicio de sesión simulados (`js/services/account.js`); los reales los implementa backend |
| RF-33 | Botón de compartir en la tarjeta *(recomendamos evaluar quitarlo; ver INC-17)* | L3 | Por decidir |
| RF-34 | Toda la tarjeta enlaza a la ficha, con un solo enlace accesible | P | R1 |

### 2.5 Ficha de propiedad
| ID | Requerimiento | Origen | Prioridad |
|---|---|---|---|
| RF-40 | Galería: imagen principal y miniaturas en escritorio; carrusel con contador (1/20) en celular | L4, L5 | R1 |
| RF-41 | Visor a pantalla completa (lightbox) con teclado y gestos | P | R1 |
| RF-42 | Título, precio, ubicación (colonia y alcaldía) | L4 | R1 |
| RF-43 | Detalles: m², recámaras, baños, estacionamientos, tipo, año de construcción, mascotas | L4, L5 | R1 |
| RF-44 | Descripción con "Ver más" | L4 | R1 |
| RF-45 | Amenidades | L4 | R1 |
| RF-46 | Panel de contacto fijo en escritorio: Agendar visita, Consultar por WhatsApp, Guardar y Compartir | L4 | R1 |
| RF-47 | Barra fija en celular: Agendar visita y WhatsApp | L5 | R1 |
| RF-48 | Flujo "Agendar visita": formulario con fecha y hora preferidas y los datos de la propiedad precargados | P | R1 |
| RF-49 | WhatsApp con mensaje precargado (nombre y clave de la propiedad y URL) | P | R1 |
| RF-50 | Compartir con Web Share API y copiar enlace como respaldo | P | R1 |
| RF-51 | Ubicación aproximada (mapa o descripción de la zona) | P | Por decidir |
| RF-52 | Cuota de mantenimiento, precio por m² y clave de la propiedad | P | Por validar |
| RF-53 | Planos, video o recorrido virtual cuando existan | P | Por validar |
| RF-54 | Propiedades similares | P | R1 |
| RF-55 | Asesor asignado (foto, nombre y contacto) | P | Por validar |
| RF-56 | Variante de ficha para **preventa**: tipologías, rangos, entrega, avance y amenidades del desarrollo | L2 + P | R1 |

### 2.6 Cuenta y favoritos
| ID | Requerimiento | Origen | Prioridad |
|---|---|---|---|
| RF-60 | "Iniciar sesión" incluye "Crear cuenta" en la misma vista o modal | L9 | R2 |
| RF-61 | Recuperar contraseña | P | R2 |
| RF-62 | Página de favoritos | L9 | R2 |
| RF-63 | Favoritos para invitados (en el dispositivo, sin cuenta) que se sincronizan al crear cuenta | P | Sustituido (9 dic 2026): el cliente pidió que guardar requiera perfil; no hay favoritos de invitado |
| RF-64 | Perfil básico: datos y preferencias de contacto | P | R2 |

### 2.7 Vender con KIBAH
| ID | Requerimiento | Origen | Prioridad |
|---|---|---|---|
| RF-70 | Página "Vender con KIBAH" con dos accesos: **Vende tu propiedad** (propietarios) y **Servicios para desarrolladores** (D-01) | L8 | R2 |
| RF-71 | Proceso de venta en 4 pasos: evaluación comercial, preparación del anuncio, promoción y visitas, negociación y acompañamiento | L8 | R2 |
| RF-72 | Servicios para desarrolladores: estrategia de comercialización, presentación del proyecto, generación de prospectos, seguimiento del inventario | L8 | R2 |
| RF-73 | Dos formularios breves y distintos. Propietarios: nombre, contacto, ubicación y tipo de inmueble. Desarrolladores: nombre, empresa, contacto, proyecto y etapa | L8 | R2 |
| RF-74 | Confirmación de envío con opción de seguir explorando propiedades | L8 | R2 |

### 2.8 Zonas, High End, institucional
| ID | Requerimiento | Origen | Prioridad |
|---|---|---|---|
| RF-80 | Índice de zonas y página por zona (descripción, propiedades y preventas de la zona) | L7, L9 | R2 |
| RF-81 | High End Selection: página editorial de recorridos en video (YouTube con fachada), cada video enlazado a su ficha si la propiedad está disponible, canal y redes | L6 | R2 |
| RF-82 | Nosotros / Somos KIBAH: historia, valores, equipo | L7, L9 | R2 |
| RF-83 | Trabaja con nosotros: propuesta de valor, vacantes y formulario con CV | L7, L9 | R2 |
| RF-84 | Contacto: formulario general, teléfonos, WhatsApp, dirección, horario | L2, L7 | R1 |
| RF-85 | KIBAH Marketing: página propia | L7 | R2 |
| RF-86 | Legales: aviso de privacidad, términos y política de cookies | P | R1 |
| RF-87 | Página 404 y página de error genérica | P | R1 |

### 2.9 Formularios (todos)
| ID | Requerimiento | Origen | Prioridad |
|---|---|---|---|
| RF-90 | Validación en el cliente con mensajes claros, en línea y accesibles | P | R1 |
| RF-91 | Casilla de consentimiento y enlace al aviso de privacidad (LFPDPPP) | P | R1 |
| RF-92 | Estados de envío: enviando, éxito y error con reintento | L8 + P | R1 |
| RF-93 | Protección antispam (honeypot en el frontend; captcha en el backend si se requiere) | P | R1 |
| RF-94 | Origen del prospecto en el envío (página, propiedad, UTM) para el CRM | P | R1 |

### 2.10 Elementos legales (pendientes de validación por el cliente y su asesor legal)
Los textos que entreguemos son **provisionales** y se marcan visiblemente como tales en el código y en la documentación. La responsabilidad legal de su contenido es del cliente.

| ID | Elemento | Dónde | Prioridad |
|---|---|---|---|
| RL-01 | **Aviso de privacidad integral** (LFPDPPP), con página propia | Pie de página, formularios | R1 |
| RL-02 | **Aviso de privacidad simplificado** junto a cada formulario, con enlace al integral | Todos los formularios | R1 |
| RL-03 | Consentimiento explícito (casilla no marcada) para el tratamiento de datos; consentimiento separado y opcional para comunicaciones comerciales | Formularios | R1 |
| RL-04 | Consentimiento específico para datos del CV en reclutamiento | Trabaja con nosotros | R2 |
| RL-05 | **Aviso y gestión de cookies** (aceptar, rechazar o configurar) antes de cargar analítica o píxeles | Global | R1 |
| RL-06 | Términos y condiciones de uso del sitio | Pie de página | R1 |
| RL-07 | **Leyenda de precios e información**: "Precios, superficies y disponibilidad sujetos a cambio sin previo aviso; imágenes ilustrativas cuando aplique" | Tarjetas, fichas, preventas | R1 |
| RL-08 | Revisión de la **NOM-247-SE-2021** (información comercial en la venta de vivienda) para saber qué datos son obligatorios en las fichas | Ficha, preventas | Por validar |
| RL-09 | Datos de identificación del responsable (razón social, domicilio) en el pie de página y el aviso | Pie de página | R1 |
| RL-10 | Créditos y permisos de uso de imagen de terceros (por ejemplo, Iñaki Inmuebles y fotografía) | High End Selection | R2 |
| RL-11 | Mecanismo para ejercer derechos ARCO (correo o formulario indicado en el aviso) | Aviso de privacidad | R1 |

---

## 3. Requerimientos no funcionales

| ID | Requerimiento |
|---|---|
| RNF-01 | HTML5 semántico, CSS3 y JS vanilla con ES Modules, **sin frameworks ni librerías de UI** |
| RNF-02 | Responsive mobile-first; puntos de quiebre se definen en el design system |
| RNF-03 | Accesibilidad **WCAG 2.2 AA**: teclado, foco visible, ARIA solo cuando hace falta, contraste, `prefers-reduced-motion` |
| RNF-04 | Rendimiento: imágenes responsivas (`srcset`, AVIF/WebP), `loading="lazy"`, LCP < 2.5 s en 4G; videos con fachada (sin incrustar YouTube hasta el clic) |
| RNF-05 | SEO: sitio **multipágina** con HTML semántico, metadatos por página, Open Graph (clave para compartir por WhatsApp), datos estructurados `RealEstateListing`/`Organization`, URLs legibles. Requisitos para el backend en [seo-rendering.md](seo-rendering.md) |
| RNF-06 | Datos desacoplados: la UI consume **servicios asíncronos**; los datos simulados de propiedades viven en **una sola fuente centralizada** y siguen un **contrato de datos de la interfaz**, no un esquema de base de datos (D-03) |
| RNF-13 | Integridad de navegación: **ningún enlace sin destino funcional** y ninguna página vacía o "en construcción" (D-05) |
| RNF-07 | Componentes reutilizables, documentados y sin dependencias cruzadas ocultas |
| RNF-08 | Compatibilidad: últimas 2 versiones de Chrome, Safari (incluido iOS), Edge y Firefox |
| RNF-09 | Formato de moneda y números con `Intl` (es-MX, MXN) |
| RNF-10 | Mejora progresiva: el contenido principal y la navegación funcionan sin JS siempre que sea viable |
| RNF-11 | Funciona con un servidor estático; sin paso de compilación obligatorio |
| RNF-12 | Código y contratos documentados para la integración (ver Fase 11) |

---

## 4. Páginas y vistas

| # | Vista | URL propuesta | Prioridad | Notas |
|---|---|---|---|---|
| 1 | Inicio | `/` | R1 | 8 secciones (L7) |
| 2 | Resultados / Comprar | `/propiedades/` | R1 | Filtros en la URL |
| 3 | Ficha de propiedad | `/propiedades/{slug}` | R1 | Plantilla única; con mock: `propiedad.html?id=` |
| 4 | Ficha de preventa | `/preventas/{slug}` | R1 | Variante de la ficha (D-01) |
| 5 | Preventas (listado) | `/preventas/` | R1 | Comparte la plantilla de resultados con un filtro fijo |
| 6 | Agendar visita | Modal o panel en la ficha | R1 | Más una confirmación |
| 7 | Contacto | `/contacto/` | R1 | |
| 8 | Aviso de privacidad, Términos, Cookies | `/legal/...` | R1 | Textos del cliente |
| 9 | 404 / Error | `/404.html` | R1 | |
| 10 | Iniciar sesión / Crear cuenta / Recuperar | Modal o `/cuenta/acceso` | R2 | |
| 11 | Favoritos | `/favoritos/` | R1 (local) / R2 | |
| 12 | Mi cuenta | `/cuenta/` | R2 | |
| 13 | Zonas (índice) y zona | `/zonas/`, `/zonas/{slug}` | R2 | Depende de la taxonomía |
| 14 | Vender (landing con dos accesos) | `/vender/` | R2 | |
| 15 | Vende tu propiedad / Servicios para desarrolladores | `/vender/propietarios/`, `/vender/desarrolladores/` | R2 | Dos conceptos separados (D-01) |
| 16 | Confirmación de formularios | Estado en la página | R1/R2 | |
| 17 | High End Selection | `/high-end-selection/` | R2 | Sección editorial de video (D-02); la página existe solo si hay suficientes videos |
| 18 | Nosotros | `/nosotros/` | R2 | |
| 19 | Trabaja con nosotros | `/trabaja-con-nosotros/` | R2 | |
| 20 | KIBAH Marketing | `/marketing/` | R2 | Acceso discreto |

**Estados transversales por vista:** carga (skeleton), vacío, error, sin conexión o reintento, y éxito en formularios.

---

## 5. Componentes reutilizables (inventario preliminar)

Se detallarán y nombrarán en la Fase 6. Aquí solo se identifican.

**Estructura:** Header (transparente / sólido / móvil) · Menú móvil · Footer · Migas de pan · Encabezado de sección (título + enlace "Ver todas") · Contenedor / grid.

**Acciones:** Botón (primario, secundario, terciario o enlace con flecha, solo ícono) · Botón de WhatsApp · Botón de favorito (toggle) · Botón de compartir · Barra fija de CTA (móvil) · Panel de contacto fijo (escritorio).

**Búsqueda:** Barra de búsqueda (hero / resultados / compacta) · Selector de zona (combobox) · Selector de presupuesto (rango) · Panel "Más filtros" (drawer) · Chips de filtro · Selector de orden · Contador de resultados · Paginación / Cargar más.

**Inventario:** Tarjeta de propiedad (variantes: destacada, resultado, preventa) · Etiqueta de estatus · Precio (normal, "Desde", "Precio a consultar") · Lista de características con íconos · Lista de amenidades · Galería (cuadrícula escritorio, carrusel móvil) · Lightbox · Texto expandible ("Ver más") · Tarjeta de zona · Mapa (por decidir).

**Contenido:** Tarjeta de video (fachada de YouTube) · Enlaces a redes · Pasos de proceso · Tarjeta de servicio · Tarjeta de miembro del equipo · Tarjeta de vacante · Bloque de CTA.

**Formularios:** Campo de texto · Área de texto · Select · Casilla y consentimiento · Selector de fecha y hora (visita) · Carga de archivo (CV) · Mensaje de error de campo · Resumen de errores · Confirmación de envío.

**Retroalimentación:** Modal / Dialog · Drawer · Toast · Skeleton · Estado vacío · Estado de error · Aviso de cookies.

**Utilidades JS (no visuales):** formateo de moneda y números, estado de filtros ↔ URL, almacenamiento de favoritos, servicio de datos, validación de formularios, trampa de foco y bloqueo de scroll, enlace de WhatsApp, compartir.

---

## 6. Flujos de navegación principales

```
F1 Compra (principal)
Inicio ─► Buscador (zona + presupuesto) ─► Resultados ─► Ficha ─► Agendar visita ─► Confirmación
                                           │  ▲            ├─► WhatsApp (mensaje precargado)
                                           │  └ filtros    ├─► Guardar (favorito)
Inicio ─► Destacadas / Preventas / Zona ───┘               └─► Compartir ─► (entrada por enlace compartido)

F2 Entrada directa (redes o WhatsApp)
Enlace ─► Ficha ─► Agendar visita / WhatsApp
             └─► Similares / Ver más en la zona ─► Resultados

F3 Favoritos
Corazón en tarjeta o ficha ─► guardado local ─► (R2) invitar a crear cuenta para sincronizar ─► Favoritos

F4 Vender
Menú "Vender" o inicio 06 ─► Vender ─► [Vende tu propiedad | Servicios para desarrolladores] ─► Formulario breve ─► Confirmación ─► Seguir explorando

F5 Contenido High End
Inicio 05 ─► Video (reproducción en el sitio o en YouTube) ─► Ficha relacionada (si existe) / Canal / Redes

F6 Reclutamiento
Inicio 08 o Nosotros ─► Trabaja con nosotros ─► Formulario + CV ─► Confirmación

F7 Cuenta (R2)
Iniciar sesión ─► [Acceder | Crear cuenta | Recuperar] ─► Favoritos / Mi cuenta
```

Los diagramas detallados, con estados y casos de error, son el entregable de la Fase 4.

---

## 7. Funcionalidades que requieren backend

| Funcionalidad | Qué hace el frontend ahora | Qué integra el backend |
|---|---|---|
| Inventario (listado, ficha, destacadas, preventas, similares) | Servicio con datos simulados y la misma firma asíncrona que la API final | API de propiedades, imágenes y CDN |
| Búsqueda, filtros, orden y paginación | Filtrado en el cliente sobre datos simulados | Consultas en el servidor, índices, conteos |
| Catálogo de zonas (autocompletado) | Lista simulada | Taxonomía administrable |
| Agendar visita, contacto, vender, servicios para desarrolladores | Validación y envío simulado | Endpoint, CRM, correo o notificaciones, asignación a asesor |
| Trabaja con nosotros (con CV) | Validación de tipo y tamaño de archivo | Almacenamiento de archivos, ATS o correo |
| Autenticación y cuenta | Interfaz y estados | Registro, sesión, recuperación, seguridad |
| Favoritos sincronizados | `localStorage` | Persistencia por usuario y combinación con los favoritos locales |
| Videos de High End | JSON simulado | YouTube Data API o carga manual desde el CMS |
| Mapa | Punto de integración preparado | Proveedor de mapas con clave |
| Contenido editable (textos, zonas, equipo, vacantes) | JSON simulado | CMS |
| SEO de fichas (HTML con datos en el servidor) | Plantillas semánticas | SSR, prerender o generación estática |
| Analítica y píxeles | Eventos definidos (data layer) | GA4, Meta, TikTok, etc. |
| Antispam | Honeypot | Captcha o validación en el servidor |
| Sitemap y redirecciones del sitio anterior | — | Generación y configuración en el servidor |

---

## 8. Inconsistencias detectadas y oportunidades de mejora UX

### 8.1 Inconsistencias en la propuesta

| ID | Hallazgo | Lámina | Recomendación |
|---|---|---|---|
| INC-01 | El **logotipo** aparece en 4 versiones: sans serif (L1), serif sin espaciado (L2), serif muy espaciado (L3–L4) y en color terracota en celular (L5) | L1–L5 | Esperar el logo oficial; no fijar estilo hasta tenerlo |
| INC-02 | La **posición del menú** cambia: a la derecha (L2, L3) y centrado con "Iniciar sesión" separado (L4) | L2–L4 | Un solo patrón de encabezado con dos variantes de fondo |
| INC-03 | KIBAH Marketing tiene "acceso discreto desde **servicios**", pero no existe "Servicios" en el menú | L7 | Definir dónde vive "Servicios" (pie o submenú de Vender) |
| INC-04 | Preventas/Desarrollos y Zonas son secciones del inicio, pero **no tienen entrada en el menú** | L2, L7 | Valorarlos en la arquitectura de información (Fase 3) |
| INC-05 | **Titulares distintos** entre escritorio y celular ("Propiedades que merecen tu atención" / "Tu próximo espacio en CDMX"; "Una selección de KIBAH" / "Nuestra selección") | L2, L5 | Unificar textos; validar el tono con el cliente |
| INC-06 | El buscador cambia de campos: zona + presupuesto (L2), + "Más filtros" (L3), solo zona en celular (L5). El **tipo de inmueble** aparece como filtro activo, pero no existe en el buscador | L2, L3, L5 | Un solo modelo de búsqueda con presentación adaptada |
| INC-07 | Las **tarjetas muestran datos distintos**: inicio (recámaras, baños, m², descripción, estatus) y resultados (m², recámaras, cajones, sin baños, sin estatus, con favorito y compartir) | L2, L3 | Un solo componente con un conjunto fijo de datos |
| INC-08 | **Datos contradictorios de la misma propiedad**: estacionamiento "2 cajones" (L4) contra "3 lugares" (L5); título y descripción distintos | L4, L5 | Fuente única de datos; confirma la prioridad "Datos de inventario consistentes" |
| INC-09 | Vocabulario variable: "cajones" / "lugares" / "estacionamiento"; "Comprar" / "Propiedades"; "Desarrollo" / "Preventa" | L2–L5 | Glosario del sitio (Fase 3) |
| INC-10 | "**Desarrollos**" tiene dos significados: producto para comprar (L2) y servicio B2B para desarrolladores (L8) | L2, L8 | ✅ Resuelta por D-01: "Preventas" y "Servicios para desarrolladores" |
| INC-11 | El **color del precio** cambia entre azul marino (L2) y terracota (L3–L5) | L2–L5 | Se resuelve en el design system |
| INC-12 | **Zonas sin jerarquía**: "Polanco", "Polanco, Miguel Hidalgo", "Campos Eliseos" (es parte de Polanco y le falta el acento) y "Rubén Darío" (es una calle) | L2–L6 | Taxonomía Alcaldía › Colonia › Subzona; el cliente ya la marcó como pendiente |
| INC-13 | Filtro "Más de 200 m²" y una preventa de exactamente 200 m² en los resultados. No está definido cómo filtrar desarrollos con rangos | L3 | Reglas de filtrado (≥ / >; los rangos se cruzan con el filtro) |
| INC-14 | Migas de pan "Comprar / Polanco" sin la página actual | L4 | Agregar el nivel actual |
| INC-15 | La galería de escritorio no indica cuántas fotos hay ni cómo verlas todas; el celular sí (1/20) | L4, L5 | Botón "Ver las 20 fotos" y lightbox |
| INC-16 | En la ficha móvil, favorito y compartir aparecen **dos veces** (encabezado y bajo el título) | L5 | Una sola ubicación |
| INC-17 | Compartir en cada tarjeta de resultados añade ruido de poco valor | L3 | Compartir solo en la ficha (por decidir) |
| INC-18 | El botón verde de WhatsApp compite con el CTA principal y se sale de la paleta | L5 | Jerarquía de CTA y tratamiento coherente con la marca |
| INC-19 | No se indica qué pasa al pulsar "Guardar" sin sesión | L3–L5, L9 | Favoritos locales e invitación suave a crear cuenta |
| INC-20 | El subtítulo de L3 promete "tarjetas que **permiten comparar**", pero no hay datos homogéneos ni una función de comparación | L3 | Homogeneizar datos; evaluar una función de comparar |
| INC-21 | High End Selection: nombre en inglés en un sitio en español; miniaturas de YouTube con estilo "clickbait" ("EL SECRETO", "TOUR NUNCA ANTES VISTO") que chocan con el tono editorial; **marca de terceros** (Iñaki Inmuebles) con sus propias redes junto a las de KIBAH | L6 | Aclarar la relación; tratar las portadas de forma editorial (imagen limpia y tipografía del sitio); priorizar las redes de KIBAH |
| INC-22 | No se sabe si "High End Selection" es una sección de videos o un **segmento de inventario** (por ejemplo, más de $50M) | L6, L9 | ✅ Resuelta provisionalmente por D-02: sección editorial de video |
| INC-23 | La primera entrega incluye el inicio completo, pero las secciones 05–08 enlazan a páginas de la segunda entrega | L7, L9 | ✅ Resuelta por D-05; ver §11 |
| INC-24 | No hay **pie de página**, legales ni consentimiento de privacidad en los formularios | Todas | Obligatorio por la LFPDPPP; incluir en la R1 |
| INC-25 | Los resultados no tienen contador, paginación, estado vacío ni mapa | L3 | Agregar (RF-24 a RF-29) |
| INC-26 | A la ficha le faltan datos clave para el segmento: cuota de mantenimiento, precio por m², ubicación o mapa, planos, clave, asesor y similares. "Año" y "Mascotas" solo aparecen en celular | L4, L5 | Definir el modelo de datos de la ficha |
| INC-27 | Contraste dudoso: texto gris claro pequeño, menú oscuro sobre la foto del hero, terracota sobre crema | L2–L5 | Verificar en el design system (WCAG AA) |
| INC-28 | "Contacto" y "Trabaja con nosotros" están unidos en el inicio y mezclan audiencias en el cierre de la página | L7 | Separarlos; reclutamiento en el pie o en Nosotros |
| INC-29 | Títulos de propiedad genéricos ("Departamento con terraza") que no diferencian ni ayudan al SEO | L3, L4 | Guía de redacción para los títulos |
| INC-30 | Los rangos del buscador no reflejan el piso de $8M del posicionamiento | L1, L3 | Rangos de presupuesto desde $8M |

### 8.2 Oportunidades de mejora UX

1. **Filtros en la URL**: búsquedas compartibles y el botón Atrás funciona.
2. **Favoritos sin cuenta** (en el dispositivo), con invitación a crear cuenta para sincronizar. Menos fricción.
3. **WhatsApp contextual**: mensaje precargado con la propiedad y su clave, y origen del prospecto.
4. **Agendar visita en un paso** dentro de la ficha (panel o modal), sin salir de la página.
5. **Open Graph cuidado**: las fichas se ven bien al compartirse por WhatsApp, el canal principal del segmento.
6. **Ficha de preventa** propia: tipologías, avance de obra, entrega y descargas (brochure).
7. **Páginas de zona editoriales** (guías de colonia): aportan valor, SEO y autoridad.
8. **Vistos recientemente** (local) para retomar la búsqueda.
9. **Contenido de video conectado al inventario**: cada video enlaza a su ficha si la propiedad está disponible.
10. **Alertas de búsqueda guardada** (requiere backend; fase posterior).
11. **Señales de confianza**: años de experiencia, transacciones, testimonios, asesores con nombre y rostro.
12. **"Precio a consultar"** como opción, habitual en el segmento ultra premium.
13. **Versión en inglés** y precio de referencia en USD si hay demanda extranjera (validar).
14. **Comparador ligero** de 2 o 3 propiedades (evaluar en la Fase 3).
15. **Movimiento sutil y editorial**, siempre respetando `prefers-reduced-motion`.

---

## 9. Recursos gráficos pendientes

| Recurso | Uso | Estado |
|---|---|---|
| Logotipo oficial (vector SVG, versiones horizontal y símbolo, positivo y negativo) | Encabezado, pie, favicon, Open Graph | **Horizontal recibido** (`assets/img/brand/kibah-logo.svg`, color por `currentColor`). Pendientes: símbolo y lineamientos |
| Manual o lineamientos de marca, si existen | Dirección de arte | Por confirmar |
| Fotografía profesional de cada propiedad (alta resolución, horizontal y vertical) | Tarjetas, fichas, hero | **Pendiente** (las del PDF son ilustrativas) |
| Fotografía para el hero del inicio y de las secciones | Inicio, Vender, Nosotros | Pendiente |
| Fotografía por zona | Explorar por zonas y páginas de zona | Pendiente |
| Retratos del equipo y de los asesores | Nosotros, ficha (asesor) | Pendiente |
| Videos o enlaces de YouTube, y permiso para usar las portadas e imagen de Iñaki Inmuebles | High End Selection | Pendiente |
| Planos, renders y brochures de preventas | Ficha de preventa | Pendiente |
| Set de íconos (definir: propio o de licencia abierta) | Características y UI | Decisión en la Fase 6 |
| Favicon, ícono de app e imagen Open Graph por defecto | Metadatos | Depende del logo |
| Licencias tipográficas (si se eligen fuentes comerciales) | Design system | Decisión en la Fase 5 |
| Imágenes provisionales con licencia para el desarrollo | Maquetación con datos simulados | Las conseguimos nosotros, marcadas como provisionales |

---

## 10. Información a solicitar al cliente

No hace falta resolver todas las preguntas para empezar a diseñar. Se clasifican por el impacto de no tener la respuesta:

- 🔴 **Bloqueante**: impide cerrar la fase indicada o publicar la R1 sin retrabajo importante. Mientras llega la respuesta, trabajamos con un **supuesto documentado**.
- 🟠 **Importante**: mejora la calidad o evita ajustes posteriores; se puede avanzar sin ella.
- ⚪ **Opcional**: útil, pero no condiciona el trabajo.

Los IDs (Q-xx) conservan la numeración de la versión 0.1.

### 🔴 Bloqueantes

| ID | Pregunta | Bloquea | Supuesto de trabajo mientras tanto |
|---|---|---|---|
| Q-02 | ¿Se maneja también **renta** o solo venta? | Fase 3 (arquitectura y menú) | Solo venta |
| Q-07 | ¿Usan un CRM o una fuente de inventario (EasyBroker, Tokko, Wiggot, hoja de cálculo)? ¿Nos comparten una **muestra real** exportada? | Fase 3 (contrato de datos) | Contrato propio basado en la propuesta y en el benchmark. Nota: Great Homes y Henry Oak usan EasyBroker |
| Q-09 | **Datos obligatorios** por propiedad (cuota de mantenimiento, antigüedad, mascotas, clave, etc.) | Fase 3 y diseño de la ficha | Conjunto amplio, con campos opcionales que se ocultan si vienen vacíos |
| Q-10 | **Clasificación de zonas** oficial y zonas prioritarias | Fase 3 (taxonomía y buscador) | Alcaldía › Colonia, con zonas premium habituales (Polanco, Lomas, Bosques, Pedregal, Santa Fe, San Ángel, Condesa/Roma) |
| Q-11 | Estatus de las propiedades (en venta, preventa, apartada, vendida) y si las vendidas se muestran | Fase 3 | En venta y Preventa visibles; vendidas ocultas |
| Q-14 | ¿Un **WhatsApp** general o uno por asesor? Horario de atención | R1 (ficha y contacto) | Un número general, configurable por propiedad. **8 dic 2026:** las fichas usan el teléfono oficial (55 2715 0540) en `wa.me` con mensaje precargado (RF-49); falta que el cliente confirme que ese número tiene WhatsApp. Se cambia en `WHATSAPP` de `tools/fichas/build-fichas.py` |
| Q-16 | ¿"Agendar visita" ofrece horarios reales o es una **solicitud** que confirma un asesor? | Fase 4 (flujo principal de conversión) | Solicitud con fecha y franja horaria preferidas |
| Q-26 | **Logotipo oficial** y lineamientos de marca | Cierre de la Fase 5 | Dirección de arte con un logotipo tipográfico provisional claramente marcado |
| Q-29 | **Aviso de privacidad**, términos y cookies | Publicación de la R1 (no el diseño) | Textos provisionales marcados (D-04). **8 dic 2026:** aviso de privacidad redactado para este sitio en `/legal/aviso-de-privacidad/` con la razón social de kibah.com.mx/privacidad (KIBAH Inmobiliaria Digital, S.A. de C.V.). El aviso actual de ese sitio era una plantilla de promociones con el correo de otra empresa (totalcoach.com.mx), así que no se copió. **Aprobado por KIBAH y sus abogados el 8 dic 2026** tal como está (domicilio en Morelia, contacto@kibah.com.mx para ARCO, transferencia a desarrolladores de preventas, 20 días hábiles). Faltan los términos de uso |

### 🟠 Importantes

| ID | Pregunta | Afecta a |
|---|---|---|
| Q-01 | KPI y metas: prospectos al mes, conversión a visita, tiempo de respuesta | Priorización y analítica |
| Q-03 | ¿Inventario solo en CDMX o también otras plazas? | Arquitectura y buscador |
| Q-04 | ¿Habrá propiedades con "Precio a consultar"? | Tarjeta, filtros por presupuesto |
| Q-05 | ¿Audiencia extranjera? ¿Inglés y/o USD? | Arquitectura, SEO |
| Q-08 | Volumen aproximado de propiedades y de preventas | Paginación, filtros, inicio |
| Q-12 | Criterio para las destacadas y las preventas destacadas | Inicio |
| Q-13 | ¿Ubicación exacta, aproximada o solo la colonia? | Ficha, mapa |
| Q-15 | ¿Quién recibe cada formulario y por qué medio? | Integración (Fase 11) |
| Q-17 | ¿Se muestra al asesor responsable en la ficha? | Ficha |
| Q-18 | ¿Qué valor aporta la cuenta además de favoritos? | R2 |
| Q-20 | Relación con Iñaki Inmuebles y permiso de uso de imagen y portadas | R2 (High End Selection) |
| Q-21 | *(Actualizada por D-02)* ¿Confirman que High End Selection es una sección editorial de video? | R2 |
| Q-22 | ¿Los videos corresponden a propiedades del inventario actual? | R2 |
| Q-23 | Contenido y público de **KIBAH Marketing** | R2 |
| Q-24 | Campos exactos de los formularios de propietarios y de desarrolladores | R2 |
| Q-27 | Tono de voz: tú o usted, nivel de formalidad | Fase 5 y textos |
| Q-28 | Textos institucionales: historia, cifras, testimonios | Inicio y Nosotros |
| Q-30 | URLs de redes sociales y canal de YouTube. **Canal recibido:** https://www.youtube.com/@inakiinmuebles (Iñaki Inmuebles, enlazado en High End). Faltan las redes de KIBAH | Pie, High End |
| Q-31 | Datos de contacto oficiales: teléfonos, correo, dirección, horario. **Recibidos (7 dic 2026):** teléfono +52 55 2715 0540 y correo contacto@kibah.com.mx. La oficina no está abierta al público (solo con cita): no se publica dirección. Faltan horario y WhatsApp | Pie, Contacto (R1) |
| Q-32 | Dominio, hosting y sitio actual (redirecciones y SEO) | Integración |
| Q-33 | Analítica y píxeles a integrar | Aviso de cookies, integración |

### ⚪ Opcionales

| ID | Pregunta |
|---|---|
| Q-06 | Sitios de referencia que les gusten o disgusten, y por qué (el benchmark de la Fase 2 sirve de base para esta conversación) |
| Q-19 | ¿Inicio de sesión con Google o Apple, o solo correo? |
| Q-25 | Reclutamiento: ¿vacantes concretas o postulación abierta? |
| Q-34 | Navegadores o dispositivos de uso especial |

---

## 11. Destinos de enlaces en la primera entrega (D-05)

Regla: **una sección solo aparece si su llamada a la acción lleva a un destino que funciona.** No se publican páginas vacías ni avisos de "próximamente".

| Sección del inicio (L7) | En la R1 | En la R2 |
|---|---|---|
| 01 Portada y buscador | Resultados filtrados | Igual |
| 02 Propiedades destacadas | Fichas y resultados | Igual |
| 03 Explorar por zonas | Cada zona enlaza a **resultados filtrados** por esa zona | Enlaza a la página editorial de la zona |
| 04 Preventas destacadas | Fichas de preventa y listado de preventas | Igual |
| 05 High End Selection | **No aparece** (salvo que haya videos listos y los enlaces vayan directo a YouTube) | Sección y página propias |
| 06 Vende con KIBAH | **No aparece**; el pie de página ofrece "¿Quieres vender?" que lleva a **Contacto** con el motivo preseleccionado | Página Vender |
| 07 Somos KIBAH | Bloque breve **sin enlace** o se omite | Enlaza a Nosotros |
| 08 Contacto | Página de contacto | Igual; reclutamiento en su propia página |
| Menú: "Vender", "Nosotros" | "Vender" apunta a Contacto con motivo preseleccionado; "Nosotros" se omite | Páginas propias |
| Menú: "Iniciar sesión" | **Se omite**. El corazón lleva a Favoritos locales | Acceso y cuenta |
