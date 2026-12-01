#!/usr/bin/env python3
"""Rebuilds the static design prototypes from data/sedmoy_potok_posts.json.

    python3 prototypes/_build/build.py

Each direction folder (polosa, stengazeta, efir) gets index.html, article.html
and script.js next to its hand-written style.css.
"""
import importlib
import sys
from pathlib import Path

sys.path.insert(0, str(Path(__file__).parent))

import kit  # noqa: E402

OUT = Path(__file__).resolve().parents[1]
THEMES = ["polosa", "stengazeta", "efir"]


def main():
    for name in sys.argv[1:] or THEMES:
        theme = importlib.import_module(f"theme_{name}")
        folder = OUT / name
        folder.mkdir(exist_ok=True)
        (folder / "index.html").write_text(theme.home(), encoding="utf-8")
        (folder / "article.html").write_text(theme.article(), encoding="utf-8")
        (folder / "script.js").write_text(kit.SCRIPT, encoding="utf-8")
        print(f"built {name}")


if __name__ == "__main__":
    main()
