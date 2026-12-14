# KIBAH · Guía de integración para backend

> 9 dic 2026 · Para: el programador que conecta el backend, la base de datos, el registro de usuarios y la publicación de propiedades.
> Complementa a [seo-rendering.md](seo-rendering.md) (renderizado, URLs, metadatos) y a [requirements.md](requirements.md) (requerimientos con IDs RF-xx y preguntas al cliente Q-xx).

## 1. Qué recibes

Un frontend **completo y funcional con datos simulados**: HTML5, CSS3 y JavaScript vanilla con ES Modules. No hay frameworks, dependencias ni paso de compilación.

```bash
npx serve .            # o: python -m http.server 8080
# abrir http://localhost:8080/  (los ES Modules no funcionan con file://)
```

Todo lo que hoy es simulado está aislado en **`js/services/`** y **`js/data/mock/`**. La interfaz nunca lee JSON directamente. Para conectar el backend, sustituyes la implementación de cada servicio por `fetch` a tu API y **conservas las firmas y las formas de datos**. Con eso no hay que tocar componentes ni páginas.

## 2. Estructura

```
/
├── index.html                    Inicio
├── propiedades/index.html        Catálogo con filtros (venta y preventa)
├── propiedades/{slug}/index.html Fichas de venta (16, generadas)
├── preventas/{slug}/index.html   Fichas de preventa (4, generadas)
├── contacto/index.html           Contacto
├── destacados/index.html         Destacados del perfil (privada, noindex)
├── legal/aviso-de-privacidad/    Aviso de privacidad (aprobado por KIBAH y sus abogados)
├── 404.html, 500.html            Páginas de error (noindex)
├── favicon.ico, favicon.svg, apple-touch-icon.png, site.webmanifest
├── partials/site-header.html     Encabezado de referencia (idéntico en todas las páginas)
├── assets/
│   ├── fonts/                    Newsreader y Hanken Grotesk (OFL, licencias incluidas)
│   ├── img/                      brand/ (logotipo, símbolo, íconos), imágenes del sitio y provisionales (ver §7)
│   └── video/hero/               Video de portada optimizado (mp4/webm, escritorio y móvil)
├── css/                          tokens.css · base/ · components/ · pages/ · main.css (entrada)
├── js/
│   ├── main.js                   Entrada común; carga el módulo de cada página según <body data-page>
│   ├── components/               Un módulo por componente
│   ├── pages/                    home.js, property.js, favorites.js
│   ├── services/                 ← PUNTO DE INTEGRACIÓN
│   ├── data/mock/                ← datos simulados (se eliminan al integrar)
│   └── utils/                    dom.js (plantillas con escape), format.js (Intl es-MX)
├── tools/                        Generadores de las fichas y del aviso (Python 3, sin dependencias)
└── docs/                         Esta guía, SEO y renderizado, requerimientos, dirección de arte
```

Cada archivo de `js/services/` y `js/components/` empieza con un comentario que explica su propósito, sus entradas y salidas y su punto de integración.

## 3. Páginas

| Página | Archivo | `data-page` | Renderizado en producción |
|---|---|---|---|
| Inicio | `index.html` | `home` | Estático o servidor. Las secciones de tarjetas se llenan con JS desde los servicios |
| Catálogo | `propiedades/index.html` | `catalog` | Servidor para la 1.ª página de resultados; el JS filtra después. Filtros en la URL (ver seo-rendering §3–4) |
| Ficha de venta | `propiedades/{slug}/` | `property` + `data-kind="venta"` | **Servidor o estático al publicar.** Hoy las genera `tools/fichas/build-fichas.py` |
| Ficha de preventa | `preventas/{slug}/` | `property` + `data-kind="preventa"` | Igual que la de venta |
| Contacto | `contacto/index.html` | `contact` | Estático. `?motivo=` preselecciona el motivo |
| Destacados | `destacados/index.html` | `favorites` | Cliente (JS), con sesión. `noindex` |
| Aviso de privacidad | `legal/aviso-de-privacidad/` | `legal` | Estático. Fuente: `tools/legal/aviso-de-privacidad.html` |

**Encabezado y pie:** están copiados en cada HTML. En tu sistema de plantillas conviértelos en un parcial o *include* único. Las referencias son `partials/site-header.html` y el `<footer>` de `propiedades/index.html`.

