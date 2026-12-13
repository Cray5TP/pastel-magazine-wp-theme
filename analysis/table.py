"""Prints analysis/results.json as a table."""
import json, pathlib
r = json.loads((pathlib.Path(__file__).parent / "results.json").read_text(encoding="utf8"))
print(f"{'page':14}{'perf':>5}{'a11y':>6}{'bp':>5}{'seo':>5}{'KB':>8}{'req':>5}")
for k, v in r["pages"].items():
    m = v["median"]; print(f"{k:14}{m['performance']:>5.0f}{m['accessibility']:>6.0f}{m['best_practices']:>5.0f}{m['seo']:>5.0f}{m['page_weight_kb']:>8.1f}{m['requests']:>5.0f}")
print(f"style.css {r['css']['style_css_bytes']} B, gzip {r['css']['style_css_gzip_bytes']} B")
