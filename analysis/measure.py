"""Runs Lighthouse (headless Chrome) on the demo home and a single post, N times each, mobile + desktop presets.
Needs: node + `npm i lighthouse` in LH_DIR, the demo site at BASE (see README), CHROME_PATH env var.
Usage: python analysis/measure.py  -> writes analysis/results.json"""
import gzip, json, os, pathlib, re, statistics, subprocess, sys, urllib.request, datetime, platform

ROOT = pathlib.Path(__file__).resolve().parent.parent
BASE = os.environ.get("BASE", "http://127.0.0.1:9410")
LH = os.environ["LH_DIR"]            # folder with node_modules/lighthouse
RUNS = int(os.environ.get("RUNS", "3"))
home_html = urllib.request.urlopen(BASE + "/").read().decode()
post_url = re.search(r'href="(' + re.escape(BASE) + r'/[^"]+/a-pastel-guide[^"]*)"', home_html).group(1)
PAGES = {"home": BASE + "/", "post": post_url}

def lighthouse(url, preset):
    cmd = ["node", str(pathlib.Path(LH) / "node_modules/lighthouse/cli/index.js"), url, "--output=json", "--quiet",
           "--chrome-flags=--headless=new --no-sandbox", "--only-categories=performance,accessibility,best-practices,seo"]
    if preset == "desktop":
        cmd.append("--preset=desktop")
    j = json.loads(subprocess.run(cmd, capture_output=True, text=True, check=True).stdout)
    a = j["audits"]
    reqs = a["network-requests"]["details"]["items"]
    return {
        "performance": round(j["categories"]["performance"]["score"] * 100),
        "accessibility": round(j["categories"]["accessibility"]["score"] * 100),
        "best_practices": round(j["categories"]["best-practices"]["score"] * 100),
        "seo": round(j["categories"]["seo"]["score"] * 100),
        "page_weight_kb": round(a["total-byte-weight"]["numericValue"] / 1024, 1),
        "requests": len(reqs),
        "requests_external": sum(1 for r in reqs if not r["url"].startswith(BASE) and r["url"].startswith("http")),
        "lcp_ms": round(a["largest-contentful-paint"]["numericValue"]),
        "tbt_ms": round(a["total-blocking-time"]["numericValue"]),
        "cls": round(a["cumulative-layout-shift"]["numericValue"], 3),
        "fcp_ms": round(a["first-contentful-paint"]["numericValue"]),
    }

res = {"date": datetime.date.today().isoformat(), "runs_per_cell": RUNS, "machine": platform.platform(), "base": "WordPress Playground (local, PHP 8.3)", "pages": {}}
for name, url in PAGES.items():
    for preset in ("mobile", "desktop"):
        runs = [lighthouse(url, preset) for _ in range(RUNS)]
        med = {k: statistics.median(r[k] for r in runs) for k in runs[0]}
        res["pages"][f"{name}-{preset}"] = {"median": med, "runs": runs}
        print(name, preset, med, flush=True)
css = (ROOT / "theme/pastel-magazine/style.css").read_bytes()
res["css"] = {"style_css_bytes": len(css), "style_css_gzip_bytes": len(gzip.compress(css, 9))}
th = ROOT / "theme/pastel-magazine"
res["theme_files"] = {f.name: f.stat().st_size for f in sorted(th.glob("*.*"))}
(ROOT / "analysis/results.json").write_text(json.dumps(res, indent=2), encoding="utf8")
