# KIBAH · Frontend

Sitio web de **KIBAH**, inmobiliaria de propiedades residenciales premium en Ciudad de México (desde $8 millones MXN).

Este repositorio contiene el **diseño UX/UI y el frontend** del sitio. El backend, la base de datos y los servicios reales los integrará otro programador a partir de los contratos de datos documentados aquí.

> **Estado (9 dic 2026):** frontend entregado para integración con backend. Empieza por [docs/integration-guide.md](docs/integration-guide.md).

## Stack

- HTML5 semántico
- CSS3 (custom properties, sin preprocesadores)
- JavaScript vanilla con **ES Modules**
- Sin frameworks ni librerías de UI
- Datos simulados (JSON) separados de la interfaz y consumidos mediante servicios asíncronos

## Documentación

La investigación, las exploraciones de diseño y la propuesta visual original quedan en el repositorio de diseño; no forman parte de esta entrega.

| Documento | Contenido |
|---|---|
| [docs/project-brief.md](docs/project-brief.md) | Contexto, objetivos, audiencias, alcance y riesgos |
| [docs/requirements.md](docs/requirements.md) | Requerimientos, páginas, componentes, flujos, backend, inconsistencias, recursos y preguntas al cliente |
| [docs/integration-guide.md](docs/integration-guide.md) | **Guía de integración para backend**: servicios, contrato de datos, formularios, perfil y destacados, imágenes, checklist |
| [docs/seo-rendering.md](docs/seo-rendering.md) | Requisitos de SEO y renderizado para el backend |
| [docs/art-direction.md](docs/art-direction.md) | Dirección de arte, navegación y portadas en exploración |

## Estructura

Detalle completo en [docs/integration-guide.md §2](docs/integration-guide.md).

```
/
├── index.html                # Inicio
├── propiedades/ preventas/ contacto/ destacados/ legal/   # Páginas internas (una carpeta por URL)
├── assets/
│   ├── img/                  # Imágenes (provisionales marcadas como tales)
│   └── fonts/
├── css/
│   ├── tokens.css            # Variables de diseño
│   ├── base/                 # Reset, tipografía, utilidades
│   ├── components/           # Un archivo por componente
│   └── pages/                # Estilos específicos de página
├── js/
│   ├── main.js               # Punto de entrada común
│   ├── components/           # Lógica de componentes
│   ├── pages/                # Inicialización por página
│   ├── services/             # Acceso a datos (punto de integración con el backend)
│   ├── utils/                # Formato, URL, almacenamiento, validación
│   └── data/mock/            # Datos simulados (JSON)
└── docs/                     # Documentación del proyecto
```

## Cómo ejecutar

Los ES Modules no funcionan con `file://`; hace falta un servidor estático local. Cualquiera de estas opciones sirve:

```bash
npx serve .
# o
python -m http.server 8080
```

También funciona la extensión *Live Server* de VS Code. No hay paso de compilación.


## Integración con el backend

- Toda la información se obtiene a través de `js/services/`. Para conectar la API real basta con sustituir la implementación simulada por `fetch` y mantener las mismas firmas y formas de datos.
- Los contratos de datos, los endpoints esperados y los formularios están en [docs/integration-guide.md](docs/integration-guide.md).
- En [docs/requirements.md §7](docs/requirements.md) está la lista de funcionalidades que dependen del backend.

## Créditos de contenido

Las fotografías, datos y precios simulados son **ilustrativos** (créditos en los `CREDITOS.md` de cada carpeta de imágenes). Logotipo y símbolo oficiales en `assets/img/brand/`.
