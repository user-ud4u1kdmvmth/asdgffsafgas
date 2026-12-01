"""Direction 3, «Эфир»: a broadcast control room. Dark grid, timecodes, one signal blue."""
from kit import (AFISHA, ARTICLE, AUTHOR, BIRTHDAY, BRIEFS, CAT_COUNT, CATEGORIES, COMMENTS,
                 EPISODES, FEED, FOUNDED, LAST_POST, LEAD, PAGES, PODCASTS, POPULAR, POSTS,
                 RELATED, STATS, TAGS, TOTAL, body_html, esc, head, icon, img)

FONTS = ("family=Unbounded:wght@400..800"
         "&family=Onest:wght@400..700"
         "&family=Martian+Mono:wght@400..600")

# Column spans of the twelve feed slots on a twelve-column grid.
SPANS = [8, 4, 4, 4, 4, 4, 4, 4, 4, 8, 6, 6]


def meta(p):
    return (f'<p class="meta"><time datetime="{p["iso"]}">{p["stamp"]} {p["time"]}</time>'
            f'<span>{icon("eye", 14)}<span class="sr">Просмотров: </span>{p["views_fmt"]}</span>'
            f'<span>{icon("heart", 14)}<span class="sr">Нравится: </span>{p["likes_fmt"]}</span></p>')


def header():
    nav = "".join(f'<a href="index.html">{name}</a>' for _, name in CATEGORIES[:5])
    return f"""<body>
<a class="skip" href="#main">К содержанию</a>
<header class="bar">
  <div class="wrap bar__row">
    <a class="logo" href="index.html" aria-label="Седьмой поток, на главную"><span class="logo__mark" aria-hidden="true">7</span>Седьмой поток</a>
    <button class="menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="nav">{icon("menu")}Меню</button>
    <nav id="nav" class="nav" data-menu aria-label="Рубрики">
      {nav}
      <a class="nav__search" href="index.html#search">{icon("search", 16)}Поиск</a>
      <a class="btn btn--light" href="#">{icon("log-in", 16)}Войти</a>
    </nav>
  </div>
  <p class="status wrap"><span class="status__dot" aria-hidden="true"></span>Последний материал {LAST_POST["date"]}, {LAST_POST["time"]}<span>{TOTAL} материала в архиве</span><span>Рубцовск, седьмой лицей</span></p>
</header>"""


def footer():
    cats = "".join(f'<li><a href="index.html">{name}</a></li>' for _, name in CATEGORIES)
    return f"""<footer class="end">
  <div class="wrap end__grid">
    <div>
      <p class="logo"><span class="logo__mark" aria-hidden="true">7</span>Седьмой поток</p>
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
  <p class="wrap end__legal">МБОУ «Лицей №7», Рубцовск, Алтайский край</p>
</footer>
<script src="script.js"></script>
</body>
</html>"""


def cell(p, span):
    cls = f"cell cell--{span}"
    eyebrow = f'<p class="eyebrow"><a href="index.html">{p["cat_name"]}</a></p>'
    if p["quote"]:
        return f"""<article class="{cls} cell--quote" data-cat="{p["cat"]}">
  <div class="cell__body">
    {eyebrow}
    <h3 class="cell__title"><a href="article.html">{esc(p["title"])}</a></h3>
    <p class="cell__guest">{icon("mic", 16)}{esc(p["guest"])}, {esc(p["role"])}</p>
    {meta(p)}
  </div>
</article>"""
    media = ""
    if p["photos"]:
        ph = p["photos"][0]
        kind = "poster" if p["poster"] else "portrait" if ph["portrait"] else "photo"
        media = (f'<div class="cell__media cell__media--{kind}">'
                 f'{img(ph, 720 if span > 4 else 480, "(min-width: 900px) 33vw, 100vw", p["title"])}</div>')
    else:
        cls += " cell--text"
    return f"""<article class="{cls}" data-cat="{p["cat"]}">
  {media}
  <div class="cell__body">
    {eyebrow}
    <h3 class="cell__title"><a href="article.html">{esc(p["title"])}</a></h3>
    <p class="cell__excerpt">{esc(p["excerpt"])}</p>
    {meta(p)}
  </div>
</article>"""


def pager():
    return f"""<nav class="pager" aria-label="Страницы">
  <span class="pager__step" aria-disabled="true">{icon("arrow-left", 16)}Новее</span>
  <ol>
    <li><a href="#" aria-current="page">01</a></li>
    <li><a href="#">02</a></li>
    <li><a href="#">03</a></li>
    <li aria-hidden="true">…</li>
    <li><a href="#">{PAGES}</a></li>
  </ol>
  <a class="pager__step" href="#">Раньше{icon("arrow-right", 16)}</a>
</nav>"""


