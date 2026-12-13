"""Records a GIF of the real demo site: home page scroll, then a single post with the table of contents, then night mode.
Needs the demo site at BASE (see README). Output: assets/demo.gif"""
import pathlib, re, shutil, subprocess, tempfile, urllib.request
from playwright.sync_api import sync_playwright

BASE = "http://127.0.0.1:9410"
OUT = pathlib.Path(__file__).resolve().parent.parent / "demo.gif"
FFMPEG = shutil.which("ffmpeg") or r"C:\ffmpeg\ffmpeg.exe"
W, H, FPS = 720, 450, 10
home = urllib.request.urlopen(BASE + "/").read().decode()
post = re.search(r'href="(' + re.escape(BASE) + r'/[^"]+/a-pastel-guide[^"]*)"', home).group(1)

with tempfile.TemporaryDirectory() as tmp, sync_playwright() as p:
    b = p.chromium.launch(); pg = b.new_page(viewport={"width": 1280, "height": 800}); n = 0
    def snap(hold=1):
        global n
        for _ in range(hold):
            pg.screenshot(path=f"{tmp}/f{n:04d}.png"); n += 1
    def scroll(y0, y1, frames):
        for i in range(frames):
            t = i / max(1, frames - 1); t = t * t * (3 - 2 * t)   # ease in-out
            pg.evaluate(f"window.scrollTo(0,{y0 + (y1 - y0) * t})"); pg.wait_for_timeout(30); snap()
    def go(url):
        pg.goto(url, wait_until="networkidle"); pg.evaluate("document.fonts.ready"); pg.wait_for_timeout(500)
    go(BASE + "/"); snap(8)
    h = pg.evaluate("document.documentElement.scrollHeight"); scroll(0, min(h - 800, 1500), 28); snap(6)
    go(post); snap(8)
    toc = pg.evaluate("document.querySelector('.mt-toc').getBoundingClientRect().top + scrollY - 120")
    scroll(0, toc, 14); snap(8)
    h = pg.evaluate("document.documentElement.scrollHeight"); scroll(toc, min(h - 800, toc + 1900), 30); snap(6)
    pg.evaluate("window.scrollTo(0,0)"); pg.click("[data-mt-theme-toggle]"); pg.wait_for_timeout(400); snap(14)
    b.close()
    subprocess.run([FFMPEG, "-y", "-loglevel", "error", "-framerate", str(FPS), "-i", f"{tmp}/f%04d.png",
                    "-vf", f"scale={W}:-2:flags=lanczos,split[a][b];[a]palettegen=max_colors=80:stats_mode=diff[p];[b][p]paletteuse=dither=bayer:bayer_scale=5:diff_mode=rectangle",
                    "-loop", "0", str(OUT)], check=True)
    print("wrote", OUT, OUT.stat().st_size // 1024, "KB")
