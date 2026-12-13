"""Approximate WordPress Theme Check rules (the real plugin was not run). Prints PASS/FAIL per rule; exits 1 on failure."""
import pathlib, re, subprocess, sys, os, struct
ROOT = pathlib.Path(__file__).resolve().parent.parent
T = ROOT / "theme" / "pastel-magazine"
PHP = os.environ.get("PHP", "php")
fails = []
n_checks = 0
def check(name, ok, detail=""):
    global n_checks
    n_checks += 1
    print(("PASS " if ok else "FAIL ") + name + (f"  {detail}" if detail else ""))
    if not ok: fails.append(name)

css = (T / "style.css").read_text(encoding="utf8")
for h in ("Theme Name", "Theme URI", "Author", "Description", "Version", "License", "License URI", "Text Domain", "Requires at least", "Requires PHP", "Tested up to"):
    check(f"style.css header: {h}", re.search(rf"^{h}:\s*\S", css, re.M) is not None)
check("index.php exists", (T / "index.php").exists())
check("functions.php exists", (T / "functions.php").exists())
check("license.txt exists", (T / "license.txt").exists())
w, h = struct.unpack(">II", (T / "screenshot.png").read_bytes()[16:24])
check("screenshot.png is 1200x900", (w, h) == (1200, 900), f"{w}x{h}")
php_files = sorted(T.glob("*.php"))
for f in php_files:
    r = subprocess.run([PHP, "-l", str(f)], capture_output=True, text=True)
    check(f"php -l {f.name}", r.returncode == 0, "ok" if r.returncode == 0 else (r.stdout + r.stderr).strip())
src = "\n".join(f.read_text(encoding="utf8") for f in php_files)
for tag, pat in (("wp_head()", "wp_head("), ("wp_footer()", "wp_footer("), ("body_class()", "body_class("), ("wp_body_open()", "wp_body_open("), ("language_attributes()", "language_attributes("),
                 ("skip link", "skip-link"), ("add_theme_support title-tag", "'title-tag'"), ("add_theme_support automatic-feed-links", "automatic-feed-links"), ("comment-reply enqueue", "comment-reply")):
    check(f"uses {tag}", pat in src)
check("no eval/base64_decode/exec", not re.search(r"\b(eval|base64_decode|shell_exec|passthru|system)\s*\(", src))
check("ABSPATH guard in every php", all("ABSPATH" in f.read_text(encoding="utf8") for f in php_files))
doms = set(re.findall(r"""(?:__|_e|_x|esc_html__|esc_html_e|esc_attr__|esc_attr_e)\(.*?,\s*'([a-z-]+)'\s*\)""", src))
check("text domain is only pastel-magazine", doms <= {"pastel-magazine"}, str(doms))
# Korean / personal strings must not remain in code
bad = [f.name for f in list(T.glob("*.php")) + [T / "style.css"] if re.search(r"[\uAC00-\uD7A3]|(?i:cray5tp\.com|adsense|gtag\()|UA-\d|\bG-[A-Z0-9]{6,}", f.read_text(encoding="utf8"))]
check("no Korean text, domains or tracking ids in code", not bad, str(bad))
# echo of unescaped variables (heuristic)
unesc = []
for f in php_files:
    for i, l in enumerate(f.read_text(encoding="utf8").splitlines(), 1):
        if re.search(r"\becho\s+\$", l) and not re.search(r"esc_|wp_kses|absint|phpcs:ignore", l) and "args[" not in l:
            unesc.append(f"{f.name}:{i}")
check("no unescaped `echo $var` (heuristic)", not unesc, str(unesc))
check("no inline <script> tags in templates", "<script" not in src.replace("wp_print_inline_script_tag", ""))
print(f"{n_checks - len(fails)} passed, {len(fails)} failed")
sys.exit(1 if fails else 0)
