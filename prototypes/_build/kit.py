"""Shared pieces for the three prototypes: page sets, icons, image and script helpers."""
import collections

from content import CATEGORIES, esc, load_posts, num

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

_tag_count = collections.Counter(t.lower() for p in POSTS.values() for t in p["tags"])
TAGS = [(t, _tag_count[t.lower()]) for t in
        ["Подкасты", "Спорт", "Творчество", "СоветСтаршеклассников", "Футбол", "Память",
         "ДвижениеПервых", "НовыйУчебныйГод", "ОбратныйОтсчёт"]]

# The dataset has no authors or comments, so these are placeholders for layout.
AUTHOR = "Редакция «Седьмого потока»"
COMMENTS = [
    ("Полина, 10 «А»", "16 сентября, 22:10", "Поздравляем Дарью. Голосовали всем классом на второй перемене."),
    ("Тимур, 9 «В»", "16 сентября, 22:41", "Разрыв между первым и вторым местом всего два процента — вот это интрига."),
    ("Ольга Викторовна", "17 сентября, 08:05", "Спасибо всем кандидатам, дебаты получились по-настоящему взрослыми."),
]

# Lucide icons (lucide.dev, ISC licence), inlined so pages stay dependency-free.
ICONS = {
    "search": '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
    "menu": '<path d="M4 12h16"/><path d="M4 6h16"/><path d="M4 18h16"/>',
    "x": '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
    "eye": '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
    "heart": '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>',
    "message": '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
    "arrow-right": '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
    "arrow-left": '<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>',
    "arrow-up-right": '<path d="M7 7h10v10"/><path d="M7 17 17 7"/>',
    "clock": '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
    "calendar": '<path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/>',
    "user": '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
    "mic": '<path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><path d="M12 19v3"/>',
    "play": '<path d="m6 3 14 9-14 9V3z"/>',
    "share": '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.59 13.51 6.83 3.98"/><path d="m15.41 6.51-6.82 3.98"/>',
    "log-in": '<path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><path d="m10 17 5-5-5-5"/><path d="M15 12H3"/>',
    "send": '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
}


def icon(name, size=18, stroke=1.75):
    return (f'<svg class="icon" width="{size}" height="{size}" viewBox="0 0 24 24" fill="none" '
            f'stroke="currentColor" stroke-width="{stroke}" stroke-linecap="round" '
            f'stroke-linejoin="round" aria-hidden="true">{ICONS[name]}</svg>')


def img(photo, width, sizes, alt, cls="", lazy=True):
    """<img> on the real CDN URL, sized via the `cs` parameter the URL already lists."""
    attrs = f' class="{cls}"' if cls else ""
    load = ' loading="lazy"' if lazy else ' fetchpriority="high"'
    return (f'<img{attrs} src="{esc(photo["at"](width))}" srcset="{esc(photo["srcset"])}" '
            f'sizes="{sizes}" width="{photo["w"]}" height="{photo["h"]}" alt="{esc(alt)}"'
            f'{load} decoding="async">')


def fonts(query):
    return ('<link rel="preconnect" href="https://fonts.googleapis.com">'
            '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'
            f'<link rel="stylesheet" href="https://fonts.googleapis.com/css2?{query}&display=swap">')


def head(title, description, font_query):
    return f"""<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{esc(title)}</title>
<meta name="description" content="{esc(description)}">
{fonts(font_query)}
<link rel="stylesheet" href="style.css">
</head>"""


def body_html(post, results):
    """Article body. `results` renders a list of (label, percent) rows per theme."""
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
      var feed = document.querySelector('[data-feed]');
      if (feed) feed.toggleAttribute('data-filtered', cat !== 'all');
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
