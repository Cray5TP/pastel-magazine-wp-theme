"""Takes real screenshots of the demo site served by WordPress Playground (http://127.0.0.1:9410)."""
import pathlib, re, urllib.request
from playwright.sync_api import sync_playwright

BASE = "http://127.0.0.1:9410"
OUT = pathlib.Path(__file__).resolve().parent.parent / "assets" / "shots"
OUT.mkdir(parents=True, exist_ok=True)
home = urllib.request.urlopen(BASE + "/").read().decode()
post = next(u for u in re.findall(r'href="(http://127[^"]+/a-pastel-guide[^"]*)"', home))

with sync_playwright() as p:
    b = p.chromium.launch()
    for name, vp, scale in (("desktop", (1440, 900), 1), ("mobile", (390, 844), 2)):
        pg = b.new_page(viewport={"width": vp[0], "height": vp[1]}, device_scale_factor=scale)
        for label, url in (("home", BASE + "/"), ("post", post)):
            pg.goto(url, wait_until="networkidle"); pg.evaluate("document.fonts.ready"); pg.wait_for_timeout(600)
            pg.screenshot(path=str(OUT / f"{label}-{name}.png"))                       # first screen
            pg.screenshot(path=str(OUT / f"{label}-{name}-full.png"), full_page=True)   # whole page
        if name == "desktop":
            pg.goto(BASE + "/", wait_until="networkidle")
            pg.click("[data-mt-theme-toggle]"); pg.wait_for_timeout(500)
            pg.screenshot(path=str(OUT / "home-desktop-dark.png"))
        pg.close()
    pg = b.new_page(viewport={"width": 1440, "height": 900}, device_scale_factor=2)   # sharp element crops for the feature figure
    for url, sels in ((BASE + "/", ((".mt-grid", "cards"),)), (post, ((".mt-aside", "aside"), (".mt-toc", "toc"), (".mt-article__meta", "meta"), (".mt-authorbox", "author")))):
        pg.goto(url, wait_until="networkidle"); pg.evaluate("document.fonts.ready"); pg.wait_for_timeout(500)
        pg.evaluate("window.scrollTo(0, document.body.scrollHeight)"); pg.wait_for_timeout(1200)   # trigger lazy images
        for sel, f in sels:
            pg.locator(sel).first.screenshot(path=str(OUT / f"crop-{f}.png"))
    pg.close()
    pg = b.new_page(viewport={"width": 1200, "height": 900})   # WordPress theme screenshot.png (1200x900)
    pg.goto(BASE + "/", wait_until="networkidle"); pg.evaluate("document.fonts.ready"); pg.wait_for_timeout(600)
    pg.screenshot(path=str(OUT.parent.parent / "theme/pastel-magazine/screenshot.png"))
    b.close()
print(post)
