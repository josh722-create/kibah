"""Generación estática de las fichas: /propiedades/{slug}/ (venta) y /preventas/{slug}/ (preventa).

Uso:  python tools/fichas/build-fichas.py
  Vuelve a ejecutarse cada vez que cambien js/data/mock/properties.json, developments.json o zones.json,
  o el encabezado y el pie de /propiedades/index.html (se copian de ahí para no duplicarlos a mano).

Qué hace (docs/seo-rendering.md, D-06):
  - Escribe el contenido completo en el HTML: título, precio, datos, descripción, amenidades y galería.
    WhatsApp, Google y los lectores sin JS ven la ficha entera.
  - <title>, description, canonical, Open Graph y JSON-LD (RealEstateListing + BreadcrumbList).
  - Los datos van también en <script id="initial-data"> para que js/pages/property.js no tenga que
    pedirlos otra vez (galería, compartir, similares, formulario).
Venta y preventa comparten plantilla (RF-56). La preventa cambia solo lo que es distinto: precio «desde»,
rangos, tipologías, avance de obra, esquema de pago, entrega, amenidades del desarrollo y el formulario
(«Solicitar información» con la tipología de interés en lugar de «Agendar visita» con fecha).
Integración con backend: el backend produce este mismo HTML (SSR o generación al publicar). Esta
herramienta solo sirve mientras los datos son simulados.
"""
import html, json, pathlib, re, urllib.parse

ROOT = pathlib.Path(__file__).resolve().parents[2]
SITE = "https://kibah.com.mx"   # dominio de producción supuesto por el correo oficial; ajustar si cambia
PHONE = ("55 2715 0540", "+525527150540")
# WhatsApp (RF-49): número general (Q-14). Se usa el teléfono oficial; pendiente de que el cliente confirme
# que tiene WhatsApp o dé otro número. Cambiarlo aquí y volver a generar.
WHATSAPP = "525527150540"
ICON_CAL = ('<svg class="button__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">'
            '<rect x="4" y="5.5" width="16" height="14.5" rx="1"/><path d="M4 10h16M8.5 3.5v4M15.5 3.5v4"/></svg>')
ICON_WA = ('<svg class="button__icon button__icon--solid" viewBox="0 0 24 24" aria-hidden="true" focusable="false">'
           '<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>')
TYPE = {"casa": "Casa", "departamento": "Departamento", "penthouse": "Penthouse"}
TYPE_PLURAL = {"casa": "casas", "departamento": "departamentos", "penthouse": "penthouses"}
SCHEMA_TYPE = {"casa": "SingleFamilyResidence", "departamento": "Apartment", "penthouse": "Apartment"}
LEGAL = ("Precios, superficies y disponibilidad sujetos a cambio sin previo aviso. Imágenes ilustrativas. "
         "La información no constituye una oferta vinculante. <em>(Texto legal provisional, pendiente de validación.)</em>")
LEGAL_PV = ("Preventa: precios, superficies, acabados, amenidades y fecha de entrega sujetos a cambio sin previo aviso "
            "y a lo que establezca el contrato de compraventa. Imágenes y renders ilustrativos. La información no "
            "constituye una oferta vinculante. <em>(Texto legal provisional, pendiente de validación.)</em>")
PRESALE_LIST = "/propiedades/?estatus=preventa"   # destino provisional de /preventas/ (seo-rendering.md)

e = lambda v: html.escape(str(v), quote=True)
money = lambda n: f"${n:,.0f} MXN"
num = lambda n: f"{n:,.0f}"
fmt = lambda n: f"{n:g}"
safe_json = lambda o: json.dumps(o, ensure_ascii=False).replace("</", "<\\/")


def baths(p):
    return fmt(p["bathrooms"] + 0.5 * (p.get("halfBathrooms") or 0))


def span(r, unit=""):
    """Rango «240 – 410 m²»; si los extremos coinciden, un solo valor."""
    lo, hi = (fmt(r[0]), fmt(r[1])) if not unit else (num(r[0]), num(r[1]))
    return (lo if lo == hi else f"{lo} – {hi}") + unit


def img_tag(im, *, sizes, eager=False, cls=""):
    attrs = f' width="{im["width"]}" height="{im["height"]}"' if im.get("width") else ""
    loading = ' fetchpriority="high"' if eager else ' loading="lazy"'
    c = f' class="{cls}"' if cls else ""
    return f'<img{c} src="{e(im["src"])}" alt="{e(im["alt"])}"{attrs} sizes="{sizes}" decoding="async"{loading}>'


