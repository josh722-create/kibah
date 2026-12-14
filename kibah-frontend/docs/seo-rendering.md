# KIBAH · Requisitos de SEO y renderizado para el backend

> Versión 0.1 · 7 dic 2026 · Decisión D-06 (Fase 1)
> Para: el programador que integrará el backend. Se completará en la Fase 11 con los contratos de datos definitivos.

## 1. Por qué importa

El frontend se entrega en HTML, CSS y JS vanilla con **datos simulados que se insertan con JavaScript en el navegador**. Eso sirve para desarrollar, pero no para publicar:

- **Buscadores:** Google puede ejecutar JavaScript, pero lo hace en diferido y con menos fiabilidad. Otros buscadores y los motores de IA a menudo no lo ejecutan.
- **Vistas previas al compartir:** WhatsApp, Facebook, LinkedIn, X e iMessage **no ejecutan JavaScript**. Si el título, la imagen y el precio de una ficha no están en el HTML inicial, el enlace compartido aparece vacío. Para KIBAH esto es crítico, porque WhatsApp es su canal principal.

**Requisito principal:** las páginas indexables deben llegar del servidor con su **contenido y metadatos ya en el HTML**. El JavaScript del frontend solo **mejora** esa página (galería, filtros, favoritos) y no la construye desde cero.

## 2. Estrategia de renderizado

| Tipo de página | Renderizado requerido | Notas |
|---|---|---|
| Ficha de propiedad y de preventa | **Servidor** (SSR) o **generación estática** al publicar o editar la propiedad | Lo más importante del sitio |
| Resultados y listado de preventas | Servidor para la primera página de resultados; el JS actualiza al filtrar | Ver §4 sobre facetas |
| Zonas, inicio, Vender, Nosotros, High End, Contacto, legales | Estático o servidor | Contenido que cambia poco |
| Favoritos, cuenta, confirmaciones de formularios | Cliente (JS) | `noindex` |

- Cualquier tecnología de servidor sirve (plantillas en PHP, Node, Python, etc., o un generador estático). El frontend entregará **plantillas HTML** con la estructura final y marcas claras de dónde va cada dato.
- **No se recomienda el "renderizado dinámico"** (servir una versión a los bots y otra a las personas). Google lo considera una solución temporal, no una práctica recomendada. Lo correcto es el mismo HTML para todos.
- **Estado inicial:** cuando la página ya trae los datos en el HTML, el servidor puede incluir además un `<script type="application/json" id="initial-data">` con los mismos datos para que el JS no tenga que pedirlos otra vez. El frontend soportará ambos modos (datos simulados y datos inyectados).

## 3. URLs

| Página | URL de producción propuesta | URL en el frontend con datos simulados |
|---|---|---|
| Ficha | `/propiedades/{slug}/` | `/propiedad.html?id={id}` |
| Preventa | `/preventas/{slug}/` | `/preventa.html?id={id}` |
| Resultados | `/propiedades/?zona=polanco&precio=15-30&tipo=casa&superficie=250&recamaras=3&banos=2&estatus=venta&orden=precio-asc&pagina=2` (ese orden; sin vacíos ni valores por defecto) | Igual (`js/components/catalog.js`) |
| Zona | `/zonas/{slug}/` | `/zona.html?id={id}` |

### Arquitectura del sitio y destinos provisionales

### Fichas generadas

Las fichas de `/propiedades/{slug}/index.html` (venta, desde `js/data/mock/properties.json`) y de `/preventas/{slug}/index.html` (preventa, desde `developments.json`, RF-56) las escribe `tools/fichas/build-fichas.py` con la misma plantilla. La de preventa cambia solo lo distinto: precio «desde», rangos, tipologías, avance de obra, esquema de pago, entrega, amenidades del desarrollo, JSON-LD con `AggregateOffer` y el formulario «Solicitar información» (`reason=preventa`, con la tipología de interés en `unit`). Hay que **volver a ejecutarlo** (`python tools/fichas/build-fichas.py`) cada vez que cambien los datos, la cabecera o el pie de `propiedades/index.html`, que copia tal cual. El HTML ya trae todo el contenido, las metaetiquetas, Open Graph, `canonical` y JSON-LD (`RealEstateListing` + `BreadcrumbList`); el JS (`js/pages/property.js`) solo añade el visor de fotos, «Ver más», guardar, compartir, el diálogo de visita y las propiedades similares. Los datos de la propiedad van también en `<script id="initial-data">`. El backend sustituye el script por su plantilla de servidor o por su generación estática, con el mismo marcado.

Las URLs definitivas se mantienen. Mientras una página no exista, la homepage usa el destino provisional de la tabla (D-05). Esos destinos **no sustituyen** a las páginas previstas.

