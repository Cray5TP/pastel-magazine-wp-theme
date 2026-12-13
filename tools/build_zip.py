"""Builds dist/pastel-magazine-<version>.zip (top folder `pastel-magazine/`), ready for Appearance > Themes > Add New > Upload."""
import pathlib, re, zipfile

ROOT = pathlib.Path(__file__).resolve().parent.parent
THEME = ROOT / "theme" / "pastel-magazine"
version = re.search(r"^Version:\s*(\S+)", (THEME / "style.css").read_text(encoding="utf8"), re.M).group(1)
out = ROOT / "dist" / f"pastel-magazine-{version}.zip"
out.parent.mkdir(exist_ok=True)
with zipfile.ZipFile(out, "w", zipfile.ZIP_DEFLATED) as z:
    for f in sorted(THEME.rglob("*")):
        if f.is_file():
            z.write(f, "pastel-magazine/" + f.relative_to(THEME).as_posix())
print(f"wrote {out.relative_to(ROOT).as_posix()}  {out.stat().st_size / 1024:.1f} KB  ({len(zipfile.ZipFile(out).namelist())} files)")
