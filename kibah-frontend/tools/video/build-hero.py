"""Montaje del video del hero de KIBAH (desktop 16:9 y mobile 9:16) con FFmpeg.

Uso:  python tools/video/build-hero.py <ffmpeg> <carpeta_salida> [desktop|mobile] [--preview]
  - Sin --preview genera los archivos finales: kibah-hero-{v}.mp4 (H.264, faststart), .webm (VP9),
    kibah-hero-poster-{v}.webp y kibah-hero-preview-{v}.mp4. ~2 min por versión.
  - Con --preview solo genera kibah-hero-preview-{v}.mp4 para revisar. ~1 min por versión.
Lee los originales de assets/video/source/ sin modificarlos. Mismas escenas, cortes, duración y
corrección de color en ambas versiones; cada escena tiene un reencuadre propio por dispositivo.
Secuencia: Ángel → Departamento → Madre e hija → Reforma (el bucle une dos aéreas: Reforma → Ángel).
"""
import subprocess, sys, pathlib, tempfile

FF, OUT = sys.argv[1], pathlib.Path(sys.argv[2])
FLAGS = sys.argv[3:]
PREVIEW = "--preview" in FLAGS
SRC = pathlib.Path(__file__).resolve().parents[2] / "assets/video/source"
FPS = 25  # el clip más lento es de 25 fps: no se inventan cuadros

# Escenas: archivo, inicio, duración, corrección de color, encuadre desktop, encuadre mobile.
# Encuadre = (ancho, alto, x, y) en píxeles del original; x e y admiten expresión en t (reencuadre dinámico).
SCENES = [
    ("video 5.mp4", 0.6, 4.5, "eq=contrast=1.03:saturation=0.97:gamma=0.98",
     (2560, 1440, "300", "300+85*t"),     # acompaña el acercamiento: el Ángel queda a la derecha y arriba del titular;
                                          # x ≥ 300 deja fuera el logotipo de la fachada izquierda
     (810, 1440, "1455", "350+60*t")),    # el Ángel sobre el titular móvil, la avenida con jacarandas al fondo
    ("video 4.mp4", 5.5, 4.5, "eq=saturation=0.95",
     (3840, 2160, "0", "0"),
     (1214, 2160, "1159", "0")),          # eje de la puerta de cristal y la doble altura
    ("video 2.mp4", 5.0, 4.5, "eq=contrast=1.05:brightness=-0.02:saturation=0.95",
     (1920, 1080, "0", "0"),
     (608, 1080, "598", "0")),            # madre e hija completas, rostros en el tercio superior
    ("video 3.mp4", 1.0, 4.0, "eq=contrast=1.04:saturation=0.95",
     (3840, 2160, "0", "0"),
     (1214, 2160, "1083+33.6*t", "0")),   # avenida y torres; acompaña la deriva del dron
]
TARGET = {"desktop": (1920, 1080), "mobile": (720, 1280)}

# Compresión final por versión: el móvil pesa la mitad.
ENCODE = {
    "desktop": {"x264": ["-crf", "26", "-maxrate", "2400k", "-bufsize", "4800k"], "vp9": "37", "preview": "960:540"},
    "mobile":  {"x264": ["-crf", "27", "-maxrate", "1200k", "-bufsize", "2400k"], "vp9": "39", "preview": "360:640"},
}

def run(*args):
    subprocess.run([FF, "-v", "error", "-y", *map(str, args)], check=True)

def master(version, out):
    """Monta las cuatro escenas en un máster casi sin pérdida (CRF 12)."""
    W, H = TARGET[version]
    args, graph, labels = [], [], []
    for i, (f, ss, dur, grade, d, m) in enumerate(SCENES):
        args += ["-ss", ss, "-t", dur, "-i", SRC / f]
        cw, ch, x, y = d if version == "desktop" else m
        graph.append(f"[{i}:v]crop={cw}:{ch}:'{x}':'{y}',scale={W}:{H}:flags=lanczos,fps={FPS},setsar=1,{grade},format=yuv420p[s{i}]")
        labels.append(f"[s{i}]")
    graph.append("".join(labels) + f"concat=n={len(SCENES)}:v=1:a=0[v]")
    run(*args, "-filter_complex", ";".join(graph), "-map", "[v]", "-an", "-c:v", "libx264", "-crf", "12", "-preset", "medium", out)

def build(version, tmp):
    enc, name = ENCODE[version], f"kibah-hero-{{}}{version}"
    m = pathlib.Path(tmp) / f"master-{version}.mp4"
    master(version, m)
    run("-i", m, "-an", "-vf", f"scale={enc['preview']}", "-c:v", "libx264", "-crf", "28", "-preset", "slow",
        "-movflags", "+faststart", OUT / (name.format("preview-") + ".mp4"))
    if PREVIEW:
        return print("ok", version, "(preview)")
    run("-i", m, "-an", "-c:v", "libx264", "-preset", "slow", *enc["x264"], "-profile:v", "high", "-pix_fmt", "yuv420p",
        "-movflags", "+faststart", OUT / (name.format("") + ".mp4"))
    run("-i", m, "-an", "-c:v", "libvpx-vp9", "-crf", enc["vp9"], "-b:v", "0", "-row-mt", "1", "-cpu-used", "2",
        OUT / (name.format("") + ".webm"))
    run("-i", m, "-frames:v", "1", "-c:v", "libwebp", "-quality", "70", "-compression_level", "6", OUT / (name.format("poster-") + ".webp"))
    print("ok", version)

OUT.mkdir(parents=True, exist_ok=True)
with tempfile.TemporaryDirectory() as tmp:
    for v in [f for f in FLAGS if f in TARGET] or TARGET:
        build(v, tmp)