def shell():
    """Encabezado y pie tomados del catálogo para que todas las páginas compartan la misma versión."""
    src = (ROOT / "propiedades/index.html").read_text(encoding="utf-8")
    header = re.search(r'<header class="site-header">.*?</header>', src, re.S).group(0)
    footer = re.search(r'<footer class="site-footer">.*?</footer>', src, re.S).group(0)
    return header, footer


# ---------------------------------------------------------------- Piezas comunes

def gallery_html(gallery, label):
    n = len(gallery)
    items = "".join(
        f'<li class="ficha-gallery__item"><a class="ficha-gallery__open" href="{e(im["src"])}" data-gallery-index="{i}">'
        f'{img_tag(im, sizes="(min-width: 64em) 50vw, 100vw" if i == 0 else "(min-width: 64em) 25vw, 100vw", eager=(i == 0))}'
        f'<span class="visually-hidden">Ver foto {i + 1} de {n} en grande</span></a></li>'
        for i, im in enumerate(gallery))
    return f"""<!-- Galería (RF-40, RF-41): retícula en escritorio, carrusel con contador en móvil; visor en js/components/gallery.js -->
  <section class="container ficha-gallery" data-gallery aria-label="{e(label)}">
    <ul class="ficha-gallery__track" data-gallery-track>
      {items}
    </ul>
    <p class="ficha-gallery__count numeric" aria-hidden="true"><span data-gallery-current>1</span> / {n}</p>
    <a class="button button--light ficha-gallery__all" href="{e(gallery[0]['src'])}" data-gallery-index="0">Ver las {n} fotos</a>
  </section>"""


def keys_html(keys):
    lis = "".join(f'<li><span class="ficha__key-value">{e(v)}</span><span class="ficha__key-label">{e(l)}</span></li>' for v, l in keys)
    return f'<ul class="ficha__keys numeric" aria-label="Datos principales">\n        {lis}\n      </ul>'


def section(sid, title, body):
    return f"""<section class="ficha__section" aria-labelledby="{sid}">
        <h2 class="ficha__h2" id="{sid}">{title}</h2>
        {body}
      </section>"""


def description_html(paragraphs):
    ps = "".join(f"<p>{e(par)}</p>" for par in paragraphs)
    return section("f-descripcion", "Descripción", f"""<div class="ficha__description" id="ficha-descripcion" data-readmore>
          {ps}
        </div>
        <button class="link-arrow ficha__readmore" type="button" data-readmore-toggle aria-controls="ficha-descripcion" aria-expanded="false" hidden>Ver más</button>""")


def specs_html(specs):
    rows = "".join(f"<div><dt>{e(k)}</dt><dd>{e(v)}</dd></div>" for k, v in specs)
    return section("f-caracteristicas", "Características", f'<dl class="ficha__specs numeric">\n          {rows}\n        </dl>')


def amenities_html(amenities, title="Amenidades"):
    lis = "".join(f"<li>{e(a)}</li>" for a in amenities)
    return section("f-amenidades", title, f'<ul class="ficha__amenities">\n          {lis}\n        </ul>')


def zone_html(zone, note, link_href, link_text):
    return section("f-ubicacion", "Ubicación", f"""<div class="ficha__zone">
          <div class="ficha__zone-media">{img_tag(zone['image'], sizes='(min-width: 64em) 20vw, (min-width: 48em) 30vw, 100vw')}</div>
          <div class="ficha__zone-text">
            <p class="ficha__zone-name">{e(zone['name'])}, <span>{e(zone['borough'])}</span></p>
            <p>{e(note)}</p>
            <a class="link-arrow" href="{e(link_href)}">{e(link_text)}</a>
          </div>
        </div>""")


def text_field(fid, name, label, kind="text", extra=""):
    return f"""<div class="field">
          <label class="field__label" for="{fid}">{label}</label>
          <input class="field__control" id="{fid}" name="{name}"{f' type="{kind}"' if kind != "text" else ""}{extra} required aria-describedby="{fid}-error">
          <p class="field__error" id="{fid}-error"></p>
        </div>"""


