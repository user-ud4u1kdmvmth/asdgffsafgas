"""Direction 1, «Полоса»: a school broadsheet. Paper, ink, column rules, one blue."""
from kit import (AFISHA, ARTICLE, AUTHOR, BIRTHDAY, BRIEFS, CAT_COUNT, CATEGORIES, COMMENTS,
                 EPISODES, FEED, FOUNDED, LEAD, PAGES, PODCASTS, POPULAR, POSTS, RELATED,
                 STATS, TAGS, TOTAL, body_html, esc, head, icon, img)

FONTS = ("family=Noto+Serif+Display:ital,wdth,wght@0,62.5..100,400..900;1,62.5..100,400..900"
         "&family=Literata:ital,opsz,wght@0,7..72,400..700;1,7..72,400..700"
         "&family=Golos+Text:wght@400..600")

# Column spans of the twelve feed slots on a six-column sheet.
SPANS = [4, 2, 2, 2, 2, 2, 2, 2, 2, 4, 3, 3]


def meta(p, date="date"):
    return (f'<p class="meta"><time datetime="{p["iso"]}">{p[date]}</time>'
            f'<span>{icon("eye", 15)}<span class="sr">Просмотров: </span>{p["views_fmt"]}</span>'
            f'<span>{icon("heart", 15)}<span class="sr">Нравится: </span>{p["likes_fmt"]}</span></p>')


def header():
    nav = "".join(f'<a href="index.html">{name}</a>' for _, name in CATEGORIES[:5])
    return f"""<body>
<a class="skip" href="#main">К содержанию</a>
<header class="masthead">
  <div class="wrap">
    <div class="topline">
      <p>Рубцовск, Лицей №7</p>
      <p class="topline__mid">Школьный медиацентр. Выходит с {FOUNDED} года</p>
      <p class="topline__actions">
        <a href="index.html#search">{icon("search", 16)}Поиск</a>
        <a href="#">{icon("log-in", 16)}Войти</a>
      </p>
    </div>
    <a class="nameplate" href="index.html" aria-label="Седьмой поток, на главную">Седьмой поток</a>
    <div class="navrow">
      <button class="menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="nav">{icon("menu")}Рубрики</button>
      <nav id="nav" class="nav" data-menu aria-label="Рубрики">
        {nav}<a href="index.html">О редакции</a>
      </nav>
    </div>
  </div>
</header>"""


def footer():
    cats = "".join(f'<li><a href="index.html">{name}</a></li>' for _, name in CATEGORIES)
    return f"""<footer class="colophon">
  <div class="wrap colophon__grid">
    <div>
      <p class="colophon__name">Седьмой поток</p>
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
  <p class="wrap colophon__legal">МБОУ «Лицей №7», Рубцовск, Алтайский край. {TOTAL} материала в архиве</p>
</footer>
<script src="script.js"></script>
</body>
</html>"""


def story(p, span):
    cls = f"story story--{span}"
    kicker = (f'<p class="kicker"><a href="index.html">{p["cat_name"]}</a></p>')
    if p["quote"]:
        return f"""<article class="{cls} story--quote" data-cat="{p["cat"]}">
  {kicker}
  <h3 class="story__quote"><a href="article.html">{esc(p["title"])}</a></h3>
  <p class="story__guest">{esc(p["guest"])}, {esc(p["role"])}</p>
  {meta(p)}
</article>"""
    media = ""
    if p["photos"]:
        ph = p["photos"][0]
        kind = "poster" if p["poster"] else "portrait" if ph["portrait"] else "photo"
        media = (f'<div class="story__media story__media--{kind}">'
                 f'{img(ph, 720 if span > 2 else 480, "(min-width: 900px) 33vw, 100vw", p["title"])}</div>')
    else:
        cls += " story--text"
    return f"""<article class="{cls}" data-cat="{p["cat"]}">
  {media}
  {kicker}
  <h3 class="story__title"><a href="article.html">{esc(p["title"])}</a></h3>
  <p class="story__excerpt">{esc(p["excerpt"])}</p>
  {meta(p)}
</article>"""


