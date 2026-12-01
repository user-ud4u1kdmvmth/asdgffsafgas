"""Turns the raw VK export into clean post records for the static prototypes.

Everything shown in the prototypes comes from data/sedmoy_potok_posts.json:
headlines, body copy, dates, view and like counts, image URLs. The only
editorial touch is CURATED below, which gives the posts used on the pages a
sentence-case headline (the source headlines are mostly upper case with emoji).
"""
import html
import json
import re
from datetime import datetime, timedelta, timezone
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
DATA = ROOT / "data" / "sedmoy_potok_posts.json"
TZ = timezone(timedelta(hours=7))  # Rubtsovsk, Altai Krai

MONTHS = ["января", "февраля", "марта", "апреля", "мая", "июня", "июля",
          "августа", "сентября", "октября", "ноября", "декабря"]

EMOJI = re.compile(
    "[\U0001F000-\U0001FAFF\U000E0020-\U000E007F\u203C\u2049"
    "\u2190-\u21FF\u2300-\u23FF\u2460-\u24FF\u25A0-\u25FF\u2600-\u27BF"
    "\u2900-\u297F\u2B00-\u2BFF\u3030\u303D\u3297\u3299\uFE00-\uFE0F\u200D\u20E3]+"
)
VK_ENTITY = re.compile(r"\[(?:club|id|public)\d+\|([^\]]+)\]")
VK_LINK = re.compile(r"\[(?:#alias)?\|([^|\]]+)\|([^\]]+)\]")
HASHTAG = re.compile(r"#[\w@]+")
BULLET = re.compile(r"^\s*(?:\u2705|\u25AB\uFE0F?|\U0001F539|\u2022)\s*")
NUMBERED = re.compile(r"^\s*\d+\.\s+")
RESULT = re.compile(r"^(.+?)\s+—\s+(\d+)\s?%$")

CATEGORIES = [
    ("news", "Новости"),
    ("episodes", "Выпуски"),
    ("podcasts", "Подкасты"),
    ("afisha", "Афиша"),
    ("sport", "Спорт"),
    ("art", "Творчество"),
    ("memory", "Память"),
    ("team", "Команда"),
]
CAT_NAME = dict(CATEGORIES)

