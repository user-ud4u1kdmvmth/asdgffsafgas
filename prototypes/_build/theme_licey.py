"""Direction B, «Лицей»: white canvas, a black lead, hairline cards, one blue.
Reference: the Google design file."""
from kit import (ABOUT, ARTICLE, AUTHOR, BIRTHDAY, CATEGORIES, COVER_CAPTION, EPISODES, LEAD,
                 LEGAL, PODCASTS, POPULAR, POSTS, RELATED, STATS, STATS_DATE, TOTAL, actions,
                 body_html, chips, comments_html, esc, footer_cols, head, icon, img, label, mark,
                 media, meta, pager, tags_html)

FONTS = "family=Google+Sans:wght@400;500"
# Three to a row, each row one kind of card: photos, then quotes and text.
ORDER = [657, 761, 647, 768, 656, 1081, 729, 894, 413, 681, 819, 151]
HOME_TITLE = "Седьмой поток — школьный медиацентр Лицея №7"
HOME_DESC = "Новости, выпуски и подкасты школьного медиацентра Лицея №7 в Рубцовске"


def header():
    nav = "".join(f'<a href="index.html">{name}</a>' for _, name in CATEGORIES[:5])
    return f"""<body>
<a class="skip" href="#main">К содержанию</a>
<header class="top">
  <div class="wrap top__row">
    <a class="logo" href="index.html">{mark(24)}<span>Седьмой поток</span></a>
    <button class="menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="nav">{icon("bars")}<span class="sr">Меню</span></button>
    <nav id="nav" class="nav" data-menu aria-label="Основная навигация">
      <div class="nav__links">{nav}</div>
      <div class="nav__end">
        <a class="nav__icon" href="index.html#search" aria-label="Поиск">{icon("magnifying-glass")}</a>
        <a class="nav__login" href="#">Войти</a>
        <a class="cta cta--sm" href="#">Регистрация</a>
      </div>
    </nav>
  </div>
</header>"""


def footer():
    return f"""<footer class="foot">
  <div class="wrap foot__grid">
    <div class="foot__about">
      <p class="logo">{mark(24)}<span>Седьмой поток</span></p>
      <p>{ABOUT}</p>
    </div>
    {footer_cols()}
  </div>
  <p class="wrap foot__legal">{LEGAL}</p>
</footer>
<script src="script.js"></script>
</body>
</html>"""


