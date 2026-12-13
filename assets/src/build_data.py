"""Turns analysis/results.json into assets/src/data.js for the figure HTML files."""
import json, pathlib
ROOT = pathlib.Path(__file__).resolve().parent.parent.parent
r = json.loads((ROOT / "analysis/results.json").read_text(encoding="utf8"))
d = {"runs": r["runs_per_cell"], "pages": {k: {"median": v["median"]} for k, v in r["pages"].items()},
     "css": {"kb": round(r["css"]["style_css_bytes"] / 1024, 1), "gzip_kb": round(r["css"]["style_css_gzip_bytes"] / 1024, 1)}}
(pathlib.Path(__file__).parent / "data.js").write_text("const D=" + json.dumps(d) + ";", encoding="utf8")
print("data.js written")