def home():
    lead, bday = POSTS[LEAD], POSTS[BIRTHDAY]
    queue = "".join(
        f'<li><a href="article.html"><time datetime="{POSTS[i]["iso"]}">{POSTS[i]["stamp"]}</time>'
        f'<span class="queue__title">{esc(POSTS[i]["title"])}</span>'
        f'<span class="queue__views">{icon("eye", 14)}{POSTS[i]["views_fmt"]}</span></a></li>' for i in BRIEFS)
    afisha = "".join(
        f'<li><a href="article.html">{img(POSTS[i]["photos"][0], 360, "200px", POSTS[i]["title"])}'
        f'<span>{esc(POSTS[i]["title"])}</span></a></li>' for i in AFISHA)
    stats = "".join(f"<div><dt>{label}</dt><dd>{value}</dd></div>" for value, label in STATS)
    tabs = f'<a href="index.html" data-filter="all" aria-current="true">Все<sup>{TOTAL}</sup></a>' + "".join(
        f'<a href="?category={slug}" data-filter="{slug}">{name}<sup>{CAT_COUNT[slug]}</sup></a>'
        for slug, name in CATEGORIES)
    tags = "".join(f'<li><a href="?tag={esc(t)}">#{esc(t)}</a></li>' for t, _ in TAGS)
    feed = "\n".join(cell(POSTS[i], span) for i, span in zip(FEED, SPANS))
    first, rest = POSTS[PODCASTS[0]], [POSTS[i] for i in PODCASTS[1:]]
    voices = "".join(
        f'<li><a href="article.html"><q>{esc(p["quote"])}</q>'
        f'<span>{esc(p["guest"])}, {esc(p["role"])}</span></a></li>' for p in rest)
    episodes = "".join(
        f'<tr><td class="grid-table__date"><time datetime="{POSTS[i]["iso"]}">{POSTS[i]["stamp"]}</time></td>'
        f'<th scope="row"><a href="article.html">{esc(POSTS[i]["title"])}</a></th>'
        f'<td class="grid-table__num">{POSTS[i]["views_fmt"]}</td></tr>' for i in EPISODES)
    top = POSTS[POPULAR[0]]["views"]
    popular = "".join(
        f'<li><a href="article.html">{esc(POSTS[i]["title"])}</a>'
        f'<span class="rank__bar"><span style="width:{POSTS[i]["views"] / top * 100:.0f}%"></span></span>'
        f'<span class="rank__num">{POSTS[i]["views_fmt"]}</span></li>' for i in POPULAR)

    return head("Седьмой поток — школьный медиацентр Лицея №7",
                "Новости, выпуски и подкасты школьного медиацентра Лицея №7 в Рубцовске",
                FONTS) + header() + f"""
<main id="main">
  <section class="hero wrap" aria-label="Главное">
    <figure class="frame hero__frame">
      {img(lead["photos"][0], 1080, "(min-width: 1000px) 58vw, 100vw", lead["title"], lazy=False)}
      <figcaption class="frame__tc">{lead["stamp"]} {lead["time"]}</figcaption>
    </figure>
    <div class="hero__text">
      <p class="eyebrow"><a href="index.html">{lead["cat_name"]}</a><time datetime="{lead["iso"]}">{lead["date"]}</time></p>
      <h1 class="hero__title"><a href="article.html">{esc(lead["title"])}</a></h1>
      <p class="hero__lede">{esc(lead["blocks"][0][1])}</p>
      <div class="hero__actions">
        <a class="btn btn--accent" href="article.html">Читать{icon("arrow-right", 16)}</a>
        {meta(lead)}
      </div>
    </div>
  </section>

  <section class="wrap now">
    <div aria-labelledby="queue">
      <h2 id="queue" class="label-title">Свежее</h2>
      <ol class="queue">{queue}</ol>
    </div>
    <div aria-labelledby="afisha">
      <h2 id="afisha" class="label-title">Афиша</h2>
      <ul class="afisha">{afisha}</ul>
    </div>
  </section>

  <section class="numbers" aria-labelledby="numbers">
    <div class="wrap numbers__grid">
      <div class="numbers__lead">
        <p class="eyebrow">{bday["cat_name"]}<time datetime="{bday["iso"]}">{bday["date"]}</time></p>
        <h2 id="numbers" class="numbers__title"><a href="article.html">{esc(bday["title"])}</a></h2>
      </div>
      <dl class="numbers__stats">{stats}</dl>
    </div>
  </section>

  <section class="feed wrap" aria-labelledby="feed">
    <header class="feed__head">
      <h2 id="feed" class="section-title">Все материалы</h2>
      <form class="search" id="search" role="search" action="index.html">
        <label class="sr" for="q">Поиск по материалам</label>
        {icon("search", 16)}
        <input id="q" name="q" type="search" placeholder="Поиск по материалам" autocomplete="off">
        <button type="submit" class="btn">Найти</button>
      </form>
    </header>
    <nav class="tabs" aria-label="Фильтр по рубрикам">{tabs}</nav>
    <ul class="tags" aria-label="Темы">{tags}</ul>
    <div class="grid" data-feed>
{feed}
    </div>
    <p class="feed__empty" data-empty hidden>В этой рубрике пока нет материалов на первой странице</p>
    {pager()}
  </section>

  <section class="voices" aria-labelledby="voices">
    <div class="wrap voices__grid">
      <div>
        <h2 id="voices" class="label-title">Подкасты</h2>
        <blockquote>
          <p><a href="article.html">{esc(first["quote"])}</a></p>
          <footer>{icon("mic", 16)}{esc(first["guest"])}, {esc(first["role"])}</footer>
        </blockquote>
      </div>
      <ul class="voices__list">{voices}</ul>
    </div>
  </section>

  <section class="wrap tail">
    <div aria-labelledby="episodes">
      <h2 id="episodes" class="section-title">Сетка выпусков</h2>
      <table class="grid-table">
        <thead><tr><th scope="col">Дата</th><th scope="col">Выпуск</th><th scope="col" class="grid-table__num">Просмотры</th></tr></thead>
        <tbody>{episodes}</tbody>
      </table>
      <a class="more" href="index.html">Все выпуски{icon("arrow-right", 16)}</a>
    </div>
    <div aria-labelledby="popular">
      <h2 id="popular" class="section-title">Смотрят чаще всего</h2>
      <ol class="rank">{popular}</ol>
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
    related = "\n".join(cell(POSTS[i], 4) for i in RELATED)
    blocks = body_html(p, results)

    return head(p["title"] + " — Седьмой поток", p["excerpt"], FONTS) + header() + f"""