| Página | URL definitiva | Entrega | Destino provisional en la homepage |
|---|---|---|---|
| Resultados / catálogo | `/propiedades/` | Primera | Construido (`propiedades/index.html`) |
| Ficha | `/propiedades/{slug}/` | Primera | Construida: una carpeta por propiedad en venta (ver «Fichas generadas» abajo) |
| Preventas y ficha de preventa | `/preventas/`, `/preventas/{slug}/` | Primera | Ficha construida (`preventas/{slug}/index.html`, ver «Fichas generadas»). El listado `/preventas/` aún no: su destino provisional es `/propiedades/?estatus=preventa`, y reutilizará el catálogo con `data-fixed='{"estatus":"preventa"}'` |
| Legales | `/legal/aviso-de-privacidad/`, `/legal/terminos/`, `/legal/cookies/` | Primera | Aviso de privacidad construido (`tools/legal/build-legal.py` a partir de `tools/legal/aviso-de-privacidad.html`), aprobado el 8 dic 2026 e indexable; las cookies se explican en su sección 7. Términos: pendiente de texto |
| Contacto | `/contacto/` | Primera | **Hecha** (`contacto/index.html`, RF-84). `?motivo=` preselecciona el motivo. La portada conserva su sección `#contacto` |
| Vende tu propiedad | `/vender/propietarios/` | Siguiente | `/contacto/?motivo=…` con motivo «Vender una propiedad» (`data-contact-reason="vender"`) |
| Servicios para desarrolladores | `/vender/desarrolladores/` | Siguiente | `/contacto/?motivo=…` con motivo «Servicios para desarrolladores» (`desarrollador`) |
| Nosotros / Somos KIBAH | `/nosotros/` | Siguiente | Ancla `#somos` |
| Trabaja con nosotros | `/trabaja-con-nosotros/` | Siguiente | `/contacto/?motivo=…` con motivo «Trabajar en KIBAH» (`empleo`) |
| Zonas | `/zonas/`, `/zonas/{slug}/` | Siguiente | Resultados filtrados `/propiedades/?zona={id}` |
| High End Selection | `/high-end-selection/` | Siguiente | Sección `#high-end` y canal de YouTube |
| Favoritos y cuenta | `/favoritos/`, `/cuenta/` | Siguiente (PDF, pág. 9) | Corazón local en tarjetas; enlace del encabezado oculto (`hidden`, `data-future-href`) |
| KIBAH Marketing | `/marketing/` | Siguiente | Sin enlace público; único acceso preparado y oculto en el submenú Servicios |

- Slugs en minúsculas, sin acentos, separados por guiones y **estables**. Si el título cambia, la URL anterior hace una redirección 301.
- El slug debe incluir los datos distintivos (tipo, colonia y algún rasgo), no el título genérico: `departamento-terraza-polanco-v-seccion-210m2`.
- Una sola URL canónica por propiedad, aunque aparezca en varias zonas o listados.
- Redirecciones 301 desde el sitio anterior, si existe (pregunta Q-32).

### Encabezado global

El encabezado es un único componente: `partials/site-header.html` (marcado), `css/components/site-header.css` y `js/components/site-header.js`. Se incluye idéntico en todas las plantillas como parcial. El servidor marca la sección actual con `aria-current="page"` en el enlace correspondiente (escritorio y menú móvil); sin esa marca, el script la deduce de la URL.

## 4. Resultados y navegación por facetas

Los filtros generan miles de combinaciones de URL. Hay que controlar cuáles se indexan:

- **Indexables** (con texto e intención de búsqueda propios): zona, tipo + zona, preventas + zona. Por ejemplo, "departamentos en venta en Polanco". Llevan canonical a sí mismas y un título y una descripción únicos.
- **No indexables**: combinaciones de presupuesto, superficie, recámaras, amenidades y orden. Llevan `<meta name="robots" content="noindex, follow">` o canonical a la versión indexable más cercana.
- **Parámetros normalizados**: el mismo orden siempre y sin valores vacíos, para no duplicar URLs.
- **Paginación** con `?pagina=2`, canonical a sí misma (no a la página 1) y enlaces `<a href>` reales entre páginas. Si se usa "Cargar más", debe existir también la URL paginada.
- Los resultados vacíos devuelven 200 con contenido útil y `noindex`.

## 5. Metadatos por página

Todas las páginas llevan:

- `<html lang="es-MX">`, `<title>` y `<meta name="description">` únicos
- `<link rel="canonical">` absoluto
- Open Graph: `og:title`, `og:description`, `og:image` (1200×630, JPG ligero), `og:url`, `og:type`, `og:locale=es_MX`, `og:site_name`
- `twitter:card=summary_large_image`
- Iconos (iguales en todas las plantillas): `/favicon.ico` (16/32/48), `/favicon.svg` (marino; blanco en tema oscuro), `/apple-touch-icon.png` (180), `/site.webmanifest` (192 y 512 en `/assets/img/brand/icons/`) y `<meta name="theme-color" content="#1d2833">`. Salen del símbolo oficial `assets/img/brand/kibah-simbolo.svg`; `favicon.ico` debe servirse en la raíz del dominio.