def dialog_html(*, title, meta, reason, item_id, success, submit, middle, message):
    """Diálogo con el formulario de la ficha (RF-48). `middle` son los campos propios de cada variante."""
    return f"""<dialog class="visit-dialog" data-visit-dialog aria-labelledby="visita-title">
    <div class="visit-dialog__head">
      <div>
        <h2 class="visit-dialog__title" id="visita-title">{e(title)}</h2>
        <p class="visit-dialog__meta">{e(meta)}</p>
      </div>
      <button class="visit-dialog__close" type="button" data-visit-close><span class="visually-hidden">Cerrar</span><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
    </div>
    <form class="contact-form" data-contact-form data-source="ficha" data-success="{e(success)}">
      <input type="hidden" name="reason" value="{reason}">
      <input type="hidden" name="propertyId" value="{e(item_id)}">
      <div class="contact-form__row contact-form__row--2">
        {text_field("v-name", "name", "Nombre", extra=' autocomplete="name"')}
        {text_field("v-phone", "phone", "Teléfono", "tel", ' inputmode="tel" autocomplete="tel" pattern="[\\d\\s+\\(\\)\\-]{10,}"')}
      </div>
      {text_field("v-email", "email", "Correo", "email", ' autocomplete="email"')}
      {middle}
      <div class="field">
        <label class="field__label" for="v-message">Mensaje <span class="is-optional">(opcional)</span></label>
        <textarea class="field__control" id="v-message" name="message" rows="3">{e(message)}</textarea>
      </div>
      <label class="check"><input type="checkbox" name="privacy" required> <span>He leído y acepto el <a href="/legal/aviso-de-privacidad/" target="_blank" rel="noopener">aviso de privacidad<span class="visually-hidden"> (se abre en otra pestaña)</span></a>.</span></label>
      <div class="contact-form__actions">
        <button class="button" type="submit">{e(submit)}</button>
        <p class="contact-form__status" data-form-status role="status"></p>
      </div>
    </form>
  </dialog>"""


def select_field(fid, name, label, options):
    opts = "".join(f'<option value="{e(v)}">{e(t)}</option>' for v, t in options)
    return f"""<div class="field">
          <label class="field__label" for="{fid}">{label}</label>
          <select class="field__control" id="{fid}" name="{name}">{opts}</select>
        </div>"""


TIME_OPTIONS = [("indistinto", "Indistinto"), ("manana", "Mañana (9 a 13 h)"), ("tarde", "Tarde (13 a 18 h)")]


