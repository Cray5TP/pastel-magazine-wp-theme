# Third-party notices

Pastel Magazine is licensed GPL-2.0-or-later (see `LICENSE`). It bundles no third-party code, fonts or images.
Everything below is loaded at runtime from the visitor's browser and is **not** distributed in this repository or the theme zip.

| Item | Used for | Licence | Loaded from |
|---|---|---|---|
| [Pretendard](https://github.com/orioncactus/pretendard) v1.3.9 | Site font (front end and block editor) | SIL Open Font License 1.1 | `cdn.jsdelivr.net` |
| YouTube IFrame API / `youtube-nocookie.com` player | Optional BGM widget only (not loaded unless the widget is used) | [YouTube Terms of Service](https://www.youtube.com/t/terms) | `www.youtube.com` |

Site owners who need to avoid third-party requests (for example for privacy rules) can self-host Pretendard and dequeue the `pretendard` style handle, and simply not use the BGM widget.

Demo images in `demo/images/` are drawn by `demo/make_images.py` (Pillow gradients and stars) and released under CC0 / the same GPL licence as the repo. The profile placeholder `theme/pastel-magazine/assets/profile.svg` is hand-written SVG.

Tools used only for development and measurement (not shipped): WordPress Playground CLI, Lighthouse (Apache-2.0), Playwright (Apache-2.0), Pillow (HPND).
