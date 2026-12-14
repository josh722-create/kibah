# KIBAH · Project Brief

> Versión 0.1 · 7 dic 2026 · Fase 1: Análisis de requerimientos (en revisión)
> Fuente principal: `KIBAH_Propuesta_Visual_Web_v4.pdf` (14 oct 2026, 9 láminas)

---

## 1. Resumen

KIBAH es una inmobiliaria de Ciudad de México especializada en propiedades residenciales premium, con precios desde $8 millones de pesos. Necesita un sitio web nuevo que funcione como **escaparate editorial del inventario** y como **canal de captación de prospectos**: compradores, propietarios que quieren vender, desarrolladores y talento.

Nuestro alcance es el **diseño UX/UI y el desarrollo completo del frontend** en HTML, CSS y JavaScript vanilla (ES Modules), con datos simulados. Otro programador integrará después el backend, la base de datos y los servicios reales.

La propuesta visual v4 es el **punto de partida, no una maqueta definitiva**. Fija la intención: fotografía protagonista, búsqueda sencilla, ficha con contacto visible y prioridad en celular. Este proyecto la reinterpreta como una experiencia de lujo editorial, contemporánea y muy funcional.

## 2. Qué contiene la propuesta (inventario del PDF)

| Lámina | Contenido | Tipo |
|---|---|---|
| 1 | Portada: "Propuesta visual para la nueva web" | Presentación |
| 2 | Inicio (escritorio): hero con fotografía, buscador (zona + presupuesto), "Una selección de KIBAH" con 3 tarjetas | Maqueta |
| 3 | Resultados (escritorio): buscador con filtros, chips de filtros activos, orden, 3 tarjetas con favorito y compartir | Maqueta |
| 4 | Ficha de propiedad (escritorio): galería 1+2, datos, descripción, amenidades y panel lateral de contacto | Maqueta |
| 5 | Celular: inicio y ficha con barra fija "Agendar visita" y botón de WhatsApp | Maqueta |
| 6 | High End Selection: videos de "Recorridos con Iñaki Inmuebles" y redes de Iñaki y de KIBAH | Maqueta de baja fidelidad |
| 7 | Recorrido del inicio: 8 secciones en orden y la página propia de KIBAH Marketing | Arquitectura |
| 8 | Vender con KIBAH: dos accesos (Venta de propiedad / Desarrollos), formulario breve y confirmación | Funcional |
| 9 | Prioridades: primera y siguiente entrega, y puntos a validar | Planeación |

Todas las maquetas indican: *"Concepto visual. Fotografías, datos y precios ilustrativos. Logotipo oficial pendiente de integrar."*

## 3. Objetivos comerciales

1. **Generar prospectos calificados de compra.** El objetivo principal: convertir visitas en citas ("Agendar visita") y conversaciones por WhatsApp.
2. **Posicionar a KIBAH como referente del segmento premium en CDMX** con una presencia editorial y sofisticada, coherente con el ticket de $8M a más de $100M.
3. **Captar inventario.** Atraer propietarios que quieren vender (flujo "Venta de propiedad").
4. **Captar desarrollos para comercializar** con un servicio B2B para desarrolladores (flujo "Servicios para desarrolladores", D-01).
5. **Impulsar las preventas** como línea de negocio visible (sección propia en el inicio y la etiqueta "En preventa").
6. **Aprovechar el contenido de video** (High End Selection / Iñaki Inmuebles) como prueba social y motor de alcance en redes.
7. **Atraer talento** (reclutamiento de asesores).
8. **Dar a conocer KIBAH Marketing** como servicio adicional, con acceso discreto.
9. **Ordenar y unificar el inventario.** Datos consistentes como base del sitio (prioridad explícita de la primera entrega).

> Los KPI concretos (metas de prospectos, conversión, tiempo de respuesta) no aparecen en el PDF. Están en la lista de información por solicitar.

## 4. Audiencias

| Perfil | Necesidad principal | Punto de entrada probable |
|---|---|---|
| **Comprador residencial premium** (familia, ejecutivo, patrimonial) | Encontrar una propiedad en una zona concreta y dentro de su presupuesto; evaluarla con fotos y datos confiables; contactar con discreción y rapidez | Inicio, buscador, ficha desde redes o Google |
| **Inversionista / comprador de preventa** | Ver desarrollos, rangos de precio y unidades, fecha de entrega y plusvalía de la zona | Preventas destacadas, ficha de preventa |
| **Comprador aspiracional / audiencia de video** | Explorar propiedades de muy alto valor, consumir contenido | High End Selection, YouTube, redes |
| **Propietario vendedor** | Saber cómo trabaja KIBAH y solicitar una evaluación sin fricción | Vender, inicio sección 06 |
| **Desarrollador inmobiliario** | Encontrar un socio comercial para su proyecto | Vender › Servicios para desarrolladores |
| **Candidato / asesor inmobiliario** | Conocer la empresa y postularse | Nosotros, Trabaja con nosotros |
| **Cliente de marketing** | Contratar servicios de KIBAH Marketing | Página de KIBAH Marketing |
| **Comprador extranjero o expatriado** *(hipótesis por validar)* | Información en inglés y quizá precios de referencia en USD | Por definir |

