"""Shared pieces for the prototypes: page sets, icons, and markup every direction reuses."""
import collections
import re
from pathlib import Path

from content import CATEGORIES, esc, load_posts

POSTS = load_posts()

LEAD = 970
BRIEFS = [1254, 993, 987, 848, 773]
AFISHA = [1047, 1250]
BIRTHDAY = 1016
FEED = [657, 729, 761, 894, 768, 681, 1081, 819, 656, 413, 647, 151]
PODCASTS = [394, 776, 668, 356]
EPISODES = [665, 328, 286, 282, 277, 273, 269]
ARTICLE = 657
RELATED = [656, 647, 761]
PER_PAGE = 12

TOTAL = len(POSTS)
PAGES = -(-TOTAL // PER_PAGE)
POPULAR = [p["id"] for p in sorted(POSTS.values(), key=lambda p: -p["views"])[:5]]
CAT_COUNT = collections.Counter(p["cat"] for p in POSTS.values())
FOUNDED = POSTS[4]["date"]  # "Наступил долгожданный день открытия нашего сообщества"
LAST_POST = max(POSTS.values(), key=lambda p: p["when"])

# Figures the outlet published about itself on its second birthday (post 1016).
STATS = [("284,6 тыс.", "просмотров публикаций"), ("13,7 тыс.", "посетителей сообщества"),
         ("909", "подписчиков")]
STATS_DATE = POSTS[BIRTHDAY]["date"]

_tag_count = collections.Counter(t.lower() for p in POSTS.values() for t in p["tags"])
TAGS = [(t, _tag_count[t.lower()]) for t in
        ["Подкасты", "Спорт", "Творчество", "СоветСтаршеклассников", "Футбол", "Память",
         "ДвижениеПервых", "НовыйУчебныйГод"]]

# The dataset has no authors or comments, so these are placeholders for layout.
AUTHOR = "Редакция «Седьмого потока»"
COVER_CAPTION = "Избирательный участок в актовом зале лицея"
COMMENTS = [
    ("Полина, 10 «А»", "16.09.2026, 22:10", "Поздравляем Дарью. Голосовали всем классом на второй перемене."),
    ("Тимур, 9 «В»", "16.09.2026, 22:41", "Разрыв между первым и вторым местом всего два процента."),
    ("Ольга Викторовна", "17.09.2026, 08:05", "Спасибо всем кандидатам, дебаты получились по-настоящему взрослыми."),
]

RUBRIC_ICON = {"news": "newspaper", "episodes": "clapperboard", "podcasts": "microphone",
               "afisha": "calendar-day", "sport": "futbol", "art": "palette",
               "memory": "monument", "team": "people-group"}

# Font Awesome Free 7 (CC BY 4.0). Only the icons used are copied to _build/icons.
ICON_DIR = Path(__file__).parent / "icons"
_icons = {}


def icon(name, size=16, style="solid", cls="icon"):
    if (style, name) not in _icons:
        svg = (ICON_DIR / style / f"{name}.svg").read_text(encoding="utf-8")
        box = re.search(r'viewBox="([^"]+)"', svg).group(1)
        paths = "".join(f'<path d="{d}"/>' for d in re.findall(r'<path[^>]*\sd="([^"]+)"', svg))
        _icons[style, name] = box, paths
    box, paths = _icons[style, name]
    return (f'<svg class="{cls}" width="{size}" height="{size}" viewBox="{box}" '
            f'fill="currentColor" aria-hidden="true">{paths}</svg>')


def mark(size=24):
    """The outlet's own mark: a seven whose bar is a wave («Седьмой поток»)."""
    return (f'<svg class="mark" width="{size}" height="{size}" viewBox="0 0 24 24" fill="none" '
            f'stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" '
            f'aria-hidden="true"><path d="M3 8q4.5-5.5 9 0t9 0L11.5 21"/></svg>')


def img(photo, width, sizes, alt, cls="", lazy=True):
    """<img> on the real CDN URL, sized via the `cs` parameter the URL already lists."""
    attrs = f' class="{cls}"' if cls else ""
    load = ' loading="lazy"' if lazy else ' fetchpriority="high"'
    return (f'<img{attrs} src="{esc(photo["at"](width))}" srcset="{esc(photo["srcset"])}" '
            f'sizes="{sizes}" width="{photo["w"]}" height="{photo["h"]}" alt="{esc(alt)}"'
            f'{load} decoding="async">')


def head(title, description, font_query):
    return f"""<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{esc(title)}</title>
<meta name="description" content="{esc(description)}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?{font_query}&display=swap">
<link rel="stylesheet" href="style.css">
<!-- Icons: Font Awesome Free 7.3.1, fontawesome.com, CC BY 4.0 -->
</head>"""


def label(p):
    return (f'<p class="label"><a href="index.html">{p["cat_name"]}</a>'
            f'<time datetime="{p["iso"]}">{p["dmy"]}</time></p>')


def meta(p):
    return (f'<p class="meta"><span>{icon("eye", 14)}<span class="sr">Просмотров: </span>{p["views_fmt"]}</span>'
            f'<span>{icon("heart", 14)}<span class="sr">Нравится: </span>{p["likes_fmt"]}</span></p>')


def media(p, width, sizes):
    """Cover box; posters keep their lettering, portraits are cropped from the top."""
    if not p["photos"]:
        return ""
    ph = p["photos"][0]
    kind = "poster" if p["poster"] else "portrait" if ph["portrait"] else "photo"
    return f'<div class="media media--{kind}">{img(ph, width, sizes, p["title"])}</div>'


def chips(tag="a"):
    out = f'<a href="index.html" data-filter="all" aria-current="true">Все<span>{TOTAL}</span></a>'
    return out + "".join(
        f'<a href="?category={slug}" data-filter="{slug}">{name}<span>{CAT_COUNT[slug]}</span></a>'
        for slug, name in CATEGORIES)


def tags_html(tags=None):
    items = tags if tags is not None else [t for t, _ in TAGS]
    return '<ul class="tags">' + "".join(
        f'<li><a href="index.html?tag={esc(t)}">#{esc(t)}</a></li>' for t in items) + "</ul>"


def pager():
    return f"""<nav class="pager" aria-label="Страницы">
  <span class="pager__step" aria-disabled="true">{icon("arrow-left", 14)}Новее</span>
  <ol>
    <li><a href="#" aria-current="page">1</a></li>
    <li><a href="#">2</a></li>
    <li><a href="#">3</a></li>
    <li aria-hidden="true">…</li>
    <li><a href="#">{PAGES}</a></li>
  </ol>
  <a class="pager__step" href="#">Раньше{icon("arrow-right", 14)}</a>
</nav>"""


def results(rows):
    top = max(v for _, v in rows)
    lines = "".join(
        f'<tr{" class=\"is-first\"" if v == top else ""}><th scope="row">{esc(name)}</th>'
        f'<td class="results__bar"><span style="width:{v / top * 100:.0f}%"></span></td>'
        f'<td class="results__num">{v}%</td></tr>' for name, v in rows)
    return f'<table class="results"><caption>Итоги голосования</caption><tbody>{lines}</tbody></table>'


def body_html(post):
    out = []
    for kind, value in post["blocks"]:
        if kind == "p":
            out.append(f"<p>{esc(value)}</p>")
        elif kind == "h2":
            out.append(f"<h2>{esc(value)}</h2>")
        elif kind in ("ul", "ol"):
            out.append(f"<{kind}>" + "".join(f"<li>{esc(x)}</li>" for x in value) + f"</{kind}>")
        elif kind == "results":
            out.append(results(value))
    return "\n".join(out)


def actions(p):
    return f"""<div class="actions">
  <button type="button" class="btn" data-like aria-pressed="false">{icon("heart", 16, "regular", "icon icon--off")}{icon("heart", 16, cls="icon icon--on")}Нравится <span data-like-count>{p["likes"]}</span></button>
  <button type="button" class="btn">{icon("share-nodes", 16)}Поделиться</button>
</div>"""


def comments_html(submit_cls="btn btn--primary"):
    items = "".join(
        f'<li><p class="comment__who"><b>{esc(who)}</b><time>{when}</time></p><p>{esc(text)}</p></li>'
        for who, when, text in COMMENTS)
    return f"""<section class="comments" aria-labelledby="comments">
  <h2 id="comments" class="comments__title">Комментарии <span>{len(COMMENTS)}</span></h2>
  <ol class="comments__list">{items}</ol>
  <form class="comments__form" action="#">
    <label for="comment">Ваш комментарий</label>
    <textarea id="comment" name="comment" rows="4" required></textarea>
    <div class="comments__send">
      <p class="hint">Комментировать могут зарегистрированные читатели</p>
      <button type="submit" class="{submit_cls}">{icon("paper-plane", 14)}Отправить</button>
    </div>
  </form>
</section>"""


def footer_cols():
    cats = "".join(f'<li><a href="index.html">{name}</a></li>' for _, name in CATEGORIES)
    return f"""<nav aria-label="Все рубрики"><h2>Рубрики</h2><ul class="cols-2">{cats}</ul></nav>
    <div><h2>Мы в сети</h2><ul>
      <li><a href="https://vk.com/sedmoy_potok">{icon("vk", 16, "brands")}ВКонтакте</a></li>
    </ul></div>
    <div><h2>Аккаунт</h2><ul>
      <li><a href="#">Войти</a></li>
      <li><a href="#">Регистрация</a></li>
    </ul></div>"""


ABOUT = (f"Школьный медиацентр Лицея №7 в Рубцовске. Новостные выпуски, подкасты и репортажи "
         f"о жизни лицея с {FOUNDED} года")
LEGAL = "МБОУ «Лицей №7», Рубцовск, Алтайский край"

# Prototype-only behaviour: mobile menu, category filter, like toggle, and one
# retry for covers, because they are hotlinked from the VK CDN, which rate-limits.
SCRIPT = """(function () {
  var toggle = document.querySelector('[data-menu-toggle]');
  var menu = document.querySelector('[data-menu]');
  if (toggle && menu) {
    toggle.addEventListener('click', function () {
      var open = menu.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open);
    });
  }

  var chips = document.querySelectorAll('[data-filter]');
  var items = document.querySelectorAll('[data-cat]');
  var empty = document.querySelector('[data-empty]');
  chips.forEach(function (chip) {
    chip.addEventListener('click', function (event) {
      event.preventDefault();
      var cat = chip.getAttribute('data-filter');
      var shown = 0;
      chips.forEach(function (c) { c.setAttribute('aria-current', c === chip ? 'true' : 'false'); });
      items.forEach(function (item) {
        var match = cat === 'all' || item.getAttribute('data-cat') === cat;
        item.hidden = !match;
        if (match) shown += 1;
      });
      if (empty) empty.hidden = shown > 0;
    });
  });

  document.querySelectorAll('img').forEach(function (image) {
    function retry() {
      image.removeEventListener('error', retry);
      setTimeout(function () { image.srcset = image.srcset; image.src = image.src; }, 1500);
    }
    if (image.complete && image.naturalWidth === 0) retry();
    else image.addEventListener('error', retry);
  });

  document.querySelectorAll('[data-like]').forEach(function (button) {
    button.addEventListener('click', function () {
      var count = button.querySelector('[data-like-count]');
      var on = button.getAttribute('aria-pressed') !== 'true';
      button.setAttribute('aria-pressed', on);
      count.textContent = Number(count.textContent.replace(/\\D/g, '')) + (on ? 1 : -1);
    });
  });
})();
"""
