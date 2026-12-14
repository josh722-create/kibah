# Dirección de arte, navegación e inicio (fases 3, 5 y 7 integradas · D-08)

Estado: **en revisión**. Se revisa en el navegador: `/exploraciones/` (ver README).

## Conclusiones del benchmark que guían el diseño
- **Visual** (Fantastic Frank, The Modern House): fotografía grande, fondos marfil y neutros cálidos, serif editorial en títulos y sans en datos, mucho espacio negativo, composiciones asimétricas, tarjetas mínimas, navegación compacta con logotipo centrado.
- **Funcional** (The Agency, Sotheby's, Inmuebles24): buscador desde la primera pantalla; precio, zona y superficies siempre visibles y en el mismo orden para comparar; favoritos sin cuenta.
- **Evitar**: aspecto de portal masivo (filtros densos, banners, sellos) y de plantilla genérica (degradados, tarjetas redondeadas con sombra, iconos decorativos).

## Navegación
`Propiedades · Preventas · Zonas | KIBAH | Servicios ▾ · Nosotros · Contacto · ♡`
- Izquierda: lo que se compra. Derecha: la empresa. Servicios agrupa Vende tu propiedad, Servicios para desarrolladores y KIBAH Marketing (acceso discreto, D-11).
- Móvil: Menú · logotipo · favoritos; menú a pantalla completa.
- El logotipo oficial está en `assets/img/brand/kibah-logo.svg`.

## Tipografía vigente: Newsreader + Hanken Grotesk (D-14, revisada el 7 dic 2026)
**Newsreader** (titulares, logotipo de sección y pies destacados) + **Hanken Grotesk** (texto, interfaz, datos y tarjetas). Las dos tienen licencia SIL OFL 1.1 y están autoalojadas en `assets/fonts/`, con sus licencias en `assets/fonts/licencias/`. Es la tipografía por defecto del sitio: `:root` en [`css/tokens.css`](../css/tokens.css), con las `@font-face` en [`css/base/fonts.css`](../css/base/fonts.css).

> **Sustituye a Instrument Serif + Inter (combinación G).** G se aprobó primero, pero el usuario eligió después Newsreader + Hanken. G queda solo como evidencia y como opción en el laboratorio. No vuelvas a G aunque alguna instrucción antigua la mencione.

Reglas de uso:
- **Titulares** en Newsreader de peso ligero (340), con interlineado cerrado y tracking negativo ligero. Grandes solo en la portada y en «Somos». Los encabezados de sección y de página van de 26 a 32 px.
- **Itálica real** solo como acento puntual. Nunca itálicas falsas (`font-synthesis: none`).
- **Hanken Grotesk** discreta:
  - Navegación: 13 px.
  - Cuerpo: 14–16 px.
  - Tarjetas: nombre a 15 px; descripción, datos y precio a 12–13 px.
- **Precios y datos** con cifras tabulares (`tabular-nums lining-nums`).
- Mayúsculas solo en casos puntuales. Navegación, botones, etiquetas y metadatos van en tipo oración.

### Proceso (evidencia)
Al principio, las parejas iniciales (Newsreader + Hanken Grotesk, Instrument Serif + Instrument Sans) no se aprobaron. Al final se eligió Newsreader + Hanken (ver arriba). Después se compararon siete combinaciones en el **laboratorio** [`/exploraciones/tipografia.html`](../exploraciones/tipografia.html), que se conserva como evidencia y sigue aplicándose a las portadas con el selector «Tipografía» de la barra de revisión.

| | Serif | Sans | Licencias | Hallazgos |
|---|---|---|---|---|
| A | Sprat | Apfel Grotezk | OFL · OFL | Sprat sin itálica; **² ³ º ª dibujados a tamaño normal**; Apfel sin cifras tabulares |
| B | Nyght Serif | Ranade | OFL · **FFL** | Cobertura completa; Ranade sin cifras tabulares |
| C | Ortica Linear Light | Ronzino | OFL · OFL | Cobertura completa; Ortica sin itálica y muy fina por debajo de ~28 px |
| D | Boska | Apfel Grotezk | **FFL** · OFL | Cobertura completa; Apfel sin cifras tabulares |
| E | Happy Times at the IKOB | Apfel Grotezk | OFL · OFL | Faltan ² ³ en Happy Times |
| F | Équateur | Ronzino | OFL · OFL | Équateur: un solo estilo y faltan ² ³ º ª |
| G | Instrument Serif | Inter | OFL · OFL | Referencia Di Cabriolet. Titulares muy grandes; a Instrument Serif le faltan ² ³ (las unidades van en Inter); Inter completa y con cifras tabulares |

Combinaciones de Di Cabriolet **no incorporadas**: Rhymes + Akzidenz-Grotesk e Instrument Serif + Akzidenz-Grotesk. En el proyecto Di Cabriolet no hay archivos de Rhymes ni de Akzidenz-Grotesk, y ambas son comerciales (requieren licencia de pago). Para incluirlas: comprar las licencias web o elegir alternativas declaradas como tales.

- Cada familia tiene su propio ajuste (escala, peso, interlineado, tracking, énfasis) en [`css/exploraciones/type-lab.css`](../css/exploraciones/type-lab.css). Para hacerlo posible se añadieron tokens por familia (`--display-leading`, `--title-*`, `--em-*`, `--sans-scale`, `--ui-weight`) y `font-synthesis: none` (sin itálicas ni negritas falsas).
- Archivos oficiales sin modificar en `assets/fonts/lab/`, con su licencia y la autoría y procedencia en [CREDITOS.md](../assets/fonts/lab/CREDITOS.md).
- **FFL (Boska, Ranade)**: uso comercial y autoalojamiento permitidos, pero no se pueden modificar ni entregar a terceros; si se eligen, KIBAH debe descargarlas directamente de Fontshare.
- Regla para cualquier opción: superíndices y unidades («m²», «2.º») siempre en la sans.

## Paleta · aprobada (7 dic 2026)
Marfil `#F4EFE6` (fondo), papel `#FBF8F2`, crema `#EBE3D5`, arena `#D9CFBF`, tinta `#1F1C18`, tinta suave `#5B544A`, azul marino `#1D2833` y terracota `#9F4F37` / `#D29A7C`. El azul y el terracota vienen de la propuesta original. **Precio en tinta**; terracota solo como acento (INC-11). Todo el texto cumple AA.

## Portadas
- **A · Editorial asimétrica**: texto y buscador a la izquierda, fotografía vertical que sangra a la derecha y una imagen secundaria desplazada. Encabezado sólido. Ventaja: más carácter y lectura; el buscador nunca compite con la foto. Riesgo: en móvil la foto queda debajo del buscador.
- **B · Fotografía inmersiva**: foto a sangre con titular y barra de búsqueda integrada; encabezado transparente que se vuelve sólido. Ventaja: impacto inmediato y buscador de una línea. Riesgo: depende mucho de tener una fotografía excelente y oscurece parte de ella para garantizar el contraste.

Las secciones 02–09 son comunes a ambas para comparar solo la portada.

## Recursos provisionales y pendientes
- Fotografías de Pexels marcadas como provisionales (botón "Marcas" de la barra de revisión): [CREDITOS.md](../assets/img/provisional/CREDITOS.md).
- Teléfono y correo de contacto son ficticios (Q-31). Textos legales provisionales (D-04).
- Antes de publicar: concatenar el CSS (hoy usa `@import`), imágenes responsivas y renderizado en servidor de las secciones dinámicas (ver [seo-rendering.md](seo-rendering.md)).
- La barra de revisión (`js/dev/`, `review-bar.css`) es solo para exploraciones y no se publica.

## Refinamiento editorial de la homepage (7 dic 2026)
Referencias revisadas con Playwright: **Fantastic Frank** (capturas y medidas nuevas a 1440 y 390 px en `research/visual-refs/`) y **The Modern House** (su sitio devolvió un bloqueo anti-bots de Cloudflare a la navegación automatizada; no se intentó evitarlo y se usaron las capturas de la Fase 2 en `research/screenshots/the-modern-house/`). No se copia ninguna composición: se traducen principios.

| Principio observado | Cómo se traduce en KIBAH |
|---|---|
| FF usa dos familias y un solo peso; la jerarquía sale del tamaño, no del peso | Instrument Serif 400 en todos los titulares; Inter 400/500. Sin negritas. |
| Mayúsculas en solo el 3–4 % del texto (FF) | Mayúsculas solo en los rótulos de sección; todo lo demás en tipo oración. |
| La fotografía ocupa ~62 % de la página en escritorio y ~94 % en móvil (FF) | Fotos a sangre: portada, «Vende» (sangra a la izquierda), banda de «Somos» y tarjetas en móvil. |
| Retícula de propiedades en columnas grandes con una sola línea de datos (FF, TMH) | Destacadas en retícula asimétrica de 12 columnas: grande / pequeña desplazada y luego en espejo. Datos en una línea con cifras tabulares. |
| Itálica para lugares y matices (FF) | Itálica real como acento puntual (tres usos en toda la portada). |
| Lista de ciudades en serif grande como elemento gráfico (FF) | Índice de zonas en serif de 32 → 68 px como protagonista de la sección. |
| Separación generosa y ritmo pausado (FF, TMH) | `--space-section`: 88 → 176 px entre secciones. |
| Encabezados de sección que varían (TMH) | Tres composiciones de encabezado: estándar, desplazada (zonas) y a todo el ancho (High End). |

Evidencia: capturas «antes» (`kibah-antes-*`) y «después» (`kibah-despues-*`) de ambas portadas a 1440 y 390 px en `research/visual-refs/`; script de revisión en `research/tools/review-home.mjs` (errores de consola, desbordamiento horizontal y fuentes cargadas).

## Portada B: base de la homepage (7 dic 2026, pendiente de aprobación visual)
La portada A queda solo como evidencia. Auditoría medida con `research/tools/measure-refs.mjs` (estilos computados; The Modern House sigue devolviendo 403 y no se evitó el bloqueo):

| Medida (1440 px) | Fantastic Frank MX | B antes | B después |
|---|---|---|---|
| Alto de página | 8 322 px | 12 535 px | 7 869 px |
| Superficie de fotografía | 62 % (94 % móvil) | 32 % | 50 % (42 % móvil) |
| Encabezado / navegación | 56 px / 14 px | 73 px / 15 px | 56 px / 13 px |
| Margen lateral | 24 px | 50 px | 24 px |
| Títulos de sección | 32 px | 86 px | 37 px |
| Nombre de propiedad | 14 px (sans) | 32–52 px | 27 px (serif) |
| Precio | 12 px, en la línea de datos | 20 px w500 | 14 px w500, tabular |
| Separación entre fotos | 4 px | 150–490 px | 6 px |
| Foto → texto | 16 px | 24 px | 16 px |

Cambios: escala contenida (portada 80 px, momento editorial 60 px solo en «Somos», secciones 37 px), espaciado de 6/8/12/16 px entre elementos y 48–80 px entre secciones, retícula a dos columnas de fotos 3:2 sin asimetría forzada, tres recorridos iguales como en la propuesta, «Vende» con los cuatro pasos de cada acceso (PDF p. 8), mayúsculas eliminadas (el 6 % medido corresponde solo a las marcas «Imagen provisional» de revisión). Títulos alineados con el PDF: «Una selección de KIBAH», «Explorar por zonas», «Preventas destacadas», «Recorridos con Iñaki Inmuebles». El enlace al canal de YouTube y las redes (RF-14) se omiten hasta tener sus URLs (Q-30, D-05). Capturas: `research/visual-refs/kibah-b-antes-*` y `kibah-b-despues-*`.

## Decisiones que necesitamos
1. Aprobación visual de la portada B refinada.
2. Fotografía definitiva (la provisional sigue limitando el resultado).

### Tarjeta de propiedad: variante 1 (elegida por el usuario)

Se compararon tres pies de foto en `exploraciones/tarjetas.html` (Fantastic Frank, The Modern House, KIBAH). Se eligió la **variante 1**, con referencia en Fantastic Frank, y se aplicó a `js/components/property-card.js` y `css/components/property-card.css`:

- Nombre y zona en la sans (hoy Hanken Grotesk) a 15 px/1.35.
- Una línea de 12 px con recámaras, baños, m², precio en tinta y estatus (RF-30).
- 12 px de la foto al texto. Sin caja, sombra ni borde.
- Favorito («Destacados»): cuadro visible de 32 px (sin redondear), corazón de 16 px, área táctil de 44 px (RF-32). Sin perfil abre la ventana para crearlo.

Motivo: es la que mejor se lee como pie de fotografía y deja a la foto toda la jerarquía. El resumen del catálogo (`summary`) sigue en los datos, pero esta tarjeta no lo muestra.

**Favoritos fuera de la primera fase (8 dic 2026, a petición del usuario).** «Guardar» se retiró de todo el sitio: tarjetas, fichas de venta y preventa, y el contador del encabezado. `js/services/favorites.js` se conserva sin uso para la segunda fase (RF-32, RF-62, RF-63).

**Favorito retirado de la tarjeta (a petición del usuario, antecedente).** La tarjeta de propiedad ya no lleva el botón de favorito. Esto deja RF-32 en pausa hasta que el cliente lo confirme. `js/services/favorites.js` y el contador del encabezado siguen en el código, pero ya nada agrega favoritos.

### Cambio de tipografía y ajuste de la tarjeta (a petición del usuario)

- **Tipografía:** el usuario prefiere **Newsreader + Hanken Grotesk** (la pareja 1) sobre G. Ahora es la combinación por defecto en `css/tokens.css`, con las fuentes autoalojadas en `css/base/fonts.css`. G (Instrument Serif + Inter) queda como alternativa en la barra de revisión.
- **Tarjeta de propiedad:** conserva la variante 1, ahora en Hanken Grotesk: nombre y zona a 15 px, y datos clave y precio a 12 px. Se retiró el estatus "En venta".
- **Marca "Imagen provisional":** se retiró de la portada B y de los componentes. El campo `provisional` sigue en los datos y los créditos siguen en `assets/img/provisional/CREDITOS.md`; las imágenes siguen sin ser definitivas.

### Logotipo oficial

Se recibió el logotipo horizontal en SVG (`assets/img/brand/kibah-logo-original.svg`, relleno blanco). Se guardó una versión con `fill="currentColor"` en `assets/img/brand/kibah-logo.svg` y se integró en línea en el encabezado y el pie de las portadas. Así toma el color del contexto: marfil sobre la fotografía y tinta en el encabezado sólido. Mide 16 px de alto en móvil, 18 px en escritorio y entre 28 y 40 px en el pie. Resuelve INC-01.

Siguen pendientes el símbolo (para el favicon), la imagen Open Graph y los lineamientos de marca.

**Buscador del inicio:** se retiró el campo "Tipo" para seguir la propuesta (L1). Quedan "Colonia o zona" y "Presupuesto", más el botón Buscar. El parámetro `?tipo=` sigue disponible para el catálogo.

**High End Selection: videos reales.** El canal de Iñaki Inmuebles se enlaza desde la sección. Las tres tarjetas usan videos reales del canal en zonas del catálogo (Jardines del Pedregal, Lomas Virreyes y Polanco) y abren YouTube en una pestaña nueva. Sus portadas se descargaron del canal a `assets/img/videos/` (sin pedir imágenes a i.ytimg.com) y las tarjetas pasan a 16:9 para no recortarlas. Los títulos se pasaron a minúsculas de oración; la duración viene de YouTube. Sigue pendiente confirmar el permiso de uso de imagen (Q-20).

**High End Selection, 7 dic 2026.** Tres recorridos iguales, como en la propuesta (en móvil, carrusel horizontal con la siguiente tarjeta asomando). Etiqueta «Ver recorrido · duración» sobre un degradado inferior. Cada tarjeta muestra un título breve que no repite la ubicación y, debajo, la ubicación; el título real de YouTube (sin emojis, verificado con oEmbed) aparece en el reproductor. Al pulsar, el video se reproduce en una ventana dentro de la página (`<dialog>`, `youtube-nocookie.com`, RF-81: no se carga nada de YouTube antes del clic); sin JS o con Ctrl/Cmd + clic se abre YouTube. Debajo, «Sigue a Iñaki Inmuebles» con YouTube, Instagram y TikTok (tomados de la descripción del canal; no publica Facebook). Las redes de KIBAH van en el pie y solo aparecen cuando haya URL (Q-30).

### Decisión: portada B y Newsreader + Hanken Grotesk

El usuario decidió quedarse con la **portada B** y con **Newsreader + Hanken Grotesk**. Se retiró de la portada B la barra de revisión (cambio entre A y B, selector de tipografía, marcas) y la precarga de Instrument Serif e Inter. La portada A, el laboratorio tipográfico y la combinación G se conservan solo como evidencia en `exploraciones/`.