## 5. Principios de experiencia (preliminares)

Estos principios guían las decisiones; la dirección de arte se define en la Fase 5.

1. **Editorial antes que portal.** Menos ruido que un portal masivo: curaduría, ritmo y espacio.
2. **La fotografía es el producto.** La interfaz la acompaña y no compite con ella.
3. **Confianza en los datos.** La misma propiedad muestra la misma información en todas partes.
4. **Contacto siempre a mano, sin presión.** Agendar y escribir están siempre disponibles, sin interrumpir.
5. **El celular primero.** Gran parte del tráfico llegará de redes sociales y de WhatsApp.
6. **Accesible y rápido.** WCAG 2.2 AA como objetivo, imágenes optimizadas y JavaScript ligero.
7. **Listo para integrarse.** La interfaz no depende de dónde vienen los datos.

## 6. Alcance

### Incluido
- Investigación, arquitectura de información, flujos, dirección de arte y design system.
- Diseño y maquetación responsive de todas las páginas y estados del sitio público.
- Componentes reutilizables en HTML, CSS y JS vanilla.
- Capa de datos simulados (JSON y servicios con interfaz asíncrona) que el backend reemplazará.
- Validación de formularios del lado del cliente y estados de envío simulados.
- QA responsive y de accesibilidad.
- Documentación técnica y contratos de datos para el programador backend.

### Fuera de alcance (lo integra el backend)
- Base de datos, API, autenticación real y persistencia de usuarios y favoritos.
- Envío real de formularios, correo, CRM y notificaciones.
- Panel de administración y CMS para dar de alta propiedades y contenido.
- Hosting, dominio, despliegue y renderizado del lado del servidor (SSR).
- Integraciones de terceros con claves (mapas, YouTube Data API, analítica), salvo dejar los puntos de integración preparados.
- Producción de fotografía, video y textos finales (los entrega el cliente).

## 7. Restricciones

- **Stack:** HTML5, CSS3 y JavaScript vanilla con ES Modules. Sin frameworks ni librerías de UI.
- **Datos:** todos simulados y separados de la interfaz.
- **Contenido gráfico:** las imágenes del PDF son ilustrativas y no se usan como material final.
- **Marca:** el logotipo oficial está pendiente; la marca no está definida en el PDF.
- **Proceso:** 11 fases con aprobación obligatoria antes de avanzar (ver [roadmap.md](roadmap.md)).

## 8. Riesgos principales

| Riesgo | Impacto | Mitigación |
|---|---|---|
| No hay fotografía real ni logo a tiempo | Alto: el diseño de lujo depende de la imagen | Imágenes provisionales con licencia claramente marcadas; solicitar material desde la Fase 1 |
| Inventario sin un modelo de datos común | Alto: es la causa de las inconsistencias de la propuesta | Definir el esquema de propiedad en la Fase 3 y validarlo con el backend |
| SEO de fichas renderizadas solo con JS | Alto en adquisición orgánica | Sitio multipágina con HTML semántico; recomendar renderizado del servidor o prerender en la integración |
| La clasificación de zonas no está definida | Medio: afecta al buscador, los filtros y las páginas por zona | Taxonomía propuesta en la Fase 3 y validación con el cliente |
| Marca de terceros (Iñaki Inmuebles) en el inicio | Medio: diluye la marca y depende de un acuerdo | Aclarar la relación y los permisos; definir el tratamiento editorial |
| Alcance de la primera entrega con enlaces a páginas de la segunda | Medio | Definir estados "próximamente" o páginas mínimas |
| Requisitos legales (aviso de privacidad, LFPDPPP) | Medio-alto | Consentimiento en todos los formularios; textos legales del cliente |

## 9. Documentos relacionados

- [requirements.md](requirements.md): requerimientos, páginas, componentes, flujos, backend, inconsistencias y pendientes.
- [roadmap.md](roadmap.md): fases, entregables y criterios de aprobación.
- [../CLAUDE.md](../CLAUDE.md): reglas de trabajo del proyecto.