<main id="main">
  <article class="piece wrap">
    <header class="piece__head">
      <nav class="crumbs" aria-label="Навигация"><a href="index.html">Главная</a><a href="index.html">{p["cat_name"]}</a></nav>
      <h1 class="piece__title">{esc(p["title"])}</h1>
    </header>
    <aside class="piece__rail">
      <dl class="byline">
        <div><dt>Автор</dt><dd>{AUTHOR}</dd></div>
        <div><dt>Опубликовано</dt><dd><time datetime="{p["iso"]}">{p["date"]}, {p["time"]}</time></dd></div>
        <div><dt>Чтение</dt><dd>{p["minutes"]} мин</dd></div>
        <div><dt>Просмотры</dt><dd>{p["views_fmt"]}</dd></div>
      </dl>
      <div class="actions">
        <button type="button" class="btn" data-like aria-pressed="false">{icon("heart", 16)}Нравится <span data-like-count>{p["likes"]}</span></button>
        <button type="button" class="btn">{icon("share", 16)}Поделиться</button>
      </div>
    </aside>
    <div class="piece__main">
      <figure class="frame piece__cover">
        {img(cover, 1280, "(min-width: 1100px) 900px, 100vw", p["title"], lazy=False)}
        <figcaption class="frame__tc">{p["stamp"]} {p["time"]}</figcaption>
      </figure>
      <p class="piece__caption">Избирательный участок в актовом зале лицея. Фото: {AUTHOR}</p>
      <div class="prose">
{blocks}
      </div>
      <div class="piece__gallery">{gallery}</div>
      <ul class="tags">{tags}</ul>

      <section class="comments" aria-labelledby="comments">
        <h2 id="comments" class="section-title">Комментарии <span>{len(COMMENTS):02d}</span></h2>
        <ol class="comments__list">{comments}</ol>
        <form class="comments__form" action="#">
          <label for="comment">Ваш комментарий</label>
          <textarea id="comment" name="comment" rows="4" required></textarea>
          <p class="hint">Комментировать могут зарегистрированные читатели</p>
          <button type="submit" class="btn btn--accent">{icon("send", 16)}Отправить</button>
        </form>
      </section>
    </div>
  </article>

  <section class="feed wrap" aria-labelledby="related">
    <h2 id="related" class="section-title">Ещё по теме</h2>
    <div class="grid grid--related">
{related}
    </div>
  </section>
</main>
""" + footer()
