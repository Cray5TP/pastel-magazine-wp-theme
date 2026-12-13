"""Draws the demo featured images (abstract pastel gradients with stars), so no third-party pictures are used."""
import math, pathlib, random
from PIL import Image, ImageDraw, ImageFilter

OUT = pathlib.Path(__file__).parent / "images"
PALETTES = [
    ("#6F87DA", "#A395D8", "#4FB6CC"), ("#A395D8", "#F2A9C4", "#F5C542"), ("#4FB6CC", "#6F87DA", "#2E3A78"),
    ("#F5C542", "#F2A9C4", "#A395D8"), ("#2E3A78", "#4B4A8F", "#4FB6CC"), ("#8FD3C8", "#6F87DA", "#A395D8"),
]
def rgb(h): return tuple(int(h[i:i + 2], 16) for i in (1, 3, 5))

def lerp(a, b, t): return tuple(int(a[i] + (b[i] - a[i]) * t) for i in range(3))

def make(i, pal, w=1200, h=800):
    random.seed(i)
    c = [rgb(x) for x in pal]
    img = Image.new("RGB", (w, h))
    px = img.load()
    for y in range(h):
        for x in range(w):
            t = (x / w * 0.6 + y / h * 0.4)
            px[x, y] = lerp(c[0], c[1], t * 2) if t < .5 else lerp(c[1], c[2], (t - .5) * 2)
    glow = Image.new("RGB", (w, h), (255, 255, 255)); m = Image.new("L", (w, h), 0); d = ImageDraw.Draw(m)
    for _ in range(4):
        r = random.randint(120, 260); x = random.randint(0, w); y = random.randint(0, h); d.ellipse((x - r, y - r, x + r, y + r), fill=random.randint(40, 90))
    img = Image.composite(glow, img, m.filter(ImageFilter.GaussianBlur(60)))
    d = ImageDraw.Draw(img, "RGBA")
    for _ in range(70):
        x, y, r = random.randint(0, w), random.randint(0, h), random.choice([1.5, 2, 2.5, 3])
        d.ellipse((x - r, y - r, x + r, y + r), fill=(255, 255, 255, random.randint(120, 230)))
    for _ in range(5):
        x, y, s = random.randint(60, w - 60), random.randint(60, h - 60), random.randint(14, 30)
        d.polygon([(x, y - s), (x + s * .25, y - s * .25), (x + s, y), (x + s * .25, y + s * .25), (x, y + s), (x - s * .25, y + s * .25), (x - s, y), (x - s * .25, y - s * .25)], fill=(255, 255, 255, 235))
    img.save(OUT / f"demo-{i + 1}.jpg", quality=84)

if __name__ == "__main__":
    OUT.mkdir(exist_ok=True)
    for i, p in enumerate(PALETTES): make(i, p)
    make(6, PALETTES[0][::-1], 1920, 800)  # hero banner
