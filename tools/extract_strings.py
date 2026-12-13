"""Lists every translatable string in the theme (stdout), used by make_i18n.py."""
import pathlib, re, sys
THEME = pathlib.Path(__file__).resolve().parent.parent / "theme" / "pastel-magazine"
FN = r"(?:__|_e|esc_html__|esc_html_e|esc_attr__|esc_attr_e|_x)"
PAT = re.compile(FN + r"""\(\s*(?:'((?:[^'\\]|\\.)*)'|"((?:[^"\\]|\\.)*)")\s*,\s*(?:'((?:[^'\\]|\\.)*)'\s*,\s*)?'pastel-magazine'""")

def strings():
    seen = {}
    for f in sorted(THEME.glob("*.php")):
        text = f.read_text(encoding="utf8")
        for m in PAT.finditer(text):
            single, double, ctx = m.groups()
            raw = single if single is not None else double
            msg = raw.replace("\\'", "'").replace("\\n", "\n").replace('\\"', '"')
            seen.setdefault((ctx, msg), f"{f.name}:{text[:m.start()].count(chr(10)) + 1}")
    return seen

if __name__ == "__main__":
    for (ctx, msg), where in strings().items():
        print(where, repr(ctx), repr(msg))