def page(*, kind, url, title_tag, desc_meta, og_title, gallery, jsonld, breadcrumb, gallery_label, head_html,
         main_sections, legal, panel_price, panel_meta, cta, panel_note, wa_text, similar_title, similar_link, dialog, initial,
         header, footer):
    wa_href = f"https://wa.me/{WHATSAPP}?text={urllib.parse.quote(wa_text + ' ' + SITE + url)}"
    item = initial["property"]
    item_id, item_title = item["id"], item.get("title") or item.get("name")
    crumbs = "".join(f'<li><a href="{e(h)}">{e(t)}</a></li>' if h else f'<li aria-current="page">{e(t)}</li>' for t, h in breadcrumb)
    return f"""<!DOCTYPE html>
<html lang="es-MX" data-type="c" data-palette="blanco">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Generado por tools/fichas/build-fichas.py a partir de js/data/mock/. No editar a mano. -->
  <title>{e(title_tag)}</title>
  <meta name="description" content="{e(desc_meta)}">
  <link rel="canonical" href="{SITE}{url}">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="es_MX">
  <meta property="og:site_name" content="KIBAH">
  <meta property="og:title" content="{e(og_title)}">
  <meta property="og:description" content="{e(desc_meta)}">
  <meta property="og:url" content="{SITE}{url}">
  <meta property="og:image" content="{SITE}{e(gallery[0]['src'])}">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="preload" href="/assets/fonts/newsreader-var.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="/assets/fonts/hanken-grotesk-var.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" as="image" href="{e(gallery[0]['src'])}">
  <link rel="icon" href="/favicon.ico" sizes="32x32">
  <link rel="icon" href="/favicon.svg" type="image/svg+xml">
  <link rel="apple-touch-icon" href="/apple-touch-icon.png">
  <link rel="manifest" href="/site.webmanifest">
  <meta name="theme-color" content="#1d2833">
  <link rel="stylesheet" href="/css/main.css">
  <script type="application/ld+json">{safe_json(jsonld)}</script>
  <script type="module" src="/js/main.js"></script>
</head>
<body data-page="property" data-kind="{kind}">
<a class="skip-link" href="#contenido">Saltar al contenido</a>

{header}

<main id="contenido" class="ficha ficha--{kind}">
  <div class="container">
    <nav class="breadcrumb" aria-label="Ruta de navegación">
      <ol>
        {crumbs}
      </ol>
    </nav>
  </div>

  {gallery_html(gallery, gallery_label)}

  <div class="container ficha__layout">
    <div class="ficha__main">
      {head_html}

      {main_sections}

      <p class="ficha__legal">{legal}</p>
    </div>

    <!-- Panel de contacto fijo en escritorio (RF-46) -->
    <aside class="ficha__aside" aria-label="Contacto">
      <div class="ficha-panel">
        <p class="ficha-panel__price numeric">{e(panel_price)}</p>
        <p class="ficha-panel__meta">{e(panel_meta)}</p>
        <a class="button ficha-panel__cta" href="/contacto/?motivo={'preventa' if kind == 'preventa' else 'comprar'}" data-visit-open>{ICON_CAL}{e(cta)}</a>
        <a class="button button--outline ficha-panel__cta" href="{e(wa_href)}" target="_blank" rel="noopener">{ICON_WA}Escribir por WhatsApp</a>
        <div class="ficha-panel__tools">
          <button class="ficha-tool" type="button" data-fav="{e(item_id)}" data-fav-title="{e(item_title)}" aria-pressed="false" hidden><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/></svg><span data-fav-label>Guardar</span><span class="visually-hidden"> en tus destacados</span></button>
          <button class="ficha-tool" type="button" data-share hidden><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 15V4m0 0L8 8m4-4 4 4M5 13v6h14v-6"/></svg><span>Compartir</span></button>
        </div>
        <p class="ficha-panel__note">{e(panel_note)} Teléfono: <a href="tel:{PHONE[1]}">{PHONE[0]}</a></p>
        <p class="ficha-panel__status" role="status" data-share-status></p>
      </div>
    </aside>
  </div>

  <!-- Similares (RF-54): las pinta js/pages/property.js; sin resultados, la sección se oculta -->
  <section class="section" aria-labelledby="f-similares" data-similar hidden>
    <div class="container">
      <header class="section-head">
        <div class="section-head__main"><h2 class="t-h2" id="f-similares">{similar_title}</h2></div>
        <a class="link-arrow" href="{e(similar_link[0])}">{e(similar_link[1])}</a>
      </header>
      <ul class="property-grid" data-render="similar"></ul>
    </div>
  </section>

  <!-- Barra fija en móvil (RF-47): acción principal y WhatsApp con mensaje precargado (RF-49) -->
  <div class="ficha-bar">
    <a class="button" href="/contacto/?motivo={'preventa' if kind == 'preventa' else 'comprar'}" data-visit-open>{ICON_CAL}{e(cta)}</a>
    <a class="button button--whatsapp ficha-bar__wa" href="{e(wa_href)}" target="_blank" rel="noopener" aria-label="Escribir por WhatsApp">{ICON_WA}</a>
  </div>

  {dialog}
</main>

{footer}

<script type="application/json" id="initial-data">{safe_json(initial)}</script>
</body>
</html>
"""


# ---------------------------------------------------------------- Venta