# Posts used on the prototype pages. Titles are the source headlines with
# emoji removed and upper case set to sentence case; nothing is rewritten.
CURATED = {
    1254: dict(title="День матери — праздник тепла и любви", cat="news"),
    1250: dict(title="Лицей №7, внимание: остался всего один день", cat="afisha"),
    1081: dict(title="Сикс севен: розыгрыш на 67 призов", cat="afisha"),
    1047: dict(title="Концерт, розыгрыш и секретный гость", cat="afisha"),
    1016: dict(title="Седьмому потоку — 2 года", cat="team"),
    993: dict(title="Дело Первых", cat="news"),
    987: dict(title="Форум классных руководителей", cat="news"),
    970: dict(title="Наши лицеисты покоряют Барнаул", cat="news"),
    951: dict(title="Продолжаем тур: Форум классных руководителей", cat="news"),
    894: dict(title="Да будет спорт", cat="sport"),
    848: dict(title="«Орлята России» — в гостях у будущих лидеров", cat="news"),
    819: dict(title="Их имена — на стенах родной школы. Их подвиг — в сердцах", cat="memory"),
    776: dict(quote="Флаг тебе в руки, барабан на шею", guest="Елена Григорьевна Зайцева",
              role="учитель математики", cat="podcasts"),
    773: dict(title="Как прошёл День учителя", cat="news"),
    768: dict(title="Уникальный кадр: наши операторы Елена Колесникова и Дмитрий Розинкин "
                    "с легендарным Александром Карелиным", cat="sport"),
    767: dict(title="Эксклюзивный новостной сюжет от Седьмого потока — скоро", cat="sport"),
    761: dict(title="Уют, тепло и командный дух: как встретился Седьмой поток", cat="team"),
    729: dict(quote="Для меня самое главное качество в человеке — это неравнодушие",
              guest="Елена Михайловна Осипова", role="учитель русского языка и литературы",
              cat="podcasts"),
    681: dict(title="Футбольный турнир памяти Б. И. Кармашова", cat="episodes"),
    668: dict(quote="Я вообще боюсь, что мне придется это домой всё к себе перевезти",
              guest="Татьяна Романовна Буховец", role="директор школьного музея",
              cat="podcasts"),
    665: dict(title="День города Рубцовска", cat="episodes"),
    657: dict(title="Выборы председателя Совета старшеклассников — состоялись", cat="news"),
    656: dict(title="Выборы председателя старшеклассников: дебаты позади — время голосовать",
              cat="news"),
    647: dict(title="Наши активисты — лучшие", cat="team"),
    413: dict(quote="Сергей Николаевич, простите меня, пожалуйста!", guest="Сергей Архипов",
              role="выпускник Седьмого лицея, золотой медалист", cat="podcasts"),
    394: dict(quote="Научился ходить один раз — научусь и второй", guest="Андрей Пиминов",
              role="председатель Совета Движения Первых Алтайского края", cat="podcasts"),
    356: dict(quote="Побежала в 3 года и до сих пор не останавливаюсь", guest="Ксения Падалко",
              role="руководитель молодёжного центра «Точка»", cat="podcasts"),
    328: dict(title="Две звезды", cat="episodes"),
    286: dict(title="Подснежник", cat="episodes"),
    282: dict(title="Педагогический лабиринт", cat="episodes"),
    277: dict(title="Закрытие фестиваля искусств", cat="episodes"),
    273: dict(title="Рубцовские чтецы", cat="episodes"),
    269: dict(title="Зарница 2.0", cat="episodes"),
    388: dict(title="Подкаст с Андреем Пиминовым — скоро", cat="podcasts"),
    151: dict(title="Юная художница из лицея №7 представила выставку своих работ", cat="art"),
}
# Covers that are designed posters with their own lettering: never cropped.
POSTERS = {1250, 1081, 1047}


def strip_markup(text):
    """Plain text: no VK entities, hashtags or emoji."""
    text = VK_LINK.sub(r"\1", text)
    text = VK_ENTITY.sub(r"\1", text)
    text = HASHTAG.sub("", text)
    text = EMOJI.sub(" ", text)
    text = re.sub(r"[ \t\u00A0]+", " ", text)
    text = re.sub(r" ([.,!?…:;])", r"\1", text)
    return text.strip()


def sentence_case(text):
    letters = [c for c in text if c.isalpha()]
    if letters and sum(c.isupper() for c in letters) / len(letters) > 0.6:
        text = text.lower()
        text = text[:1].upper() + text[1:]
    return text


def classify(text, tags):
    low = text.lower()
    head = low.split("\n", 1)[0]
    if "подкаст" in head or "подкасты" in tags:
        return "podcasts"
    if "выпуск" in head:
        return "episodes"
    if tags & {"спорт", "футбол", "турнир", "соревнования", "волейбол"} or "турнир" in head:
        return "sport"
    if tags & {"память", "вечныйогонь", "герои"} or "памят" in head:
        return "memory"
    if tags & {"творчество", "рисуемсмосгазом", "искусство", "таланты", "конкурс"}:
        return "art"
    if any(w in head for w in ("приглашаем", "регистрация", "розыгрыш", "скоро", "уже 1")):
        return "afisha"
    if tags & {"команда", "2года", "деньрождения"} or "седьмому потоку" in head:
        return "team"
    return "news"


def parse_photo(url):
    sizes = re.search(r"[?&]as=([^&]+)", url)
    dims = [tuple(map(int, s.split("x"))) for s in sizes.group(1).split(",")] if sizes else []
    w, h = dims[-1] if dims else (1280, 960)
    widths = [d[0] for d in dims]

    def at(target):
        """Same file at the smallest CDN size that covers `target` px."""
        fit = next((x for x in widths if x >= target), w)
        return re.sub(r"cs=\d+x\d+", f"cs={fit}x0", url) if "cs=" in url else url

    srcset = ", ".join(f"{at(x)} {x}w" for x in widths if x >= 360)
    return dict(url=url, w=w, h=h, at=at, srcset=srcset, portrait=h > w * 1.1)


