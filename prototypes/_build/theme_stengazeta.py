"""Direction 2, «Стенгазета»: the school wall newspaper as a neo-brutalist zine.
Squared notebook paper, pinned sheets, a red pen and a yellow highlighter."""
from kit import (AFISHA, ARTICLE, AUTHOR, BIRTHDAY, BRIEFS, CAT_COUNT, CATEGORIES, COMMENTS,
                 EPISODES, FEED, FOUNDED, LEAD, PAGES, PODCASTS, POPULAR, POSTS, RELATED,
                 STATS, TAGS, TOTAL, body_html, esc, head, icon, img)

FONTS = ("family=Sofia+Sans+Extra+Condensed:wght@500..900"
         "&family=IBM+Plex+Sans:wght@400;500;600"
         "&family=IBM+Plex+Mono:wght@400;500;600")

# Column spans of the twelve feed slots on a twelve-column board.
SPANS = [8, 4, 4, 4, 4, 4, 4, 4, 4, 8, 6, 6]


def meta(p):
    return (f'<p class="meta"><time datetime="{p["iso"]}">{p["stamp"]}</time>'
            f'<span>{icon("eye", 15, 2)}<span class="sr">Просмотров: </span>{p["views_fmt"]}</span>'
            f'<span>{icon("heart", 15, 2)}<span class="sr">Нравится: </span>{p["likes_fmt"]}</span></p>')


def header():
    nav = "".join(f'<a href="index.html">{name}</a>' for _, name in CATEGORIES[:5])
    fresh = "".join(f'<a href="article.html">{esc(POSTS[i]["title"])}</a>' for i in BRIEFS)
    return f"""<body>
<a class="skip" href="#main">К содержанию</a>
<header class="top">
  <div class="wrap top__row">
    <a class="logo" href="index.html" aria-label="Седьмой поток, на главную">Седьмой поток<span class="logo__no" aria-hidden="true">№7</span></a>
    <button class="menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="nav">{icon("menu", 20, 2.25)}Меню</button>
    <nav id="nav" class="nav" data-menu aria-label="Рубрики">
      {nav}
      <a href="index.html#search">{icon("search", 18, 2.25)}Поиск</a>
      <a class="nav__login" href="#">{icon("log-in", 18, 2.25)}Войти</a>
    </nav>
  </div>
</header>
<div class="ticker">
  <p class="wrap"><b>Свежее</b>{fresh}</p>
</div>"""


def footer():
    cats = "".join(f'<li><a href="index.html">{name}</a></li>' for _, name in CATEGORIES)
    return f"""<footer class="bottom">
  <div class="wrap bottom__grid">
    <div>
      <p class="logo">Седьмой поток<span class="logo__no" aria-hidden="true">№7</span></p>
      <p>Школьный медиацентр Лицея №7 в Рубцовске. Новостные выпуски, подкасты и репортажи о жизни лицея с {FOUNDED} года.</p>
    </div>
    <nav aria-label="Все рубрики"><h2>Рубрики</h2><ul>{cats}</ul></nav>
    <div>
      <h2>Редакция</h2>
      <ul>
        <li><a href="https://vk.com/sedmoy_potok">vk.com/sedmoy_potok</a></li>
        <li><a href="#">Войти</a></li>
        <li><a href="#">Регистрация</a></li>
      </ul>
    </div>
  </div>
  <p class="wrap bottom__legal">МБОУ «Лицей №7», Рубцовск, Алтайский край / {TOTAL} материала в архиве</p>
</footer>
<script src="script.js"></script>
</body>
</html>"""


def card(p, span):
    cls = f"card card--{span}"
    label = f'<p class="label"><a href="index.html">{p["cat_name"]}</a></p>'
    if p["quote"]:
        return f"""<article class="{cls} card--quote" data-cat="{p["cat"]}">
  {label}
  <h3 class="card__title"><a href="article.html">{esc(p["title"])}</a></h3>
  <p class="card__guest">{icon("mic", 16, 2)}{esc(p["guest"])}, {esc(p["role"])}</p>
  {meta(p)}
</article>"""
    media = ""
    if p["photos"]:
        ph = p["photos"][0]
        kind = "poster" if p["poster"] else "portrait" if ph["portrait"] else "photo"
        media = (f'<div class="card__media card__media--{kind}">'
                 f'{img(ph, 720 if span > 4 else 480, "(min-width: 900px) 33vw, 100vw", p["title"])}</div>')
    else:
        cls += " card--text"
    return f"""<article class="{cls}" data-cat="{p["cat"]}">
  {media}
  <div class="card__body">
    {label}
    <h3 class="card__title"><a href="article.html">{esc(p["title"])}</a></h3>
    <p class="card__excerpt">{esc(p["excerpt"])}</p>
    {meta(p)}
  </div>
</article>"""