**Fichas generadas:** `build-fichas.py` es, en la práctica, la especificación de la plantilla de ficha. Muestra qué dato va en qué lugar, qué metadatos lleva (title, description, canonical, Open Graph, JSON-LD `RealEstateListing` + `BreadcrumbList`) y el `<script type="application/json" id="initial-data">` con `{ kind, property, zone }`. Repite esa salida con tus plantillas. Si `#initial-data` existe, `js/pages/property.js` no vuelve a pedir los datos.

## 4. Servicios a conectar

Todas las funciones son `async` salvo las marcadas como síncronas. Los endpoints son una propuesta; puedes usar los nombres que prefieras si conservas la respuesta.

### Catálogo · `js/services/catalog.js`

| Función | Uso | Endpoint sugerido | Devuelve |
|---|---|---|---|
| `searchListings(query)` | Catálogo | `GET /api/listings?zona=&precio=&tipo=&superficie=&recamaras=&banos=&estatus=&orden=&pagina=` | `{ items, total, page, pageCount, pageSize }` |
| `countListings(query)` | Botón «Ver N propiedades» del panel de filtros | `GET /api/listings/count?…` | `number` |
| `getSelection({ limit, preventas })` | Inicio, «Una selección de KIBAH» (venta y preventa intercaladas) | `GET /api/listings/seleccion` | listing[] |
| `getFeaturedProperties`, `getFeaturedDevelopments` | Inicio | `GET /api/propiedades?destacadas=1`, `GET /api/preventas?destacadas=1` | propiedad[] / preventa[] |
| `getZones()` | Filtros, zonas del inicio | `GET /api/zonas` | zona[] |
| `getProperty(slug)`, `getDevelopment(slug)` | Ficha (solo si no hay `#initial-data`) | `GET /api/propiedades/{slug}`, `GET /api/preventas/{slug}` | objeto o `null` (→ 404) |
| `getSimilarProperties(p)`, `getSimilarDevelopments(d)` | «Similares» en la ficha | `GET /api/propiedades/{slug}/similares` | listing[] (3) |
| `getListingsByIds(ids)` | Página de destacados | `GET /api/listings?ids=KB-1024,PV-201` | listing[] en el orden recibido |

`PRICE_RANGES`, `SORTS` y `PAGE_SIZE` (12) son constantes de la interfaz. Los rangos de precio están en millones de MXN.

### Otros servicios

| Servicio | Funciones | Notas |
|---|---|---|
| `leads.js` | `submitLead(lead)` | Todos los formularios. Ver §5 |
| `account.js` | `getProfile()` (síncrona), `createProfile()`, `signIn()`, `signOut()` | Registro e inicio de sesión. Ver §6 |
| `favorites.js` | `getFavorites()`, `isFavorite(id)`, `toggleFavorite(id)`, `addFavorite(id)` (síncronas hoy) | Destacados del perfil. Ver §6 |
| `team.js` | `getTeam()` | Equipo (Roberto Martínez e Iñaki, cofundadores; faltan fotos) |
| `videos.js` | `getFeaturedVideos({ limit })` | High End Selection (videos de YouTube con `youtubeId`) |
| `social.js` | `getSocialProfiles({ ids, exclude })` | Redes de KIBAH (pie) y de Iñaki Inmuebles |
| `http.js` | `getMock(name)` | Lector de mocks. Desaparece al integrar |

Al quitar los mocks, elimina también `MOCK_LATENCY` en `catalog.js` y las esperas simuladas de `leads.js` y `account.js`.

### Contrato de datos

Los campos exactos están en `js/data/mock/*.json`. Es el contrato de la **interfaz**, no un esquema de base de datos.

- **Propiedad en venta** (`properties.json`): `id` («KB-1024»), `slug`, `operation: "venta"`, `status` («disponible»; en el catálogo solo se muestran las disponibles), `featured`, `type` (casa | departamento | penthouse), `title`, `summary`, `zoneId`, `price { amount, currency }`, `bedrooms`, `bathrooms`, `halfBathrooms`, `parking`, `builtArea`, `landArea`, `maintenance`, `image`, `gallery[]`, `amenities[]`, `yearBuilt`, `pets`, `description[]` (párrafos).
- **Preventa** (`developments.json`): `id` («PV-201»), `slug`, `name`, `featured`, `zoneId`, `type`, `priceFrom { amount, currency }`, `delivery`, `bedroomsRange [min,max]`, `bathroomsRange`, `areaRange`, `unitsAvailable`, `totalUnits`, `levels`, `progress { percent, stage, updated }`, `units[] { name, area, bedrooms, bathrooms, parking, priceFrom, available }`, `paymentPlan[]`, `amenities[]`, `description[]`, `image`, `gallery[]`.
- **Zona** (`zones.json`): `id` (slug), `name`, `borough` (alcaldía), `image`.
- **Imagen** (en todas partes): `{ src, alt, width, height }`. Siempre con `alt` significativo y con las dimensiones reales, que evitan saltos de diseño. Si das varias resoluciones, `js/components/media.js` arma el `srcset`.
- **Listing** (lo que devuelven las búsquedas): la propiedad o preventa normalizada con `url`, `operation`, `price`, `priceFrom: true` en preventas, rangos `*Max` y `zone` ya resuelta (`{ id, name, borough }`). La conversión está en `developmentToListing` y `propertyToListing` de `catalog.js`. Lo ideal es que la API la devuelva ya resuelta.