def parse_body(raw, title):
    """Split the post into blocks: p, h2, ul, ol, results."""
    blocks, lines = [], [ln for ln in raw.split("\n") if ln.strip()]
    for n, line in enumerate(lines):
        bullet, numbered = BULLET.match(line), NUMBERED.match(line)
        text = strip_markup(BULLET.sub("", NUMBERED.sub("", line)))
        if n == 0:
            # The headline; some posts continue the lede on the same line.
            rest = text[len(title):].lstrip(" !?.:—") if text.startswith(title) else ""
            if len(rest) > 40:
                blocks.append(("p", rest))
            continue
        if not text:
            continue
        kind = "ul" if bullet else "ol" if numbered else None
        if kind:
            if blocks and blocks[-1][0] == kind:
                blocks[-1][1].append(text)
            else:
                blocks.append((kind, [text]))
        elif len(text) <= 60 and sentence_case(text) != text:
            blocks.append(("h2", sentence_case(text).rstrip("!:")))
        else:
            blocks.append(("p", text))
    for i, (kind, items) in enumerate(blocks):
        if kind == "ul" and sum(bool(RESULT.match(x)) for x in items) >= 3:
            rows = [RESULT.match(x) for x in items]
            blocks[i] = ("results", [(m.group(1), int(m.group(2))) for m in rows if m])
    return blocks


def excerpt(blocks, limit=170):
    text = next((b[1] for b in blocks if b[0] == "p"), "")
    # Summaries are interface text: a closing exclamation mark becomes a full stop.
    text = text[:-1] + "." if text.endswith("!") else text
    if len(text) <= limit:
        return text
    return text[:limit].rsplit(" ", 1)[0].rstrip(",.:;— ") + "…"


def num(n):
    return f"{n:,}".replace(",", "\u00A0")


def load_posts():
    posts = {}
    for raw in json.loads(DATA.read_text(encoding="utf-8")):
        if not raw["text"].strip():
            continue
        cur = CURATED.get(raw["id"], {})
        tags = [t[1:] for t in HASHTAG.findall(raw["text"]) if t.lower() != "#alias"]
        first = strip_markup(raw["text"].strip().split("\n", 1)[0])
        if "quote" in cur:
            title, match = f"«{cur['quote']}»", first
        else:
            title = cur.get("title") or sentence_case(first).rstrip("!")
            match = title
        blocks = parse_body(raw["text"].strip(), match)
        when = datetime.fromisoformat(raw["date"].replace("Z", "+00:00")).astimezone(TZ)
        cat = cur.get("cat") or classify(raw["text"], {t.lower() for t in tags})
        words = len(strip_markup(raw["text"]).split())
        posts[raw["id"]] = dict(
            id=raw["id"], title=title, cat=cat, cat_name=CAT_NAME[cat],
            quote=cur.get("quote"), guest=cur.get("guest"), role=cur.get("role"),
            poster=raw["id"] in POSTERS,
            blocks=blocks, excerpt=excerpt(blocks),
            tags=list(dict.fromkeys(tags)),
            when=when, iso=when.isoformat(timespec="minutes"),
            date=f"{when.day} {MONTHS[when.month - 1]} {when.year}",
            day=f"{when.day} {MONTHS[when.month - 1]}",
            dmy=when.strftime("%d.%m.%Y"), time=when.strftime("%H:%M"),
            views=raw["views"], likes=raw["likes"],
            views_fmt=num(raw["views"]), likes_fmt=num(raw["likes"]),
            photos=[parse_photo(u) for u in raw["photos"]],
            minutes=max(1, round(words / 180)),
        )
    return posts


def esc(text):
    return html.escape(str(text), quote=True)
