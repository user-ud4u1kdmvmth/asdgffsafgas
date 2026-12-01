# Design prototypes (Phase 1)

Three static directions for the Sedmoy Potok site. Open `index.html` in a browser to compare them, or open a direction directly:

| Direction | Reference | Homepage | Article |
|---|---|---|---|
| A. «Студия», dark with nested panels | Unified Architecture | `studio/index.html` | `studio/article.html` |
| B. «Лицей», light with photo cards | Google | `licey/index.html` | `licey/article.html` |
| C. «Лента», reader with a sidebar | both | `lenta/index.html` | `lenta/article.html` |

Each folder is self-contained: `index.html`, `article.html`, `style.css`, `script.js`. Fonts load from Google Fonts and photos from the image URLs in the export, so the pages need a network connection.

## Direction

Written once and shared by all three, following the unslop process:

- **Product.** The media centre of Lyceum No. 7 in Rubtsovsk publishes video episodes, podcasts and news for students, parents and teachers.
- **Character.** Direct, warm, a little proud.
- **World.** A school studio: a camera, a microphone, an assembly hall. «Поток» is a stream, and the outlet signs its posts with a wave and a blue heart, so the accent is blue.
- **Moments.** The photographs from the shoots, and the podcast quotes set large. Everything around them stays neutral.
- **Signature.** The mark, a seven whose bar is a wave. It is the logo and the end mark under every article.

Shared rules: weights 400 to 500, sentence case, one accent per direction, spacing on a 4px grid, no gradients, shadows, emoji or looping motion, tabular figures in one format.

## Tokens

| | A. «Студия» | B. «Лицей» | C. «Лента» |
|---|---|---|---|
| Background | `#0C0C0E` | `#FFFFFF`, lead `#000000` | `#F5F7FA` |
| Surface | `#18181B` | `#F8F9FA` | `#FFFFFF` |
| Hairline | `#27272A` | `#DADCE0` | `rgba(17,24,39,.1)` |
| Text | `#FAFAFA` | `#202124` | `#111827` |
| Secondary text | `#A1A1AA` | `#5F6368` | `#4B5565` |
| Muted text | `#85858B` | `#5F6368` | `#626C7F` |
| Accent | `#7CB0FF` (primary action is `#FAFAFA`) | `#1A73E8` | `#1D4ED8` |
| Fonts | Inter, JetBrains Mono | Google Sans | Geist, Geist Mono |
| Radius | 11px, panels 16 to 20px | cards 4px, bands 8px, pill actions | controls 8px, cards 12px |

All fonts have Cyrillic. Every text and background pair above measures at least 4.5:1.

## Icons

Font Awesome Free 7.3.1 solid icons, inlined as SVG (no icon font, no script). Only the icons in use are copied to `_build/icons`, with the licence next to them. The icons are CC BY 4.0, which asks for attribution: each page carries it in an HTML comment. The mark is drawn for this project.

## What is real and what is not

Real, from `data/sedmoy_potok_posts.json`: headlines, body copy, dates (Rubtsovsk time, UTC+7), view and like counts, hashtags, photos, the counts next to each rubric, the "most read" order, and the three figures in the second-birthday block (quoted from the post itself).

Placeholder, because the export has none: the author line, the three comments under the article and the caption of the article cover.

Edited: headlines are set in sentence case with emoji removed (the source is mostly upper case), and a summary that ends in an exclamation mark ends in a full stop instead. Article bodies are untouched. Rubrics are assigned by keyword rules in `_build/content.py` and are a proposal to confirm in Phase 2.

## Rebuilding

The HTML is generated so that copy and image URLs are never retyped by hand:

    python3 prototypes/_build/build.py

`_build/content.py` cleans the export, `_build/kit.py` holds the shared page sets, icons and markup, and `_build/theme_*.py` hold the layout of each direction. The `style.css` files are written by hand. The generator is for these prototypes only and is not part of the PHP application.

Design process: unslop by Damir Sokolovsky (CC BY 4.0).
