<p align="center"><img src="assets/hero.png" alt="Pastel Magazine: real screenshots of the demo site on desktop and mobile" width="100%"></p>

<p align="center">
<img alt="License GPL-2.0-or-later" src="https://img.shields.io/badge/license-GPL--2.0--or--later-blue">
<img alt="WordPress 6.0+" src="https://img.shields.io/badge/WordPress-6.0%2B-21759b">
<img alt="PHP 7.4+" src="https://img.shields.io/badge/PHP-7.4%2B-777bb4">
<img alt="theme check script 32 of 32" src="https://img.shields.io/badge/theme%20check%20(own%20script)-32%2F32-brightgreen">
</p>

<h1 align="center">🎨 Pastel Magazine: a WordPress blog theme in 7.6 KB of gzipped CSS</h1>
<h3 align="center">A standalone magazine-style theme with a card grid, automatic table of contents, updated dates, an author box and dark mode. Numbers below are Lighthouse runs on a local demo site, 3 runs each.</h3>

<table align="center"><tr>
<td align="center">🪶<br><b>7.6 KB</b><br><b>one stylesheet, gzipped</b><br><sub>33.3 KB raw, no jQuery, no page builder</sub></td>
<td align="center">♿<br><b>97 / 100</b><br><b>accessibility on a post</b><br><sub>Lighthouse, mobile preset, median of 3</sub></td>
<td align="center">🔎<br><b>100 / 100</b><br><b>best practices and SEO on a post</b><br><sub>13 requests, CLS 0</sub></td>
</tr></table>

<p align="center"><a href="#-install">🚀 Install</a> · <a href="#-results">📊 Results</a> · <a href="#%EF%B8%8F-how-it-works">⚙️ How it works</a> · <a href="README.ko.md">🇰🇷 한국어</a></p>

<p align="center"><img src="assets/lighthouse.png" alt="Lighthouse scores for the demo home page and a single post" width="100%"></p>

<p align="center"><img src="assets/demo.gif" alt="Scrolling the real demo site: home, a post with the table of contents, night mode" width="720"></p>
<p align="center"><sub>A recording of the real demo site (WordPress Playground, local). Nothing is mocked.</sub></p>

## 🙋 New here?

WordPress is the most common tool for running a blog, and a "theme" is the file set that decides how the blog looks. `Pastel Magazine` is a free theme with a soft magazine look: the newest post is shown big, the others as cards, a table of contents builds itself inside long posts, and a visible "Updated" date tells readers the post is current. There is also a dark mode. It is for bloggers who want a clean, fast, readable site without installing many plug-ins. The headline "7.6 KB of CSS" is the size of the one file that styles the whole site (about the size of a short email). Small means pages load quickly. The scores out of 100 come from Google's free Lighthouse test.

### 📖 Words used here

- **WordPress / theme**: blog software, and the add-on package that sets its looks and layout.
- **CSS / stylesheet / gzipped**: the file that holds colours, sizes and spacing; "gzipped" is its size after compression, which is what a visitor actually downloads.
- **KB (kilobyte)**: a unit of file size. 1 KB is about a thousand characters.
- **PHP / template (`index.php`)**: the programming language WordPress runs on, and the file that builds each page.
- **jQuery / page builder**: a common helper script, and a plug-in for drag-and-drop page design. This theme needs neither.
- **Plug-in / widget**: an add-on for WordPress, and a small box of content (such as a sidebar element).
- **Customizer**: WordPress's settings screen where you change the title, picture and texts of the theme.
- **Table of contents / H2 heading / anchor**: an automatic list of sections; H2 is the second-level heading; an anchor is a link that jumps to a section.
- **Sticky post**: a post you pinned so it always comes first.
- **Night mode / `localStorage`**: a dark colour scheme, and the place in your browser where the choice is remembered.
- **Lighthouse**: a free test from Google that scores a web page out of 100 for speed, accessibility, good practice and search-engine basics.
- **Performance / Accessibility / Best practices / SEO**: the four Lighthouse scores: speed, ease of use for people with disabilities, safe and modern coding, and friendliness to search engines.
- **LCP / CLS**: Largest Contentful Paint is how long the main content takes to appear; Cumulative Layout Shift is how much the page jumps around while loading (0 means it does not).
- **Requests / weight**: how many files the page asks for, and how many kilobytes it downloads in total.
- **Mobile / desktop preset**: Lighthouse pretending to be a phone with a slow connection, or a computer.
- **Median of 3**: the middle result of three runs.
- **Total blocking time / backdrop blur / WASM**: time the page is frozen while loading; a frosted-glass effect; a way to run programs like PHP inside the browser (used here to host the demo).
- **FSE / `theme.json`**: WordPress's newer block-based theme system, which this theme does not use.
- **`.pot` / `.po` / `.mo` / text domain**: files that hold translations of the theme's texts, and the name that ties them to this theme.
- **GPL**: the open-source licence that WordPress themes must use; you may use and change the theme freely.
- **CDN (jsDelivr)**: a public server that delivers shared files such as fonts.
- **Screen reader**: software that reads a page aloud for blind users.