def render_sale(p, zone, header, footer):
    t = TYPE[p["type"]]
    url = f"/propiedades/{p['slug']}/"
    price = money(p["price"]["amount"])
    place = f"{zone['name']}, {zone['borough']}"
    gallery = p.get("gallery") or [p["image"]]

    keys = [(f"{num(p['builtArea'])} m²", "Construcción")]
    if p.get("landArea"):
        keys.append((f"{num(p['landArea'])} m²", "Terreno"))
    keys += [(p["bedrooms"], "Recámaras"), (baths(p), "Baños"), (p["parking"], "Estacionamientos")]

    specs = [("Tipo", t), ("Construcción", f"{num(p['builtArea'])} m²")]
    if p.get("landArea"):
        specs.append(("Terreno", f"{num(p['landArea'])} m²"))
    specs += [("Recámaras", p["bedrooms"]), ("Baños completos", p["bathrooms"])]
    if p.get("halfBathrooms"):
        specs.append(("Medios baños", p["halfBathrooms"]))
    specs += [("Estacionamientos", p["parking"])]
    if p.get("yearBuilt"):
        specs.append(("Año de construcción", p["yearBuilt"]))
    if p.get("pets") is not None:
        specs.append(("Mascotas", "Se permiten" if p["pets"] else "No se permiten"))
    if p.get("maintenance"):
        specs.append(("Mantenimiento", f"{money(p['maintenance'])} al mes"))
    specs += [("Precio por m²", money(round(p["price"]["amount"] / p["builtArea"])) + " / m²"), ("Clave", p["id"])]

    desc_meta = f"{p['title']}: {t.lower()} en venta en {place}. {num(p['builtArea'])} m², {p['bedrooms']} recámaras, {baths(p)} baños. {price}."
    jsonld = [
        {"@context": "https://schema.org", "@type": "RealEstateListing", "name": p["title"], "url": SITE + url,
         "description": " ".join(p.get("description", [])), "image": [SITE + g["src"] for g in gallery],
         "offers": {"@type": "Offer", "price": p["price"]["amount"], "priceCurrency": "MXN",
                    "availability": "https://schema.org/InStock"},
         "about": {"@type": SCHEMA_TYPE[p["type"]], "floorSize": {"@type": "QuantitativeValue", "value": p["builtArea"], "unitCode": "MTK"},
                   "numberOfRooms": p["bedrooms"], "numberOfBathroomsTotal": float(baths(p)),
                   "address": {"@type": "PostalAddress", "addressLocality": zone["name"], "addressRegion": "Ciudad de México", "addressCountry": "MX"}}},
        breadcrumb_ld([("Inicio", "/"), ("Propiedades", "/propiedades/"), (zone["name"], f"/propiedades/?zona={zone['id']}"), (p["title"], url)]),
    ]
    head_html = f"""<header class="ficha__head">
        <p class="ficha__eyebrow"><span class="ficha__status">En venta</span><span aria-hidden="true"> · </span>Clave {e(p['id'])}</p>
        <h1 class="ficha__title">{e(p['title'])}</h1>
        <p class="ficha__place">{e(place)}</p>
        <p class="ficha__price numeric">{e(price)}</p>
      </header>

      {keys_html(keys)}"""
    sections = "\n\n      ".join([
        description_html(p.get("description", [])),
        specs_html(specs),
        amenities_html(p.get("amenities", [])),
        zone_html(zone, "La ubicación exacta se comparte al confirmar la visita.", f"/propiedades/?zona={zone['id']}", f"Ver propiedades en {zone['name']}"),
    ])
    middle = f"""<div class="contact-form__row contact-form__row--2">
        <div class="field">
          <label class="field__label" for="v-date">Fecha preferida <span class="is-optional">(opcional)</span></label>
          <input class="field__control" id="v-date" name="date" type="date" data-min-today>
        </div>
        {select_field("v-time", "time", "Horario", TIME_OPTIONS)}
      </div>"""
    dialog = dialog_html(
        title="Agendar visita", meta=f"{p['title']} · {zone['name']} · Clave {p['id']}", reason="visita", item_id=p["id"],
        success="Gracias, te llamaremos para confirmar la visita.", submit="Solicitar visita", middle=middle,
        message=f"Me interesa {p['title']} en {zone['name']} (clave {p['id']}). ¿Podemos agendar una visita?")
    return page(
        kind="venta", url=url, title_tag=f"{t} en venta en {zone['name']} · {num(p['builtArea'])} m² · {price} · KIBAH",
        desc_meta=desc_meta, og_title=f"{p['title']} · {zone['name']} · {price}", gallery=gallery, jsonld=jsonld,
        breadcrumb=[("Inicio", "/"), ("Propiedades", "/propiedades/"), (zone["name"], f"/propiedades/?zona={zone['id']}"), (p["title"], None)],
        gallery_label="Fotografías de la propiedad", head_html=head_html, main_sections=sections, legal=LEGAL,
        panel_price=price, panel_meta=f"{p['title']} · {zone['name']}", cta="Agendar visita",
        panel_note="Visitas solo con cita previa.",
        wa_text=f"Hola, me interesa {p['title']} en {zone['name']} (clave {p['id']}).", similar_title="Propiedades <em>similares</em>",
        similar_link=(f"/propiedades/?zona={zone['id']}", f"Ver más en {zone['name']}"), dialog=dialog,
        initial={"kind": "venta", "property": p, "zone": zone}, header=header, footer=footer)


# ---------------------------------------------------------------- Preventa (RF-56)