Moneda y números se formatean en el navegador con `Intl.NumberFormat('es-MX')`. La API debe mandar números, no cadenas con formato.

## 5. Formularios y prospectos

Todos los formularios envían con `submitLead(lead)` (`js/services/leads.js`). Hoy **no envían nada**: devuelven `{ ok: true, id }` tras una espera.

```js
{
  name, phone, email,
  reason,            // comprar | vender | preventa | desarrollador | empleo | otro | visita
  message,           // opcional
  privacyAccepted: true,     // obligatorio (aviso de privacidad)
  marketingAccepted,         // casilla opcional y separada
  source,            // inicio | contacto | ficha
  // solo en fichas:
  propertyId,        // KB-… o PV-…
  date, time,        // venta: fecha preferida y horario (indistinto | manana | tarde)
  unit,              // preventa: tipología de interés
}
```

- **Endpoint sugerido:** `POST /api/prospectos`. Si falla, lanza un `Error` con un mensaje legible para el usuario; el formulario lo muestra tal cual.
- **Validación:** el navegador ya valida, pero el servidor debe **volver a validar**: campos obligatorios, correo y teléfono de 10 dígitos o más.
- **Destino del prospecto** (correo, CRM, asignación a asesor): está pendiente de definir con el cliente (Q-15). `reason` y `source` sirven para clasificarlo.
- **Al conectar:** quita el texto «(Envío simulado: no se guardó ningún dato.)» de `js/components/contact-form.js`.
- **WhatsApp:** los enlaces usan `wa.me/525527150540` con un mensaje precargado (nombre, zona, clave y URL en las fichas). El cliente tiene que confirmar que ese número tiene WhatsApp (Q-14). Se cambia en `WHATSAPP` de `build-fichas.py` y en `contacto/index.html`.

## 6. Perfil y destacados (registro, sesión y corazón)

El cliente pidió que guardar una propiedad requiera un perfil. El flujo ya está diseñado y funcionando en simulación:

1. El visitante toca el corazón en una tarjeta o «Guardar» en una ficha.
2. Si no tiene sesión, se abre la ventana «Guarda tus destacados». Pide nombre, correo, contraseña (mínimo 8 caracteres), aceptación del aviso y novedades por correo (opcional). También ofrece cambiar a «Inicia sesión».
3. Al terminar, la propiedad queda guardada y aparece un aviso con enlace a `/destacados/`.
4. Con sesión, el corazón guarda o quita al instante. El encabezado muestra el número de destacados.

**Lo que debes implementar** (`js/services/account.js` y `favorites.js`):

| Función | Endpoint sugerido |
|---|---|
| `createProfile({ name, email, password, marketing })` | `POST /api/cuenta` → `{ name, email }` |
| `signIn({ email, password })` | `POST /api/sesion` → `{ name, email }` |
| `signOut()` | `DELETE /api/sesion` |
| `getProfile()` | Sesión actual. Hoy es síncrona y lee localStorage. Puedes inyectar el perfil en el HTML o cargarlo al inicio con `GET /api/sesion` y dejarlo en memoria |
| `getFavorites`, `isFavorite`, `toggleFavorite`, `addFavorite` | `GET /api/cuenta/destacados`, `PUT /api/cuenta/destacados/{id}`, `DELETE /api/cuenta/destacados/{id}` |

- **Contraseñas y sesión:** la simulación **no guarda contraseñas**. Usa cookies `httpOnly` y `Secure` para la sesión y nunca guardes el token en localStorage.
- **Eventos:** los servicios emiten `profile:change` y `favorites:change` en `window`. La interfaz se repinta con ellos, así que emítelos también cuando cambie el estado.
- **Si las funciones de destacados pasan a ser `async`,** ajusta las llamadas en `js/components/favorite.js` y `js/pages/favorites.js`. Son pocas y están señaladas.
- **Pendiente de diseño y alcance:** recuperar la contraseña, verificar el correo y editar el perfil (RF-64) todavía no tienen interfaz. Avísanos si los necesitas para la primera entrega.