## Before → After

<p align="center"><img src="assets/before-after.png" alt="Before and after" width="100%"></p>

The same 8 demo posts, first screen, under the stock Twenty Twenty-Five theme (left) and under Pastel Magazine (right), both served by WordPress Playground. Regenerate with `python analysis/before_after.py`.

## 🤔 Why

I wanted a blog theme that looks like a small magazine but stays out of the way: readable posts, a contents list that builds itself, and a visible "Updated" date so readers know a post is current. This is the theme I extracted from my own blog, cleaned of everything personal and given English defaults. It has one template file (`index.php`), one stylesheet and no required plugins.

| Feature | What it does |
|---|---|
| Feature post + card grid | First post is large (sticky posts come first), the rest are cards with category pills |
| Table of contents | Posts with 3 or more H2 headings get a collapsible list and anchor ids, no plugin |
| Updated date | Shown when a post was edited more than a day after publishing |
| Author box | Short text under each post plus an optional "Report a mistake" link (Customizer) |
| Night mode | Toggle in the top bar, remembered in `localStorage`, no flash on load |
| Sidebar + 3 footer columns + "below hero" area | Standard widget areas; the core blocks are styled |
| BGM widget (optional) | Plays a list of YouTube links in the sidebar and remembers track and position. Only loads YouTube when used |
| Customizer | Title, subtitle, hero image (empty = pastel gradient), profile card, author box text, footer text |
| Translations | English by default, Korean (`ko_KR`) included, `.pot` for others |

<p align="center"><img src="assets/features.png" alt="Crops of the demo site: card grid, table of contents, updated date, author box and sidebar" width="100%"></p>

## 🚀 Install

<p align="center"><img src="assets/terminal.gif" alt="Building the theme zip, running the checks and printing the measured table" width="720"></p>

```bash
git clone https://github.com/Cray5TP/pastel-magazine-wp-theme
cd pastel-magazine-wp-theme
python tools/build_zip.py          # -> dist/pastel-magazine-3.0.3.zip
```

Then in WordPress: **Appearance > Themes > Add New > Upload Theme**, choose the zip, activate. Or copy `theme/pastel-magazine/` into `wp-content/themes/`.

Try it without a WordPress install (needs Node, uses WordPress Playground; the first start downloads WordPress):

```bash
npx @wp-playground/cli server --blueprint demo/blueprint.json \
  --mount-dir theme/pastel-magazine /wordpress/wp-content/themes/pastel-magazine \
  --mount-dir demo /demo
```

This creates 8 demo posts with self-drawn images. Requirements: WordPress 6.0+, PHP 7.4+.

## 📊 Results

<table>
<tr>
<td align="center"><img src="assets/lighthouse.png" width="440"><br><sub><b>Fig. 1</b> Lighthouse, mobile preset: post 94 / 97 / 100 / 100, home 65 / 96 / 100 / 92 (performance / accessibility / best practices / SEO)</sub></td>
<td align="center"><img src="assets/features.png" width="440"><br><sub><b>Fig. 2</b> The five building blocks, cropped from the demo site</sub></td>
</tr>
<tr>
<td align="center"><img src="assets/shots/home-desktop.png" width="440"><br><sub><b>Fig. 3</b> Home page, 1440x900 (demo content)</sub></td>
<td align="center"><img src="assets/shots/home-desktop-dark.png" width="440"><br><sub><b>Fig. 4</b> The same page in night mode</sub></td>
</tr>
</table>

