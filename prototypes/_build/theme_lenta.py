"""Direction C, «Лента»: a reader with a rubric sidebar, a text-first river and a side rail.
Both references at once: the light, hairline, one-blue surface of the Google file and the
dense operational hierarchy and mono labels of Unified Architecture."""
from kit import (AFISHA, ARTICLE, AUTHOR, BIRTHDAY, CAT_COUNT, CATEGORIES, COVER_CAPTION, FEED,
                 LAST_POST, LEAD, LEGAL, PODCASTS, POPULAR, POSTS, RELATED, RUBRIC_ICON, STATS,
                 STATS_DATE, TAGS, TOTAL, actions, body_html, comments_html, esc, head, icon,
                 img, mark, meta, pager, tags_html)

FONTS = "family=Geist:wght@400;500;600&family=Geist+Mono:wght@400;500"
HOME_TITLE = "Седьмой поток — школьный медиацентр Лицея №7"
HOME_DESC = "Новости, выпуски и подкасты школьного медиацентра Лицея №7 в Рубцовске"


def sidebar(home=True):
    current = ' aria-current="true"' if home else ""
    rubrics = "".join(
        f'<a href="index.html?category={slug}" data-filter="{slug}">{icon(RUBRIC_ICON[slug])}'
        f'<span>{name}</span><i>{CAT_COUNT[slug]}</i></a>' for slug, name in CATEGORIES)
    tags = "".join(
        f'<a href="index.html?tag={esc(t)}">{icon("hashtag", 14)}<span>{esc(t)}</span><i>{n}</i></a>'
        for t, n in TAGS[:6])
    return f"""<body>
<a class="skip" href="#main">К содержанию</a>
<div class="shell">
<aside class="side">
  <div class="side__top">
    <a class="logo" href="index.html">{mark(22)}Седьмой поток</a>
    <button class="menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="side-menu">{icon("bars")}<span class="sr">Меню</span></button>
  </div>
  <nav class="side__nav side__nav--rubrics" aria-label="Рубрики">
    <h2 class="side__label">Рубрики</h2>
    <a href="index.html" data-filter="all"{current}>{icon("table-cells-large")}<span>Все материалы</span><i>{TOTAL}</i></a>
    {rubrics}
  </nav>
  <div id="side-menu" class="side__menu" data-menu>
    <nav class="side__nav" aria-label="Темы">
      <h2 class="side__label">Темы</h2>
      {tags}
    </nav>
    <div class="side__account">
      <a class="btn btn--primary" href="#">Регистрация</a>
      <a class="btn" href="#">{icon("right-to-bracket", 14)}Войти</a>
    </div>
    <p class="side__legal">{LEGAL}<a href="https://vk.com/sedmoy_potok">{icon("vk", 14, "brands")}ВКонтакте</a></p>
  </div>
</aside>"""


def close():
    return """</div>
<script src="script.js"></script>
</body>
</html>"""


def row(p):
    rubric = f'<p class="row__rubric"><a href="index.html">{p["cat_name"]}</a></p>'
    if p["quote"]:
        text = f'<p class="row__guest">{icon("microphone", 14)}{esc(p["guest"])}, {esc(p["role"])}</p>'
    else:
        text = f'<p class="row__excerpt">{esc(p["excerpt"])}</p>'
    thumb = ""
    if p["photos"]:
        kind = "poster" if p["poster"] else "photo"
        thumb = (f'<div class="row__thumb row__thumb--{kind}">'
                 f'{img(p["photos"][0], 360, "168px", p["title"])}</div>')
    return f"""<article class="row" data-cat="{p["cat"]}">
  <time class="row__date" datetime="{p["iso"]}">{p["dmy"]}</time>
  <div class="row__body">
    {rubric}
    <h2 class="row__title"><a href="article.html">{esc(p["title"])}</a></h2>
    {text}
    {meta(p)}
  </div>
  {thumb}
</article>"""


