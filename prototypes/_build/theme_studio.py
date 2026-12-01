"""Direction A, «Студия»: dark graphite, Inter and JetBrains Mono, nested panels.
Reference: the Unified Architecture design file."""
from kit import (ABOUT, ARTICLE, AUTHOR, BIRTHDAY, CATEGORIES, COVER_CAPTION, EPISODES,
                 LEAD, LEGAL, PODCASTS, POPULAR, POSTS, RELATED, STATS, STATS_DATE, TOTAL,
                 actions, body_html, chips, comments_html, esc, footer_cols, head, icon, img,
                 label, mark, media, meta, pager, tags_html)

FONTS = "family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500"
# Rows are built from one kind of card each, so no card is stretched around empty space.
ORDER = [(657, 8), (729, 4), (761, 4), (768, 4), (656, 4), (894, 4), (681, 4), (819, 4),
         (1081, 6), (413, 6), (647, 8), (151, 4)]
FRESH = [1254, 1250, 1047, 993, 987, 848]
HOME_TITLE = "Седьмой поток — школьный медиацентр Лицея №7"
HOME_DESC = "Новости, выпуски и подкасты школьного медиацентра Лицея №7 в Рубцовске"


def header():
    nav = "".join(f'<a href="index.html">{name}</a>' for _, name in CATEGORIES[:5])
    return f"""<body>
<a class="skip" href="#main">К содержанию</a>
<header class="bar">
  <div class="wrap bar__row">
    <a class="logo" href="index.html">{mark(22)}Седьмой поток</a>
    <button class="menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="nav">{icon("bars")}<span class="sr">Меню</span></button>
    <nav id="nav" class="nav" data-menu aria-label="Основная навигация">
      <div class="nav__links">{nav}</div>
      <div class="nav__end">
        <a class="nav__icon" href="index.html#search" aria-label="Поиск">{icon("magnifying-glass")}</a>
        <a class="nav__login" href="#">Войти</a>
        <a class="btn btn--primary btn--sm" href="#">Регистрация</a>
      </div>
    </nav>
  </div>
</header>"""


def footer():
    return f"""<footer class="foot">
  <div class="wrap foot__grid">
    <div class="foot__about">
      <p class="logo">{mark(22)}Седьмой поток</p>
      <p>{ABOUT}</p>
    </div>
    {footer_cols()}
  </div>
  <p class="wrap foot__legal">{LEGAL}</p>
</footer>
<script src="script.js"></script>
</body>
</html>"""


def card(p, span):
    cls = f"card card--{span}"
    if p["quote"]:
        return f"""<article class="{cls} card--quote" data-cat="{p["cat"]}">
  <div class="card__body">
    {label(p)}
    <h3 class="card__title"><a href="article.html">{esc(p["title"])}</a></h3>
    <p class="card__guest">{icon("microphone", 14)}{esc(p["guest"])}, {esc(p["role"])}</p>
    {meta(p)}
  </div>
</article>"""
    cover = media(p, 720 if span == 8 else 480, "(min-width: 1000px) 33vw, 100vw")
    if not cover:
        cls += " card--text"
    elif p["poster"]:
        cls += " card--poster"
    return f"""<article class="{cls}" data-cat="{p["cat"]}">
  {cover}
  <div class="card__body">
    {label(p)}
    <h3 class="card__title"><a href="article.html">{esc(p["title"])}</a></h3>
    <p class="card__excerpt">{esc(p["excerpt"])}</p>
    {meta(p)}
  </div>
</article>"""