def pager():
    return f"""<nav class="pager" aria-label="Страницы">
  <span class="pager__step" aria-disabled="true">{icon("arrow-left", 18, 2.25)}Новее</span>
  <ol>
    <li><a href="#" aria-current="page">1</a></li>
    <li><a href="#">2</a></li>
    <li><a href="#">3</a></li>
    <li aria-hidden="true">…</li>
    <li><a href="#">{PAGES}</a></li>
  </ol>
  <a class="pager__step" href="#">Раньше{icon("arrow-right", 18, 2.25)}</a>
</nav>"""


def home():
    lead, bday = POSTS[LEAD], POSTS[BIRTHDAY]
    briefs = "".join(
        f'<li><time datetime="{POSTS[i]["iso"]}">{POSTS[i]["stamp"]}</time>'
        f'<a href="article.html">{esc(POSTS[i]["title"])}</a></li>' for i in BRIEFS)
    afisha = "".join(
        f'<li><a href="article.html">{img(POSTS[i]["photos"][0], 360, "200px", POSTS[i]["title"])}'
        f'<span>{esc(POSTS[i]["title"])}</span></a></li>' for i in AFISHA)
    stats = "".join(f"<div><dt>{label}</dt><dd>{value}</dd></div>" for value, label in STATS)
    tabs = f'<a href="index.html" data-filter="all" aria-current="true">Все<span>{TOTAL}</span></a>' + "".join(
        f'<a href="?category={slug}" data-filter="{slug}">{name}<span>{CAT_COUNT[slug]}</span></a>'
        for slug, name in CATEGORIES)
    tags = "".join(f'<li><a href="?tag={esc(t)}">#{esc(t)}</a></li>' for t, _ in TAGS)
    feed = "\n".join(card(POSTS[i], span) for i, span in zip(FEED, SPANS))
    first, rest = POSTS[PODCASTS[0]], [POSTS[i] for i in PODCASTS[1:]]
    voices = "".join(
        f'<li><a href="article.html"><q>{esc(p["quote"])}</q>'
        f'<span>{esc(p["guest"])}, {esc(p["role"])}</span></a></li>' for p in rest)
    episodes = "".join(
        f'<li><a href="article.html"><span class="list__title">{esc(POSTS[i]["title"])}</span>'
        f'<time datetime="{POSTS[i]["iso"]}">{POSTS[i]["stamp"]}</time></a></li>' for i in EPISODES)
    popular = "".join(
        f'<li><a href="article.html"><span class="list__title">{esc(POSTS[i]["title"])}</span>'
        f'<span class="list__views">{icon("eye", 15, 2)}{POSTS[i]["views_fmt"]}</span></a></li>' for i in POPULAR)

    return head("Седьмой поток — школьный медиацентр Лицея №7",
                "Новости, выпуски и подкасты школьного медиацентра Лицея №7 в Рубцовске",
                FONTS) + header() + f"""
<main id="main">
  <section class="hero wrap" aria-label="Главное">
    <p class="hero__kicker"><span class="label label--red"><a href="index.html">{lead["cat_name"]}</a></span><time datetime="{lead["iso"]}">{lead["date"]}, {lead["time"]}</time></p>
    <h1 class="hero__title"><a href="article.html">{esc(lead["title"])}</a></h1>
    <div class="hero__grid">
      <figure class="hero__photo">
        {img(lead["photos"][0], 1080, "(min-width: 1000px) 56vw, 100vw", lead["title"], lazy=False)}
      </figure>
      <div class="hero__side">
        <p class="hero__lede"><mark>{esc(lead["blocks"][0][1])}</mark></p>
        <div class="hero__actions">
          <a class="btn btn--solid" href="article.html">Читать{icon("arrow-right", 20, 2.25)}</a>
          {meta(lead)}
        </div>
        <section class="sheet fresh" aria-labelledby="fresh">
          <h2 id="fresh" class="sheet__title">Свежее</h2>
          <ol>{briefs}</ol>
        </section>
      </div>
    </div>
  </section>

  <section class="wrap duo">
    <article class="sheet jubilee" aria-labelledby="jubilee">
      <p class="label label--marker">{bday["cat_name"]}</p>
      <h2 id="jubilee" class="jubilee__title"><a href="article.html">{esc(bday["title"])}</a></h2>
      <dl class="jubilee__stats">{stats}</dl>
    </article>
    <section class="sheet afisha" aria-labelledby="afisha">
      <h2 id="afisha" class="sheet__title">Афиша</h2>
      <ul>{afisha}</ul>
    </section>
  </section>

  <section class="feed wrap" aria-labelledby="feed">
    <header class="feed__head">
      <h2 id="feed" class="section-title">Все материалы</h2>
      <form class="search" id="search" role="search" action="index.html">
        <label class="sr" for="q">Поиск по материалам</label>
        <input id="q" name="q" type="search" placeholder="Поиск по материалам" autocomplete="off">
        <button type="submit">{icon("search", 18, 2.25)}Найти</button>
      </form>
    </header>
    <nav class="tabs" aria-label="Фильтр по рубрикам">{tabs}</nav>
    <ul class="tags" aria-label="Темы">{tags}</ul>
    <div class="board" data-feed>
{feed}
    </div>
    <p class="feed__empty sheet" data-empty hidden>В этой рубрике пока нет материалов на первой странице</p>
    {pager()}
  </section>

  <section class="voices" aria-labelledby="voices">
    <div class="wrap voices__grid">
      <div>
        <h2 id="voices" class="section-title">Подкасты</h2>
        <blockquote>
          <p><a href="article.html">{esc(first["quote"])}</a></p>
          <footer>{icon("mic", 16, 2)}{esc(first["guest"])}, {esc(first["role"])}</footer>
        </blockquote>
      </div>
      <ul class="voices__list">{voices}</ul>
    </div>
  </section>

  <section class="wrap duo duo--lists">
    <div class="sheet" aria-labelledby="episodes">
      <h2 id="episodes" class="sheet__title">Выпуски</h2>
      <ol class="list">{episodes}</ol>
      <a class="btn" href="index.html">Все выпуски{icon("arrow-right", 20, 2.25)}</a>
    </div>
    <div class="sheet" aria-labelledby="popular">
      <h2 id="popular" class="sheet__title">Читают чаще всего</h2>
      <ol class="list list--numbered">{popular}</ol>
    </div>
  </section>
</main>
""" + footer()