def pager():
    return f"""<nav class="pager" aria-label="Страницы">
  <span class="pager__step" aria-disabled="true">{icon("arrow-left", 16)}Новее</span>
  <ol>
    <li><a href="#" aria-current="page">1</a></li>
    <li><a href="#">2</a></li>
    <li><a href="#">3</a></li>
    <li aria-hidden="true">…</li>
    <li><a href="#">{PAGES}</a></li>
  </ol>
  <a class="pager__step" href="#">Раньше{icon("arrow-right", 16)}</a>
</nav>"""


def home():
    lead, bday = POSTS[LEAD], POSTS[BIRTHDAY]
    briefs = "".join(
        f'<li><a href="article.html"><span class="brief__title">{esc(POSTS[i]["title"])}</span>'
        f'<span class="brief__text">{esc(POSTS[i]["excerpt"])}</span></a>'
        f'<time datetime="{POSTS[i]["iso"]}">{POSTS[i]["day"]}</time></li>' for i in BRIEFS)
    afisha = "".join(
        f'<li><a href="article.html">{img(POSTS[i]["photos"][0], 360, "180px", POSTS[i]["title"])}'
        f'<span>{esc(POSTS[i]["title"])}</span></a></li>' for i in AFISHA)
    stats = "".join(f"<div><dt>{label}</dt><dd>{value}</dd></div>" for value, label in STATS)
    chips = f'<a href="index.html" data-filter="all" aria-current="true">Все<sup>{TOTAL}</sup></a>' + "".join(
        f'<a href="?category={slug}" data-filter="{slug}">{name}<sup>{CAT_COUNT[slug]}</sup></a>'
        for slug, name in CATEGORIES)
    tags = "".join(f'<li><a href="?tag={esc(t)}">#{esc(t)}</a></li>' for t, _ in TAGS)
    feed = "\n".join(story(POSTS[i], span) for i, span in zip(FEED, SPANS))
    first, rest = POSTS[PODCASTS[0]], [POSTS[i] for i in PODCASTS[1:]]
    voices = "".join(
        f'<li><a href="article.html"><q>{esc(p["quote"])}</q>'
        f'<span>{esc(p["guest"])}, {esc(p["role"])}</span></a></li>' for p in rest)
    episodes = "".join(
        f'<li><a href="article.html"><span class="toc__title">{esc(POSTS[i]["title"])}</span>'
        f'<span class="toc__dots" aria-hidden="true"></span>'
        f'<time datetime="{POSTS[i]["iso"]}">{POSTS[i]["stamp"]}</time></a></li>' for i in EPISODES)
    popular = "".join(
        f'<li><a href="article.html">{esc(POSTS[i]["title"])}</a>'
        f'<span>{icon("eye", 15)}{POSTS[i]["views_fmt"]}</span></li>' for i in POPULAR)

    return head("Седьмой поток — школьный медиацентр Лицея №7",
                "Новости, выпуски и подкасты школьного медиацентра Лицея №7 в Рубцовске",
                FONTS) + header() + f"""
<main id="main">
  <section class="front wrap" aria-label="Главное">
    <article class="lead">
      <p class="kicker"><a href="index.html">{lead["cat_name"]}</a><time datetime="{lead["iso"]}">{lead["date"]}</time></p>
      <h1 class="lead__title"><a href="article.html">{esc(lead["title"])}</a></h1>
      <figure class="lead__figure">
        {img(lead["photos"][0], 1080, "(min-width: 1000px) 60vw, 100vw", lead["title"], lazy=False)}
        <figcaption>Активисты лицея на краевом форуме Движения Первых «Дело Первых» в Барнауле</figcaption>
      </figure>
      <p class="lead__lede">{esc(lead["blocks"][0][1])}</p>
      {meta(lead, "time")}
    </article>
    <aside class="rail">
      <section aria-labelledby="briefs">
        <h2 id="briefs" class="rail__title">Коротко</h2>
        <ol class="briefs">{briefs}</ol>
      </section>
      <section aria-labelledby="afisha">
        <h2 id="afisha" class="rail__title">Афиша</h2>
        <ul class="afisha">{afisha}</ul>
      </section>
    </aside>
  </section>

  <section class="jubilee" aria-labelledby="jubilee">
    <div class="wrap jubilee__grid">
      <div>
        <p class="kicker">{bday["cat_name"]}<time datetime="{bday["iso"]}">{bday["date"]}</time></p>
        <h2 id="jubilee" class="jubilee__title"><a href="article.html">{esc(bday["title"])}</a></h2>
      </div>
      <p class="jubilee__text">{esc(bday["blocks"][1][1])}</p>
      <dl class="jubilee__stats">{stats}</dl>
    </div>
  </section>

  <section class="feed wrap" aria-labelledby="feed">
    <header class="feed__head">
      <h2 id="feed" class="section-title">Все материалы</h2>
      <form class="search" id="search" role="search" action="index.html">
        <label class="sr" for="q">Поиск по материалам</label>
        <input id="q" name="q" type="search" placeholder="Поиск по материалам" autocomplete="off">
        <button type="submit" aria-label="Найти">{icon("search")}</button>
      </form>
    </header>
    <nav class="rubrics" aria-label="Фильтр по рубрикам">{chips}</nav>
    <ul class="tags" aria-label="Темы">{tags}</ul>
    <div class="feed__grid" data-feed>
{feed}
    </div>
    <p class="feed__empty" data-empty hidden>В этой рубрике пока нет материалов на первой странице</p>
    {pager()}
  </section>

  <section class="voices" aria-labelledby="voices">
    <div class="wrap voices__grid">
      <div class="voices__lead">
        <h2 id="voices" class="section-title">Подкасты</h2>
        <blockquote>
          <p><a href="article.html">{esc(first["quote"])}</a></p>
          <footer>{esc(first["guest"])}, {esc(first["role"])}<span>{icon("eye", 15)}{first["views_fmt"]}</span></footer>
        </blockquote>
      </div>
      <ul class="voices__list">{voices}</ul>
    </div>
  </section>

  <section class="back wrap">
    <div aria-labelledby="episodes">
      <h2 id="episodes" class="section-title">Выпуски</h2>
      <ol class="toc">{episodes}</ol>
      <a class="more" href="index.html">Все выпуски{icon("arrow-right", 16)}</a>
    </div>
    <div aria-labelledby="popular">
      <h2 id="popular" class="section-title">Читают чаще всего</h2>
      <ol class="popular">{popular}</ol>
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
        f'<li><p class="comment__who"><b>{esc(who)}</b><time>{when}</time></p><p>{esc(text)}</p></li>'
        for who, when, text in COMMENTS)
    related = "\n".join(story(POSTS[i], 2) for i in RELATED)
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
    <div class="piece__body prose">
{blocks}
    </div>
    <div class="piece__gallery wrap">{gallery}</div>
    <footer class="piece__foot">
      <ul class="tags">{tags}</ul>
      <div class="actions">
        <button type="button" class="btn" data-like aria-pressed="false">{icon("heart")}Нравится <span data-like-count>{p["likes"]}</span></button>
        <button type="button" class="btn btn--quiet">{icon("share")}Поделиться</button>
      </div>
    </footer>
  </article>

  <section class="comments" aria-labelledby="comments">
    <h2 id="comments" class="section-title">Комментарии <span>{len(COMMENTS)}</span></h2>
    <ol class="comments__list">{comments}</ol>
    <form class="comments__form" action="#">
      <label for="comment">Ваш комментарий</label>
      <textarea id="comment" name="comment" rows="4" required></textarea>
      <p class="hint">Комментировать могут зарегистрированные читатели</p>
      <button type="submit" class="btn btn--solid">{icon("send")}Отправить</button>
    </form>
  </section>

  <section class="feed wrap" aria-labelledby="related">
    <h2 id="related" class="section-title">Ещё по теме</h2>
    <div class="feed__grid feed__grid--related">
{related}
    </div>
  </section>
</main>
""" + footer()