def card(p):
    cls = "card"
    if p["quote"]:
        return f"""<article class="{cls} card--quote" data-cat="{p["cat"]}">
  <div class="card__body">
    {label(p)}
    <h3 class="card__title"><a href="article.html">{esc(p["title"])}</a></h3>
    <p class="card__guest">{esc(p["guest"])}, {esc(p["role"])}</p>
    {meta(p)}
  </div>
</article>"""
    cover = media(p, 480, "(min-width: 1000px) 33vw, 100vw")
    if not cover:
        cls += " card--text"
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
    stats = "".join(f"<div><dt>{name}</dt><dd>{value}</dd></div>" for value, name in STATS)
    feed = "\n".join(card(POSTS[i]) for i in ORDER)
    quotes = "".join(
        f'<li><a href="article.html"><q>{esc(POSTS[i]["quote"])}</q>'
        f'<span>{esc(POSTS[i]["guest"])}, {esc(POSTS[i]["role"])}</span></a></li>'
        for i in PODCASTS[1:])
    episodes = "".join(
        f'<li><a href="article.html"><time datetime="{POSTS[i]["iso"]}">{POSTS[i]["dmy"]}</time>'
        f'<span class="list__title">{esc(POSTS[i]["title"])}</span>'
        f'<span class="list__num">{icon("eye", 14)}{POSTS[i]["views_fmt"]}</span></a></li>' for i in EPISODES)
    top = POSTS[POPULAR[0]]["views"]
    popular = "".join(
        f'<li><a href="article.html">{esc(POSTS[i]["title"])}</a>'
        f'<span class="rank__num">{POSTS[i]["views_fmt"]}</span>'
        f'<span class="rank__bar"><span style="width:{POSTS[i]["views"] / top * 100:.0f}%"></span></span></li>'
        for i in POPULAR)

    return head(HOME_TITLE, HOME_DESC, FONTS) + header() + f"""
<main id="main">
  <section class="hero" aria-label="Главный материал">
    <div class="hero__col">
      {label(lead)}
      <h1 class="hero__title">{esc(lead["title"])}</h1>
      <p class="hero__lede">{esc(lead["excerpt"])}</p>
      <div class="hero__actions">
        <a class="cta" href="article.html">Читать материал</a>
        <a class="link" href="#feed">Все материалы{icon("arrow-right", 14)}</a>
      </div>
    </div>
    <figure class="hero__photo">
      {img(lead["photos"][0], 1280, "(min-width: 1160px) 1080px, 100vw", lead["title"], lazy=False)}
    </figure>
  </section>

  <section class="section section--first wrap" id="feed" aria-labelledby="feed-title">
    <header class="section__head">
      <h2 id="feed-title" class="h2">Все материалы</h2>
      <form class="search" id="search" role="search" action="index.html">
        <label class="sr" for="q">Поиск по материалам</label>
        {icon("magnifying-glass", 16)}
        <input id="q" name="q" type="search" placeholder="Поиск" autocomplete="off">
      </form>
    </header>
    <nav class="tabs" aria-label="Фильтр по рубрикам">{chips()}</nav>
    {tags_html()}
    <div class="grid">
{feed}
    </div>
    <p class="empty" data-empty hidden>На первой странице нет материалов этой рубрики</p>
    {pager()}
  </section>

  <section class="section anchor wrap" aria-labelledby="anchor">
    <div class="anchor__mark">{mark(56)}</div>
    <h2 id="anchor" class="anchor__title">{esc(bday["title"])}</h2>
    <p class="anchor__text">{esc(bday["blocks"][1][1])}</p>
    <dl class="stats">{stats}</dl>
    <p class="anchor__foot"><span>По данным на {STATS_DATE}</span><a class="link" href="article.html">Читать историю{icon("arrow-right", 14)}</a></p>
  </section>

  <section class="section wrap voices" aria-labelledby="voices">
    <div>
      <h2 id="voices" class="eyebrow">Подкасты</h2>
      <blockquote class="voices__quote"><a href="article.html">{esc(pod["title"])}</a></blockquote>
      <p class="voices__guest">{esc(pod["guest"])}, {esc(pod["role"])}</p>
      <a class="link" href="article.html">Смотреть выпуск{icon("arrow-right", 14)}</a>
    </div>
    <ul class="quotes">{quotes}</ul>
  </section>

  <section class="section wrap tail">
    <div aria-labelledby="episodes">
      <h2 id="episodes" class="h3">Выпуски</h2>
      <ol class="list">{episodes}</ol>
      <a class="link" href="index.html">Все выпуски{icon("arrow-right", 14)}</a>
    </div>
    <div aria-labelledby="popular">
      <h2 id="popular" class="h3">Читают чаще всего</h2>
      <ol class="rank">{popular}</ol>
    </div>
  </section>

  <section class="section wrap" aria-labelledby="join">
    <div class="band">
      <h2 id="join" class="band__title">Комментарии и отметки «Нравится» — после регистрации</h2>
      <p class="band__text">Читать материалы можно без аккаунта</p>
      <div class="band__actions">
        <a class="cta" href="#">Зарегистрироваться</a>
        <a class="link" href="#">Войти</a>
      </div>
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
    related = "\n".join(card(POSTS[i]) for i in RELATED)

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
      {img(cover, 1280, "(min-width: 1160px) 1080px, 100vw", p["title"], lazy=False)}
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

  {comments_html("cta cta--sm")}

  <section class="section wrap" aria-labelledby="related">
    <h2 id="related" class="h3">Ещё по теме</h2>
    <div class="grid">
{related}
    </div>
  </section>
</main>
""" + footer()