def results(rows):
    top = max(v for _, v in rows)
    lines = "".join(
        f'<tr{" class=\"is-first\"" if v == top else ""}><th scope="row">{esc(name)}</th>'
        f'<td class="results__bar"><span style="width:{v / top * 100:.0f}%"></span></td>'
        f'<td class="results__num">{v}%</td></tr>' for name, v in rows)
    return (f'<table class="results"><caption>Итоги голосования</caption>'
            f'<tbody>{lines}</tbody></table>')


def article():
    p = POSTS[ARTICLE]
    cover, extra = p["photos"][0], p["photos"][1:]
    gallery = "".join(
        f'<figure class="{"is-portrait" if ph["portrait"] else ""}">'
        f'{img(ph, 720, "(min-width: 900px) 40vw, 100vw", p["title"] + ", фото " + str(n))}</figure>'
        for n, ph in enumerate(extra, 2))
    tags = "".join(f'<li><a href="index.html">#{esc(t)}</a></li>' for t in p["tags"][:8])
    comments = "".join(
        f'<li class="sheet"><p class="comment__who"><b>{esc(who)}</b><time>{when}</time></p><p>{esc(text)}</p></li>'
        for who, when, text in COMMENTS)
    related = "\n".join(card(POSTS[i], 4) for i in RELATED)
    blocks = body_html(p, results)

    return head(p["title"] + " — Седьмой поток", p["excerpt"], FONTS) + header() + f"""
<main id="main">
  <article class="piece">
    <header class="piece__head wrap">
      <nav class="crumbs" aria-label="Навигация"><a href="index.html">Главная</a><a href="index.html">{p["cat_name"]}</a></nav>
      <h1 class="piece__title">{esc(p["title"])}</h1>
      <dl class="byline">
        <div><dt>Автор</dt><dd>{AUTHOR}</dd></div>
        <div><dt>Опубликовано</dt><dd><time datetime="{p["iso"]}">{p["date"]}, {p["time"]}</time></dd></div>
        <div><dt>Чтение</dt><dd>{p["minutes"]} мин</dd></div>
        <div><dt>Просмотры</dt><dd>{p["views_fmt"]}</dd></div>
      </dl>
    </header>
    <figure class="piece__cover wrap">
      {img(cover, 1280, "(min-width: 1100px) 1040px, 100vw", p["title"], lazy=False)}
      <figcaption>Избирательный участок в актовом зале лицея. Фото: {AUTHOR}</figcaption>
    </figure>
    <div class="piece__body sheet prose">
{blocks}
    </div>
    <div class="piece__gallery wrap">{gallery}</div>
    <footer class="piece__foot">
      <ul class="tags">{tags}</ul>
      <div class="actions">
        <button type="button" class="btn" data-like aria-pressed="false">{icon("heart", 20, 2.25)}Нравится <span data-like-count>{p["likes"]}</span></button>
        <button type="button" class="btn">{icon("share", 20, 2.25)}Поделиться</button>
      </div>
    </footer>
  </article>

  <section class="comments" aria-labelledby="comments">
    <h2 id="comments" class="section-title">Комментарии <span>{len(COMMENTS)}</span></h2>
    <ol class="comments__list">{comments}</ol>
    <form class="comments__form sheet" action="#">
      <label for="comment">Ваш комментарий</label>
      <textarea id="comment" name="comment" rows="4" required></textarea>
      <p class="hint">Комментировать могут зарегистрированные читатели</p>
      <button type="submit" class="btn btn--solid">{icon("send", 20, 2.25)}Отправить</button>
    </form>
  </section>

  <section class="feed wrap" aria-labelledby="related">
    <h2 id="related" class="section-title">Ещё по теме</h2>
    <div class="board board--related">
{related}
    </div>
  </section>
</main>
""" + footer()