Patrones propuestos (se ajustarán con el tono de voz):

| Página | `<title>` | `og:image` |
|---|---|---|
| Ficha | `{Tipo} en venta en {Colonia} · {m²} m² · {Precio} · KIBAH` | Foto principal de la propiedad |
| Preventa | `{Nombre del desarrollo}, preventa en {Colonia} · desde {Precio} · KIBAH` | Render principal |
| Resultados indexables | `{Tipo} en venta en {Zona} · KIBAH` | Imagen de la zona |
| Zona | `Vivir en {Zona}: propiedades y guía · KIBAH` | Imagen de la zona |

Si en algún momento hay versión en inglés: `hreflang` recíproco entre `es-MX` y `en`.

## 6. Datos estructurados (JSON-LD)

| Página | Tipos de schema.org |
|---|---|
| Global | `RealEstateAgent` u `Organization` (nombre, logo, contacto, redes en `sameAs`), `WebSite` |
| Ficha | `RealEstateListing` con `offers` (`price`, `priceCurrency: MXN`, disponibilidad) y el inmueble (`Apartment`, `SingleFamilyResidence`…) con `floorSize`, `numberOfRooms`, `numberOfBathroomsTotal` y la dirección a nivel de colonia |
| Todas las internas | `BreadcrumbList` |
| High End (videos) | `VideoObject` por video |

Los datos estructurados deben coincidir **exactamente** con lo visible en la página. El precio y el estatus se actualizan cuando cambian.

## 7. Ciclo de vida de una propiedad

| Situación | Respuesta recomendada |
|---|---|
| Propiedad activa | 200 |
| Apartada | 200, con estatus visible |
| Vendida o retirada (a decidir con el cliente, Q-11) | **Opción A:** 200 con estatus "Vendida", sin contacto, con propiedades similares y `noindex` pasado un tiempo. **Opción B:** 301 a los resultados de su zona |
| Nunca existió o se eliminó sin destino | **404 real** (no una página "no encontrada" con estado 200) |
| Cambio de slug | 301 a la nueva URL |

## 8. Sitemaps y robots

- `sitemap.xml` como índice, con sitemaps separados: propiedades, preventas, zonas y páginas. `lastmod` real (cambio de precio, fotos o estatus).
- `robots.txt` con la ubicación del sitemap. **No bloquear** CSS, JS ni imágenes. No bloquear con robots las URLs con `noindex` (si están bloqueadas, Google no ve la etiqueta).
- Favoritos, cuenta, confirmaciones y búsqueda interna llevan `noindex`.

## 9. Imágenes

- CDN con redimensionado bajo demanda y formatos AVIF o WebP con JPG de respaldo. El frontend usará `srcset` y `sizes` y necesita las URLs por tamaño (contrato en la Fase 11).
- Ancho y alto (o relación de aspecto) en los datos, para evitar saltos de diseño (CLS).
- `alt` descriptivo desde los datos ("Sala con terraza y vista al Bosque de Chapultepec"), no el nombre del archivo.
- La imagen del hero o la principal de la ficha se precarga y **no** lleva `loading="lazy"`.

## 10. Rendimiento y entrega

- Objetivos de Core Web Vitals (percentil 75, móvil): **LCP < 2.5 s, INP < 200 ms, CLS < 0.1**.
- HTTPS, HTTP/2 o HTTP/3, compresión Brotli o Gzip, caché larga para recursos con versión en el nombre y caché corta o validada para el HTML.
- Los ES Modules del frontend se pueden servir tal cual; un empaquetado o minificado opcional en el despliegue no cambia el código fuente.
- Cabeceras de seguridad: `Content-Security-Policy` compatible con YouTube y el proveedor de mapas, `Strict-Transport-Security`, `X-Content-Type-Options`, `Referrer-Policy`.

## 11. Analítica y consentimiento

- No cargar analítica ni píxeles antes del consentimiento de cookies (RL-05). El frontend expondrá el estado del consentimiento y una capa de eventos (`dataLayer`) con los eventos de conversión: agendar visita, clic en WhatsApp, envío de formularios, favorito y compartir.

## 12. Checklist para la integración

- [ ] Las fichas, preventas, zonas y la primera página de resultados llegan con el contenido en el HTML
- [ ] Título, descripción, canonical y Open Graph correctos (probar con el depurador de compartir de Facebook y enviando el enlace por WhatsApp)
- [ ] JSON-LD válido (Rich Results Test / validador de schema.org)
- [ ] Facetas no indexables con `noindex` o canonical
- [ ] Respuestas 404 y 301 reales
- [ ] Sitemaps generados y declarados en `robots.txt`
- [ ] Core Web Vitals dentro de los objetivos en móvil
- [ ] Analítica condicionada al consentimiento