## 7. Imágenes y archivos: ¿qué va con el proyecto y qué no?

| Archivos | Qué son | Qué hacer |
|---|---|---|
| `assets/img/brand/`, `favicon.*`, `apple-touch-icon.png`, `site.webmanifest` | Marca | **Van con el proyecto** tal cual. `favicon.ico` en la raíz del dominio |
| `assets/fonts/` | Tipografías (licencia OFL, se pueden alojar) | Van con el proyecto. Sirve los `.woff2` con caché larga |
| `assets/video/hero/` (14 MB) | Video de portada ya optimizado | Va con el proyecto. Opcional: servirlo desde un CDN (Cloudinary, Bunny, etc.) para ahorrar ancho de banda; solo cambian las rutas en `index.html` |
| `assets/img/somos/`, `vende/`, `zonas/`, `videos/` y `provisional/catalogo-hero-*` | Imágenes de secciones del sitio | Van con el proyecto. Si las zonas pasan a administrarse desde el CMS, se migran a tu almacenamiento de medios |
| `assets/img/provisional/` (fotos de propiedades) | **Fotos de ejemplo** (Pexels) de los datos simulados | **No se suben ni se migran.** Las fotos reales de cada propiedad las sube KIBAH desde el panel de publicación que construyas, y la API devuelve sus URLs en `image` y `gallery`. Cuando haya inventario real, estas fotos se eliminan |

**Recomendación para las fotos de propiedades:** guárdalas en un servicio de medios con transformación al vuelo (Cloudinary, imgix o el que prefieras) y entrega varias anchuras (por ejemplo 800, 1200 y 2000 px) en WebP o AVIF. Las tarjetas usan proporción 3:2 y la galería, la foto completa. La imagen para redes (`og:image`) debe medir 1200 × 630. Los créditos de cada imagen están en los `CREDITOS.md` de cada carpeta.

## 8. Antes de publicar

- [ ] Quitar `<meta name="robots" content="noindex">` de `index.html`. Se puso para la etapa de revisión; en `/destacados/` debe quedarse.
- [ ] `canonical`, `og:url` y `og:image` con URL absoluta `https://kibah.com.mx/…` en todas las páginas. Las fichas y el aviso ya la usan; el catálogo y contacto la tienen relativa y el inicio no la tiene.
- [ ] Imagen para compartir (`og:image`) del inicio, el catálogo y contacto. El cliente ya la envió; falta el archivo final.
- [ ] `sitemap.xml` y `robots.txt` (ver seo-rendering §8).
- [ ] CSS: `css/main.css` usa `@import` encadenados. Para producción, concaténalos en un solo archivo o usa varios `<link>`.
- [ ] Conectar los servicios (§4–6) y eliminar `js/data/mock/`, `js/services/http.js` y las latencias simuladas.
- [ ] Quitar el aviso de envío simulado de `contact-form.js`.
- [ ] Reemplazar las fotos provisionales por inventario real (§7).
- [ ] Configurar el servidor para que responda con `404.html` (estado 404) y `500.html` (estado 500/503) en la raíz. Ambas usan rutas absolutas y no dependen de la API (RF-87).
- [ ] Cabeceras: HTTPS, `Cache-Control` largo para `assets/`, `css/` y `js/` (o con versión en el nombre) y compresión gzip o brotli.

## 9. Pendientes del cliente que afectan al sitio

| Q | Qué falta | Dónde se nota |
|---|---|---|
| Q-14 | Confirmar que 55 2715 0540 tiene WhatsApp | Fichas, contacto |
| Q-15 | A dónde llegan los prospectos (correo, CRM, asesor) | Backend de formularios |
| Q-29 | Términos de uso. La leyenda de precios del pie está marcada como provisional | Pie, legales |
| Q-31 | Horario de atención | Contacto |
| — | Apellido y cargo de Iñaki, y fotos del equipo | Inicio, «Nuestro equipo» |
| — | Fotos reales de propiedades y renders de preventas; fotos de Polanco, Lomas y Pedregal | Todo el sitio |

## 10. Contacto

Dudas sobre la interfaz, los componentes o el contrato de datos: con el equipo de frontend. Cambios de contenido o de alcance: con KIBAH.