def breadcrumb_ld(items):
    return {"@context": "https://schema.org", "@type": "BreadcrumbList", "itemListElement": [
        {"@type": "ListItem", "position": i + 1, "name": name, "item": SITE + href} for i, (name, href) in enumerate(items)]}


def units_html(d):
    lis = "".join(
        f"""<li class="ficha-unit">
            <p class="ficha-unit__name">{e(u['name'])}</p>
            <p class="ficha-unit__specs">{num(u['area'])} m² · {u['bedrooms']} rec. · {fmt(u['bathrooms'])} baños · {u['parking']} est.</p>
            <p class="ficha-unit__price">Desde {e(money(u['priceFrom']))}</p>
            <p class="ficha-unit__stock">{u['available']} {'disponible' if u['available'] == 1 else 'disponibles'}</p>
          </li>""" for u in d["units"])
    return section("f-tipologias", "Tipologías", f'<ul class="ficha-units numeric">\n          {lis}\n        </ul>')


def progress_html(d):
    pr = d["progress"]
    return section("f-avance", "Avance de obra", f"""<div class="ficha-progress">
          <p class="ficha-progress__head"><span>{e(pr['stage'])}</span><span class="numeric">{pr['percent']} %</span></p>
          <div class="ficha-progress__bar" role="progressbar" aria-label="Avance de obra" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{pr['percent']}" aria-valuetext="{pr['percent']} %, {e(pr['stage'])}" style="--progress: {pr['percent']}%"><span></span></div>
          <p class="ficha-progress__note">Actualizado en {e(pr['updated'])}. Entrega estimada: {e(d['delivery'])}.</p>
        </div>""")


def plan_html(d):
    lis = "".join(
        f'<li><span class="ficha-plan__pct numeric">{s["percent"]} %</span><span class="ficha-plan__label">{e(s["label"])}</span>'
        f'<span class="ficha-plan__note">{e(s["note"])}</span></li>' for s in d["paymentPlan"])
    return section("f-pago", "Esquema de pago", f"""<ol class="ficha-plan">{lis}</ol>
        <p class="ficha-plan__foot">Esquema de referencia; el definitivo se acuerda con el desarrollador al apartar. <em>(Dato provisional.)</em></p>""")