| Page (median of 3) | Performance | Accessibility | Best practices | SEO | Weight | Requests | LCP | CLS |
|---|--:|--:|--:|--:|--:|--:|--:|--:|
| Home, mobile | 65 | 96 | 100 | 92 | 229 KB | 17 | 2242 ms | 0 |
| Home, desktop | 80 | 96 | 100 | 100 | 237 KB | 17 | 598 ms | 0 |
| Post, mobile | 94 | 97 | 100 | 100 | 895 KB | 13 | 1692 ms | 0 |
| Post, desktop | 96 | 97 | 100 | 100 | 894 KB | 13 | 489 ms | 0 |

`style.css` is 33,328 bytes (7,808 gzipped). The post is heavier because the demo featured images are 1200 px wide.

**How to read the numbers.** Lighthouse scores run from 0 to 100, and higher is better: 90 and above is generally considered good, 50 to 89 needs work, and below 50 is poor. Here the post page scores 94 to 100, which is good, and the home page on a mobile preset scores 65 for performance, which is middling (see Limits for the caveat that it ran on a slow local test server). LCP: lower is better; about 2.5 s or less is a good value. CLS: 0 is perfect; above about 0.1 means the page visibly jumps. Weight and requests: fewer and smaller is faster. The stylesheet at 7.6 KB gzipped is very small.

**How measured:** 2026-12-14, Windows 11 PC, Lighthouse in headless Chrome, 3 runs per cell, medians. The site is the demo content served by WordPress Playground (PHP 8.3, WASM) on `127.0.0.1`. Reproduce: start the demo server, then `python analysis/measure.py` (see its docstring for the env vars). Raw runs are in [`analysis/results.json`](analysis/results.json), the approximate Theme Check output in [`analysis/theme_check.txt`](analysis/theme_check.txt).

## ⚙️ How it works

- `theme/pastel-magazine/index.php` renders every view (home, single, page, archive, search, 404). `functions.php` registers the Customizer settings, widget areas, the table of contents filter and the optional BGM widget.
- Colors and spacing are CSS variables at the top of `style.css`; night mode swaps the variables under `html[data-theme="dark"]`.
- The font is [Pretendard](https://github.com/orioncactus/pretendard) (SIL OFL 1.1), loaded from jsDelivr. It is not bundled. See [THIRD_PARTY.md](THIRD_PARTY.md).
- All visible strings use the `pastel-magazine` text domain. `python tools/make_i18n.py` rebuilds `languages/pastel-magazine.pot`, `ko_KR.po` and `ko_KR.mo` (no gettext needed).

## 🛠️ Customize

Appearance > Customize > **Pastel Magazine Theme**: title, subtitle, small text above the title, hero on/off and image, profile name/text/picture, author box on/off and text, contact page URL (empty hides the report link), footer text, and two optional side decoration images for wide screens. Add the BGM player under Appearance > Widgets. A meta description is added when no SEO plugin is active; filter it with `mt_meta_description`.

## ⚠️ Limits

- It is a **single-template theme** (no `header.php`, `footer.php`, `comments.php`), so it will not pass the WordPress.org theme review as is. I approximated Theme Check with my own script (`analysis/theme_check.py`); the real Theme Check plugin was not run.
- Classic theme only, no block (FSE) support, no `theme.json`.
- Lighthouse ran against a local WASM PHP server with software rendering. The home page shows 65 performance on mobile with about 1.9 s total blocking time that I could not explain: removing backdrop blur, the fixed background, the hero image and the card images each changed it by 0.2 s or less (single runs). Treat performance as relative, not as a production number.
- Only Chrome (Playwright/Lighthouse) was tested. No Firefox or Safari, no real phone.
- Accessibility is the automated Lighthouse score only; no manual screen-reader test.
- The Customizer screens, the BGM widget and the Korean translation were not clicked through inside WordPress. The `.mo` file was checked with Python's `gettext` only.
- Pretendard and the YouTube player are loaded from third-party servers.

## ⭐ If this helped

A star helps others find it. Issues and screenshots of odd layouts are welcome.

## 📄 License

GPL-2.0-or-later, see [LICENSE](LICENSE) (WordPress themes must be GPL). Third-party notices: [THIRD_PARTY.md](THIRD_PARTY.md).