def home():
    lead, bday, pod = POSTS[LEAD], POSTS[BIRTHDAY], POSTS[PODCASTS[0]]
    fresh = "".join(
        f'<li><a href="article.html"><time datetime="{POSTS[i]["iso"]}">{POSTS[i]["dmy"]}</time>'
        f'<span class="rows__title">{esc(POSTS[i]["title"])}</span>'
        f'<span class="rows__num">{icon("eye", 14)}{POSTS[i]["views_fmt"]}</span></a></li>' for i in FRESH)
    stats = "".join(f"<div><dt>{name}</dt><dd>{value}</dd></div>" for value, name in STATS)
    feed = "\n".join(card(POSTS[i], span) for i, span in ORDER)
    quotes = "".join(
        f'<li><a href="article.html"><q>{esc(POSTS[i]["quote"])}</q>'
        f'<span class="quotes__num">{icon("eye", 14)}{POSTS[i]["views_fmt"]}</span>'
        f'<span class="quotes__guest">{esc(POSTS[i]["guest"])}, {esc(POSTS[i]["role"])}</span></a></li>'
        for i in PODCASTS[1:])
    episodes = "".join(
        f'<tr><td class="table__date"><time datetime="{POSTS[i]["iso"]}">{POSTS[i]["dmy"]}</time></td>'
        f'<th scope="row"><a href="article.html">{esc(POSTS[i]["title"])}</a></th>'
        f'<td class="table__num">{POSTS[i]["views_fmt"]}</td></tr>' for i in EPISODES)
    top = POSTS[POPULAR[0]]["views"]
    popular = "".join(
        f'<li><a href="article.html">{esc(POSTS[i]["title"])}</a>'
        f'<span class="rank__num">{POSTS[i]["views_fmt"]}</span>'
        f'<span class="rank__bar"><span style="width:{POSTS[i]["views"] / top * 100:.0f}%"></span></span></li>'
        for i in POPULAR)

    return head(HOME_TITLE, HOME_DESC, FONTS) + header() + f"""
<main id="main">
  <section class="hero wrap" aria-label="Главный материал">
    <div class="hero__text">
      {label(lead)}
      <h1 class="hero__title">{esc(lead["title"])}</h1>
      <p class="hero__lede">{esc(lead["excerpt"])}</p>
      <div class="hero__actions">
        <a class="btn btn--primary" href="article.html">Читать{icon("arrow-right", 14)}</a>
        <a class="btn" href="#feed">Все материалы</a>
      </div>
    </div>
    <figure class="shot">
      {img(lead["photos"][0], 1080, "(min-width: 1000px) 50vw, 100vw", lead["title"], lazy=False)}
    </figure>
  </section>

  <section class="wrap" aria-label="Коротко">
    <div class="deck">
      <section class="tile tile--list" aria-labelledby="fresh">
        <h2 id="fresh" class="tile__title">Свежее</h2>
        <ol class="rows">{fresh}</ol>
        <a class="more" href="#feed">Все материалы{icon("arrow-right", 14)}</a>
      </section>
      <article class="tile tile--quote">
        {label(pod)}
        <h2 class="tile__quote"><a href="article.html">{esc(pod["title"])}</a></h2>
        <p class="tile__guest">{icon("microphone", 14)}{esc(pod["guest"])}, {esc(pod["role"])}</p>
        <div class="tile__foot">
          <a class="btn btn--sm" href="article.html">{icon("circle-play", 14)}Смотреть выпуск</a>
          {meta(pod)}
        </div>
      </article>
      <section class="tile tile--stats" aria-labelledby="stats">
        <header class="tile__head">
          <h2 id="stats" class="tile__title"><a href="article.html">{esc(bday["title"])}</a></h2>
          <p class="label"><span>По данным на {STATS_DATE}</span></p>
        </header>
        <dl class="stats">{stats}</dl>
      </section>
    </div>
  </section>

  <section class="section wrap" id="feed" aria-labelledby="feed-title">
    <header class="section__head">
      <h2 id="feed-title" class="h2">Все материалы <span>{TOTAL}</span></h2>
      <form class="search" id="search" role="search" action="index.html">
        <label class="sr" for="q">Поиск по материалам</label>
        {icon("magnifying-glass", 14)}
        <input id="q" name="q" type="search" placeholder="Поиск" autocomplete="off">
      </form>
    </header>
    <nav class="chips" aria-label="Фильтр по рубрикам">{chips()}</nav>
    {tags_html()}
    <div class="grid">
{feed}
    </div>
    <p class="empty" data-empty hidden>На первой странице нет материалов этой рубрики</p>
    {pager()}
  </section>

  <section class="section wrap split" aria-labelledby="voices">
    <header>
      <h2 id="voices" class="h2">Подкасты</h2>
      <p class="split__text">Каждый выпуск — это отдельная история, индивидуальный сценарий и возможность узнать человека ближе</p>
      <a class="more" href="index.html">Все подкасты{icon("arrow-right", 14)}</a>
    </header>
    <ul class="quotes">{quotes}</ul>
  </section>

  <section class="section wrap split split--tail">
    <div aria-labelledby="episodes">
      <h2 id="episodes" class="h2">Выпуски</h2>
      <table class="table">
        <thead><tr><th scope="col">Дата</th><th scope="col">Выпуск</th><th scope="col" class="table__num">Просмотры</th></tr></thead>
        <tbody>{episodes}</tbody>
      </table>
      <a class="more" href="index.html">Все выпуски{icon("arrow-right", 14)}</a>
    </div>
    <div aria-labelledby="popular">
      <h2 id="popular" class="h2">Читают чаще всего</h2>
      <ol class="rank">{popular}</ol>
    </div>
  </section>
</main>
""" + footer()


def article():
    p = POSTS[ARTICLE]
    cover, extra = p["photos"][0], p["photos"][1:]
    gallery = "".join(
        f'<figure class="{"is-portrait" if ph["portrait"] else ""}">'
        f'{img(ph, 720, "(min-width: 900px) 40vw, 100vw", p["title"] + ", фото " + str(n))}</figure>'
        for n, ph in enumerate(extra, 2))
    related = "\n".join(card(POSTS[i], 4) for i in RELATED)

    return head(p["title"] + " — Седьмой поток", p["excerpt"], FONTS) + header() + f"""
<main id="main">
  <article class="piece">
    <header class="piece__head">
      <nav class="crumbs" aria-label="Навигация"><a href="index.html">Главная</a><a href="index.html">{p["cat_name"]}</a></nav>
      <h1 class="piece__title">{esc(p["title"])}</h1>
      <ul class="byline">
        <li>{icon("user", 14)}{AUTHOR}</li>
        <li>{icon("calendar", 14)}<time datetime="{p["iso"]}">{p["date"]}, {p["time"]}</time></li>
        <li>{icon("clock", 14)}{p["minutes"]} мин чтения</li>
        <li>{icon("eye", 14)}{p["views_fmt"]}</li>
      </ul>
    </header>
    <figure class="piece__cover">
      {img(cover, 1280, "(min-width: 1100px) 1080px, 100vw", p["title"], lazy=False)}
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

  <section class="section wrap" aria-labelledby="related">
    <h2 id="related" class="h2">Ещё по теме</h2>
    <div class="grid">
{related}
    </div>
  </section>
</main>
""" + footer()
