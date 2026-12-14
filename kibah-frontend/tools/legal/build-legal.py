"""Páginas legales: /legal/aviso-de-privacidad/index.html.

Uso:  python tools/legal/build-legal.py
  Envuelve el texto fuente (tools/legal/aviso-de-privacidad.html) con el encabezado y el pie de
  /propiedades/index.html. Volver a ejecutarlo si cambia el texto, el encabezado o el pie.

Con PROVISIONAL = True (texto en revisión, D-04) la página lleva `noindex`, el aviso «Documento en revisión»
y lo marcado con .legal-pending resaltado. El aviso de privacidad se aprobó el 8 dic 2026.
Integración con backend: el backend puede servir este mismo HTML como página estática o desde su CMS.
"""
import pathlib, re

ROOT = pathlib.Path(__file__).resolve().parents[2]
SITE = "https://kibah.com.mx"
PROVISIONAL = False   # aprobado por KIBAH y sus abogados el 8 dic 2026

PAGES = [{
    "source": "tools/legal/aviso-de-privacidad.html",
    "url": "/legal/aviso-de-privacidad/",
    "title": "Aviso de privacidad",
    "description": "Cómo KIBAH Inmobiliaria Digital, S.A. de C.V. trata los datos personales que compartes en este sitio y cómo ejercer tus derechos ARCO.",
}]


def shell():
    src = (ROOT / "propiedades/index.html").read_text(encoding="utf-8")
    header = re.search(r'<header class="site-header">.*?</header>', src, re.S).group(0)
    footer = re.search(r'<footer class="site-footer">.*?</footer>', src, re.S).group(0)
    return header, footer


def render(page, header, footer):
    body = (ROOT / page["source"]).read_text(encoding="utf-8")
    body = re.sub(r"^\s*<!--.*?-->\s*", "", body, flags=re.S)   # quita el comentario de trabajo del texto fuente
    robots = '\n  <meta name="robots" content="noindex">' if PROVISIONAL else ""
    review = ("""
      <p class="legal__review" role="note"><strong>Documento en revisión.</strong> Este texto está pendiente de aprobación por KIBAH y su asesor legal. Lo resaltado está por confirmar.</p>"""
              if PROVISIONAL else "")
    return f"""<!DOCTYPE html>
<html lang="es-MX" data-type="c" data-palette="blanco">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Generado por tools/legal/build-legal.py a partir de {page['source']}. No editar a mano. -->
  <title>{page['title']} · KIBAH</title>
  <meta name="description" content="{page['description']}">{robots}
  <link rel="canonical" href="{SITE}{page['url']}">
  <link rel="preload" href="/assets/fonts/hanken-grotesk-var.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="icon" href="/favicon.ico" sizes="32x32">
  <link rel="icon" href="/favicon.svg" type="image/svg+xml">
  <link rel="apple-touch-icon" href="/apple-touch-icon.png">
  <link rel="manifest" href="/site.webmanifest">
  <meta name="theme-color" content="#1d2833">
  <link rel="stylesheet" href="/css/main.css">
  <script type="module" src="/js/main.js"></script>
</head>
<body data-page="legal">
<a class="skip-link" href="#contenido">Saltar al contenido</a>

{header}

<main id="contenido" class="legal{' legal--provisional' if PROVISIONAL else ''}">
  <div class="container">
    <nav class="breadcrumb" aria-label="Ruta de navegación">
      <ol><li><a href="/">Inicio</a></li><li aria-current="page">{page['title']}</li></ol>
    </nav>
    <article class="legal__article">
      <header class="legal__head">
        <h1 class="legal__title">{page['title']}</h1>{review}
      </header>
      {body.strip()}
    </article>
  </div>
</main>

{footer}
</body>
</html>
"""


def main():
    header, footer = shell()
    for page in PAGES:
        out = ROOT / page["url"].strip("/") / "index.html"
        out.parent.mkdir(parents=True, exist_ok=True)
        out.write_text(render(page, header, footer), encoding="utf-8", newline="\n")
        print("generada", out.relative_to(ROOT).as_posix())


if __name__ == "__main__":
    main()