def home():
    lead, bday, pod = POSTS[LEAD], POSTS[BIRTHDAY], POSTS[PODCASTS[0]]
    river = "\n".join(row(POSTS[i]) for i in FEED)
    stats = "".join(f"<div><dt>{name}</dt><dd>{value}</dd></div>" for value, name in STATS)
    top = POSTS[POPULAR[0]]["views"]
    popular = "".join(
        f'<li><a href="article.html">{esc(POSTS[i]["title"])}</a>'
        f'<span class="rank__num">{POSTS[i]["views_fmt"]}</span>'
        f'<span class="rank__bar"><span style="width:{POSTS[i]["views"] / top * 100:.0f}%"></span></span></li>'
        for i in POPULAR)
    afisha = "".join(
        f'<li><a href="article.html">{img(POSTS[i]["photos"][0], 240, "56px", POSTS[i]["title"])}'
        f'<span><b>{esc(POSTS[i]["title"])}</b><time datetime="{POSTS[i]["iso"]}">{POSTS[i]["dmy"]}</time></span></a></li>'
        for i in AFISHA)

    return head(HOME_TITLE, HOME_DESC, FONTS) + sidebar() + f"""
<main id="main" class="main">
  <header class="main__head">
    <div>
      <h1 class="title">Все материалы <span>{TOTAL}</span></h1>
      <p class="sub">Обновлено {LAST_POST["date"]}</p>
    </div>
    <form class="search" id="search" role="search" action="index.html">
      <label class="sr" for="q">Поиск по материалам</label>
      {icon("magnifying-glass", 14)}
      <input id="q" name="q" type="search" placeholder="Поиск" autocomplete="off">
    </form>
  </header>

  <article class="lead" data-cat="{lead["cat"]}">
    <div class="lead__media">{img(lead["photos"][0], 720, "(min-width: 1000px) 36vw, 100vw", lead["title"], lazy=False)}</div>
    <div class="lead__body">
      <p class="row__rubric"><a href="index.html">{lead["cat_name"]}</a><time datetime="{lead["iso"]}">{lead["dmy"]}</time></p>
      <h2 class="lead__title"><a href="article.html">{esc(lead["title"])}</a></h2>
      <p class="lead__excerpt">{esc(lead["excerpt"])}</p>
      {meta(lead)}
    </div>
  </article>

  <div class="river">
{river}
  </div>
  <p class="empty" data-empty hidden>На первой странице нет материалов этой рубрики</p>
  {pager()}
</main>

<aside class="rail" aria-label="Дополнительно">
  <article class="panel panel--quote">
    <p class="panel__label">{icon("microphone", 14)}Подкаст<time datetime="{pod["iso"]}">{pod["dmy"]}</time></p>
    <h2 class="panel__quote"><a href="article.html">{esc(pod["title"])}</a></h2>
    <p class="panel__text">{esc(pod["guest"])}, {esc(pod["role"])}</p>
    <a class="more" href="article.html">Смотреть выпуск{icon("arrow-right", 14)}</a>
  </article>
  <section class="panel" aria-labelledby="stats">
    <h2 id="stats" class="panel__title"><a href="article.html">{esc(bday["title"])}</a></h2>
    <dl class="stats">{stats}</dl>
    <p class="panel__note">По данным на {STATS_DATE}</p>
  </section>
  <section class="panel" aria-labelledby="popular">
    <h2 id="popular" class="panel__title">Читают чаще всего</h2>
    <ol class="rank">{popular}</ol>
  </section>
  <section class="panel" aria-labelledby="afisha">
    <h2 id="afisha" class="panel__title">Афиша</h2>
    <ul class="afisha">{afisha}</ul>
  </section>
</aside>
""" + close()


def article():
    p = POSTS[ARTICLE]
    cover, extra = p["photos"][0], p["photos"][1:]
    gallery = "".join(
        f'<figure class="{"is-portrait" if ph["portrait"] else ""}">'
        f'{img(ph, 720, "(min-width: 900px) 30vw, 100vw", p["title"] + ", фото " + str(n))}</figure>'
        for n, ph in enumerate(extra, 2))
    facts = [("Автор", AUTHOR), ("Опубликовано", f'{p["date"]}, {p["time"]}'),
             ("Чтение", f'{p["minutes"]} мин'), ("Просмотры", p["views_fmt"]),
             ("Нравится", p["likes_fmt"])]
    facts_html = "".join(f"<div><dt>{k}</dt><dd>{v}</dd></div>" for k, v in facts)
    related = "".join(
        f'<li><a href="article.html"><b>{esc(POSTS[i]["title"])}</b>'
        f'<time datetime="{POSTS[i]["iso"]}">{POSTS[i]["dmy"]}</time></a></li>' for i in RELATED)

    return head(p["title"] + " — Седьмой поток", p["excerpt"], FONTS) + sidebar(home=False) + f"""
<main id="main" class="main">
  <article class="piece">
    <nav class="crumbs" aria-label="Навигация"><a href="index.html">Все материалы</a><a href="index.html">{p["cat_name"]}</a></nav>
    <h1 class="piece__title">{esc(p["title"])}</h1>
    <figure class="piece__cover">
      {img(cover, 1080, "(min-width: 1000px) 50vw, 100vw", p["title"], lazy=False)}
      <figcaption>{COVER_CAPTION}</figcaption>
    </figure>
    <div class="prose">
{body_html(p)}
    </div>
    <div class="piece__gallery">{gallery}</div>
    <footer class="piece__foot">
      <p class="endmark">{mark(20)}</p>
      {tags_html(p["tags"][:8])}
      {actions(p)}
    </footer>
  </article>

  {comments_html()}
</main>

<aside class="rail" aria-label="О материале">
  <section class="panel" aria-labelledby="facts">
    <h2 id="facts" class="panel__title">О материале</h2>
    <dl class="facts">{facts_html}</dl>
  </section>
  <section class="panel" aria-labelledby="related">
    <h2 id="related" class="panel__title">Ещё по теме</h2>
    <ul class="related">{related}</ul>
  </section>
</aside>
""" + close()