def render_presale(d, zone, header, footer):
    t = TYPE[d["type"]]
    tp = TYPE_PLURAL[d["type"]]
    url = f"/preventas/{d['slug']}/"
    price = "Desde " + money(d["priceFrom"]["amount"])
    place = f"{zone['name']}, {zone['borough']}"
    gallery = d.get("gallery") or [d["image"]]
    high = max(u["priceFrom"] for u in d["units"])
    delivery_short = d["delivery"].replace(" trimestre de ", " trim. ")

    keys = [(span(d["areaRange"], " m²"), "Superficie"), (span(d["bedroomsRange"]), "Recámaras"),
            (span(d["bathroomsRange"]), "Baños"), (d["unitsAvailable"], "Disponibles"), (delivery_short, "Entrega")]
    specs = [("Tipo", f"{t}s"), ("Unidades totales", d["totalUnits"]),
             ("Unidades disponibles", d["unitsAvailable"]), ("Niveles", d["levels"]), ("Superficie", span(d["areaRange"], " m²")),
             ("Precio", f"{money(d['priceFrom']['amount'])} a {money(high)}"), ("Entrega estimada", d["delivery"]), ("Clave", d["id"])]

    desc_meta = (f"{d['name']}: preventa de {tp} en {place}. De {span(d['areaRange'], ' m²')}, {span(d['bedroomsRange'])} recámaras. "
                 f"Desde {money(d['priceFrom']['amount'])}. Entrega {d['delivery']}.")
    jsonld = [
        {"@context": "https://schema.org", "@type": "RealEstateListing", "name": d["name"], "url": SITE + url,
         "description": " ".join(d.get("description", [])), "image": [SITE + g["src"] for g in gallery],
         "offers": {"@type": "AggregateOffer", "lowPrice": d["priceFrom"]["amount"], "highPrice": high, "priceCurrency": "MXN",
                    "offerCount": d["unitsAvailable"], "availability": "https://schema.org/PreOrder"},
         "about": {"@type": "ApartmentComplex" if d["type"] != "casa" else "GatedResidenceCommunity",
                   "numberOfAccommodationUnits": d["totalUnits"], "numberOfAvailableAccommodationUnits": d["unitsAvailable"],
                   "address": {"@type": "PostalAddress", "addressLocality": zone["name"], "addressRegion": "Ciudad de México", "addressCountry": "MX"}}},
        breadcrumb_ld([("Inicio", "/"), ("Preventas", PRESALE_LIST), (zone["name"], f"{PRESALE_LIST}&zona={zone['id']}"), (d["name"], url)]),
    ]
    head_html = f"""<header class="ficha__head">
        <p class="ficha__eyebrow"><span class="ficha__status">En preventa</span><span aria-hidden="true"> · </span>Entrega {e(d['delivery'])}</p>
        <h1 class="ficha__title">{e(d['name'])}</h1>
        <p class="ficha__place">{e(t)}s en {e(place)}</p>
        <p class="ficha__price numeric">{e(price)}</p>
      </header>

      {keys_html(keys)}"""
    sections = "\n\n      ".join([
        description_html(d.get("description", [])),
        units_html(d),
        progress_html(d),
        plan_html(d),
        specs_html(specs),
        amenities_html(d.get("amenities", []), "Amenidades del desarrollo"),
        zone_html(zone, "La dirección exacta y la sala de ventas se comparten al agendar la cita.",
                  f"{PRESALE_LIST}&zona={zone['id']}", f"Ver preventas en {zone['name']}"),
    ])
    unit_options = [("", "Cualquiera")] + [(u["name"], f"{u['name']} · {num(u['area'])} m² · desde {money(u['priceFrom'])}") for u in d["units"]]
    middle = f"""<div class="contact-form__row contact-form__row--2">
        {select_field("v-unit", "unit", "Tipología de interés", unit_options)}
        {select_field("v-time", "time", "Horario para llamarte", TIME_OPTIONS)}
      </div>"""
    dialog = dialog_html(
        title="Solicitar información", meta=f"{d['name']} · {zone['name']} · Clave {d['id']}", reason="preventa", item_id=d["id"],
        success="Gracias, te enviaremos precios y planos y te llamaremos para resolver tus dudas.", submit="Solicitar información",
        middle=middle, message=f"Me interesa la preventa {d['name']} en {zone['name']} (clave {d['id']}). ¿Me pueden enviar precios, planos y disponibilidad?")
    return page(
        kind="preventa", url=url, title_tag=f"Preventa de {tp} en {zone['name']} · {d['name']} · desde {money(d['priceFrom']['amount'])} · KIBAH",
        desc_meta=desc_meta, og_title=f"{d['name']} · Preventa en {zone['name']} · {price}", gallery=gallery, jsonld=jsonld,
        breadcrumb=[("Inicio", "/"), ("Preventas", PRESALE_LIST), (zone["name"], f"{PRESALE_LIST}&zona={zone['id']}"), (d["name"], None)],
        gallery_label="Imágenes del desarrollo", head_html=head_html, main_sections=sections, legal=LEGAL_PV,
        panel_price=price, panel_meta=f"{d['unitsAvailable']} unidades disponibles · Entrega {d['delivery']}", cta="Solicitar información",
        panel_note="Atención en sala de ventas solo con cita previa.",
        wa_text=f"Hola, me interesa la preventa {d['name']} en {zone['name']} (clave {d['id']}).", similar_title="Otras <em>preventas</em>",
        similar_link=(PRESALE_LIST, "Ver todas las preventas"), dialog=dialog,
        initial={"kind": "preventa", "property": d, "zone": zone}, header=header, footer=footer)


def main():
    data = lambda name: json.loads((ROOT / f"js/data/mock/{name}.json").read_text(encoding="utf-8"))["items"]
    zones = {z["id"]: z for z in data("zones")}
    header, footer = shell()
    counts = {"venta": 0, "preventa": 0}
    jobs = [("propiedades", p, render_sale, "venta") for p in data("properties") if p.get("operation") == "venta"]
    jobs += [("preventas", d, render_presale, "preventa") for d in data("developments")]
    for folder, item, render, kind in jobs:
        out = ROOT / folder / item["slug"] / "index.html"
        out.parent.mkdir(parents=True, exist_ok=True)
        out.write_text(render(item, zones[item["zoneId"]], header, footer), encoding="utf-8", newline="\n")
        counts[kind] += 1
    print(f"{counts['venta']} fichas de venta en propiedades/{{slug}}/ y {counts['preventa']} de preventa en preventas/{{slug}}/")


if __name__ == "__main__":
    main()
