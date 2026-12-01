# Design prototypes (Phase 1)

Three static directions for the Sedmoy Potok site. Open `index.html` in a browser to compare them, or open a direction directly:

| Direction | Homepage | Article |
|---|---|---|
| 1. «Полоса», broadsheet | `polosa/index.html` | `polosa/article.html` |
| 2. «Стенгазета», zine | `stengazeta/index.html` | `stengazeta/article.html` |
| 3. «Эфир», broadcast grid | `efir/index.html` | `efir/article.html` |

Each folder is self-contained: `index.html`, `article.html`, `style.css`, `script.js`. Fonts load from Google Fonts and photos from the image URLs in the export, so the pages need a network connection.

## What is real and what is not

Real, from `data/sedmoy_potok_posts.json`: headlines, body copy, dates (shown in Rubtsovsk time, UTC+7), view and like counts, hashtags, photos, the rubric counts in the filter bar, the "most read" order, and the three figures in the second-birthday block (quoted from the post itself).

Placeholder, because the export has none: the author byline, the three comments under the article, and the two photo captions.

Edited: headlines are set in sentence case with emoji removed (the source is mostly upper case). Rubrics are assigned by keyword rules in `_build/content.py` and are a proposal to confirm in Phase 2.

## Rebuilding

The HTML is generated so that copy and image URLs are never retyped by hand:

    python3 prototypes/_build/build.py

`_build/content.py` cleans the export, `_build/kit.py` holds the shared page sets and icons, and `_build/theme_*.py` hold the markup of each direction. The `style.css` files are written by hand. The generator is for these prototypes only and is not part of the PHP application.
