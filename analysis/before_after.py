"""Before/after for the theme: the same 8 demo posts under a stock WordPress theme vs under Pastel Magazine.

  python analysis/before_after.py        (needs Node + `pip install playwright pillow` + `playwright install chromium`;
                                          the first run downloads WordPress through WordPress Playground)
"""
import json
import re
import subprocess
import sys
import tempfile
import time
import urllib.request
import textwrap
from pathlib import Path

import matplotlib
from PIL import Image, ImageDraw, ImageFont

W, PAD, PH = 1600, 40, 620  # canvas width, padding, panel image height
BG, PANEL, FG, DIM = (24, 24, 27), (39, 39, 42), (244, 244, 245), (161, 161, 170)


def _font(size, bold=False):
    name = "DejaVuSans-Bold.ttf" if bold else "DejaVuSans.ttf"
    return ImageFont.truetype(str(Path(matplotlib.get_data_path()) / "fonts" / "ttf" / name), size)


def grid(imgs, cols=2, w=380, h=300):
    """Tile images into a grid of cells (each fitted into w x h on white)."""
    rows = -(-len(imgs) // cols)
    g = Image.new("RGB", (cols * w, rows * h), "white")
    for i, im in enumerate(imgs):
        im = im.convert("RGB")
        im.thumbnail((w - 8, h - 8))
        g.paste(im, ((i % cols) * w + (w - im.width) // 2, (i // cols) * h + (h - im.height) // 2))
    return g


def compose(before, after, cap_before, cap_after, out):
    """Two labelled panels on a dark background, a short caption under each."""
    pw = (W - 3 * PAD) // 2
    ims = []
    for im in (before, after):
        im = im.convert("RGB")
        im.thumbnail((pw - 24, PH - 24))
        ims.append(im)
    ph = max(im.height for im in ims) + 24
    canvas = Image.new("RGB", (W, PAD + 70 + ph + 120), BG)
    d = ImageDraw.Draw(canvas)
    for k, (im, label, cap, col) in enumerate(zip(ims, ("Before", "After"), (cap_before, cap_after),
                                                  ((239, 120, 70), (52, 211, 153)))):
        x = PAD + k * (pw + PAD)
        d.text((x, PAD), label, font=_font(34, True), fill=col)
        d.rounded_rectangle((x, PAD + 70, x + pw, PAD + 70 + ph), 12, fill=PANEL)
        canvas.paste(im, (x + (pw - im.width) // 2, PAD + 70 + (ph - im.height) // 2))
        d.multiline_text((x, PAD + 70 + ph + 18), "\n".join(textwrap.wrap(cap, 62)), font=_font(19), fill=DIM, spacing=6)
    Path(out).parent.mkdir(parents=True, exist_ok=True)
    canvas.save(out)

from playwright.sync_api import sync_playwright

ROOT = Path(__file__).resolve().parents[1]
PORT = 9411
BASE = f"http://127.0.0.1:{PORT}"
bp = json.loads((ROOT / "demo" / "blueprint.json").read_text(encoding="utf-8"))


def serve(theme):
    """Start a Playground server with the demo content under `theme`; return the process."""
    steps = [dict(s, themeFolderName=theme) if s["step"] == "activateTheme" else s for s in bp["steps"]]
    f = Path(tempfile.mkdtemp()) / "blueprint.json"
    f.write_text(json.dumps(dict(bp, steps=steps)), encoding="utf-8")
    p = subprocess.Popen(["npx", "--yes", "@wp-playground/cli@latest", "server", "--port", str(PORT), "--blueprint", str(f),
                          "--mount-dir", str(ROOT / "theme" / "pastel-magazine"), "/wordpress/wp-content/themes/pastel-magazine",
                          "--mount-dir", str(ROOT / "demo"), "/demo"], shell=(sys.platform == "win32"),
                         stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
    for _ in range(240):
        try:
            if b"a-pastel-guide" in urllib.request.urlopen(BASE + "/", timeout=5).read():  # seed.php has finished
                return p
        except Exception:
            pass
        time.sleep(2)
    p.kill()
    raise SystemExit("Playground did not start")


def stop(p):
    if sys.platform == "win32":
        subprocess.run(["taskkill", "/F", "/T", "/PID", str(p.pid)], capture_output=True)
    else:
        p.kill()


def shoot(b):
    pg = b.new_page(viewport={"width": 1280, "height": 1000})
    pg.goto(BASE + "/", wait_until="networkidle")
    pg.wait_for_timeout(1500)
    path = Path(tempfile.mkdtemp()) / "s.png"
    pg.screenshot(path=str(path))
    pg.close()
    return Image.open(path)


shots = {}
with sync_playwright() as pw:
    b = pw.chromium.launch()
    for theme in ("twentytwentyfive", "pastel-magazine"):
        p = serve(theme)
        try:
            shots[theme] = shoot(b)
        finally:
            stop(p)
    b.close()
compose(shots["twentytwentyfive"], shots["pastel-magazine"],
        "Same 8 demo posts under the stock Twenty Twenty-Five theme, first screen",
        "Same content under Pastel Magazine: hero, card grid, author box, search",
        ROOT / "assets" / "before-after.png")
