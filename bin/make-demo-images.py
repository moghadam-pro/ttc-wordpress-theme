#!/usr/bin/env python3
"""Generate the demo images of the TTC theme (flat illustrations, brand colours).

Usage: python3 bin/make-demo-images.py <figtree.ttf> <estedad.ttf>
Fonts: convert ttc/assets/fonts/*.woff2 to TTF first (fontTools).
Output: ttc/assets/demo/images/*.jpg
"""
import json, math, os, random, sys
from PIL import Image, ImageDraw, ImageFont

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
OUT = os.path.join(ROOT, 'ttc', 'assets', 'demo', 'images')
DATA = json.load(open(os.path.join(ROOT, 'ttc', 'assets', 'demo', 'demo.json'), encoding='utf-8'))
FIG, EST = sys.argv[1], sys.argv[2]
os.makedirs(OUT, exist_ok=True)

MUSTARD = (230, 190, 31); MUSTARD_L = (253, 248, 230); INK = (30, 30, 30); GRAPH = (98, 97, 97)
TEAL = (31, 111, 120); CORAL = (226, 101, 74); VIOLET = (107, 79, 187); GREEN = (37, 164, 90); WHITE = (255, 255, 255)
SKIN = [(242, 201, 166), (217, 162, 126), (232, 185, 150), (198, 140, 105)]


def font(path, size, weight=700):
    f = ImageFont.truetype(path, size, layout_engine=ImageFont.Layout.RAQM)
    try:
        f.set_variation_by_axes([weight])
    except Exception:
        pass
    return f


def fa_text(d, xy, text, size, fill, weight=800, anchor='ra'):
    d.text(xy, text, font=font(EST, size, weight), fill=fill, anchor=anchor, direction='rtl', language='fa')


def en_text(d, xy, text, size, fill, weight=800, anchor='la'):
    d.text(xy, text, font=font(FIG, size, weight), fill=fill, anchor=anchor)


def wrap(text, fnt, width, d, rtl=False):
    words, lines, cur = text.split(), [], ''
    for w in words:
        t = (cur + ' ' + w).strip()
        kw = dict(direction='rtl', language='fa') if rtl else {}
        if d.textlength(t, font=fnt, **kw) <= width:
            cur = t
        else:
            lines.append(cur); cur = w
    if cur:
        lines.append(cur)
    return lines


def save(img, name, q=82):
    img.convert('RGB').save(os.path.join(OUT, name), 'JPEG', quality=q, optimize=True, progressive=True)
    print('wrote', name)


def blobs(d, w, h, colors, seed, n=6):
    rnd = random.Random(seed)
    for i in range(n):
        r = rnd.randint(int(min(w, h) * .08), int(min(w, h) * .28))
        x, y = rnd.randint(-r, w), rnd.randint(-r, h)
        d.ellipse([x, y, x + r * 2, y + r * 2], fill=colors[i % len(colors)])


# ---------- Teachers ----------
def person(img, cx, top, scale, skin, hair, shirt, style):
    d = ImageDraw.Draw(img)
    s = scale
    # body
    d.rounded_rectangle([cx - 190 * s, top + 330 * s, cx + 190 * s, top + 720 * s], radius=int(150 * s), fill=shirt)
    d.rectangle([cx - 45 * s, top + 250 * s, cx + 45 * s, top + 350 * s], fill=skin)
    if style == 'scarf':
        d.ellipse([cx - 150 * s, top + 20 * s, cx + 150 * s, top + 360 * s], fill=hair)
        d.polygon([(cx - 150 * s, top + 200 * s), (cx + 150 * s, top + 200 * s), (cx + 110 * s, top + 420 * s), (cx - 110 * s, top + 420 * s)], fill=hair)
        d.ellipse([cx - 95 * s, top + 90 * s, cx + 95 * s, top + 300 * s], fill=skin)
    else:
        d.ellipse([cx - 110 * s, top + 60 * s, cx + 110 * s, top + 300 * s], fill=skin)
        if style == 'long':
            d.ellipse([cx - 125 * s, top + 40 * s, cx + 125 * s, top + 200 * s], fill=hair)
            d.rectangle([cx - 125 * s, top + 120 * s, cx - 85 * s, top + 360 * s], fill=hair)
            d.rectangle([cx + 85 * s, top + 120 * s, cx + 125 * s, top + 360 * s], fill=hair)
        else:
            d.chord([cx - 115 * s, top + 45 * s, cx + 115 * s, top + 230 * s], 180, 360, fill=hair)
            d.rectangle([cx - 115 * s, top + 130 * s, cx - 95 * s, top + 190 * s], fill=hair)
            d.rectangle([cx + 95 * s, top + 130 * s, cx + 115 * s, top + 190 * s], fill=hair)
    # face
    for ex in (-40, 40):
        d.ellipse([cx + (ex - 9) * s, top + 175 * s, cx + (ex + 9) * s, top + 193 * s], fill=INK)
    d.arc([cx - 40 * s, top + 195 * s, cx + 40 * s, top + 250 * s], 20, 160, fill=INK, width=int(6 * s))
    # book
    d.rounded_rectangle([cx + 40 * s, top + 470 * s, cx + 200 * s, top + 600 * s], radius=int(10 * s), fill=MUSTARD)
    d.rectangle([cx + 55 * s, top + 490 * s, cx + 185 * s, top + 500 * s], fill=INK)


teacher_styles = [
    ('teacher-1.jpg', MUSTARD_L, [MUSTARD, (247, 222, 128)], SKIN[0], (60, 45, 40), TEAL, 'scarf'),
    ('teacher-2.jpg', (234, 244, 245), [TEAL, (120, 180, 186)], SKIN[2], (110, 60, 70), CORAL, 'scarf'),
    ('teacher-3.jpg', (240, 236, 250), [VIOLET, (176, 160, 225)], SKIN[1], (40, 30, 25), INK, 'short'),
    ('teacher-4.jpg', (252, 236, 231), [CORAL, (244, 170, 150)], SKIN[3], (30, 25, 25), VIOLET, 'long'),
]
for i, (name, bg, cols, skin, hair, shirt, style) in enumerate(teacher_styles):
    img = Image.new('RGB', (640, 800), bg)
    d = ImageDraw.Draw(img)
    blobs(d, 640, 800, cols, i + 1, 5)
    d.ellipse([90, 130, 550, 590], fill=WHITE)
    person(img, 320, 150, 0.9, skin, hair, shirt, style)
    save(img, name)

# ---------- Courses ----------
course_cols = {'general': (TEAL, (234, 244, 245)), 'school': (INK, MUSTARD_L)}
for c in DATA['courses']:
    lvl = c['level']
    group = 'general' if lvl in ('a1', 'a2', 'b1', 'b2') else 'school'
    main, light = course_cols[group]
    img = Image.new('RGB', (1200, 750), light)
    d = ImageDraw.Draw(img)
    blobs(d, 1200, 750, [MUSTARD, (247, 222, 128), WHITE], hash(lvl) % 100, 5)
    d.rounded_rectangle([60, 60, 760, 690], radius=40, fill=main)
    label = lvl.upper() if group == 'general' else 'Grade ' + lvl.split('-')[1]
    en_text(d, (110, 110), 'General English' if group == 'general' else 'School English', 46, MUSTARD if group == 'school' else WHITE, 700)
    en_text(d, (104, 200), label, 190 if group == 'general' else 150, WHITE, 900)
    parts = 'Speaking · Writing' if group == 'general' else 'Foundation · Booster · Exam'
    en_text(d, (110, 560), parts, 40, (255, 255, 255), 600)
    d.rounded_rectangle([110, 625, 300, 640], radius=8, fill=MUSTARD)
    # book stack
    x0 = 830
    for j, col in enumerate([CORAL, MUSTARD, TEAL, VIOLET]):
        y = 560 - j * 80
        d.rounded_rectangle([x0 - (j % 2) * 20, y, x0 + 280 - (j % 2) * 20, y + 70], radius=10, fill=col)
        d.rectangle([x0 + 20 - (j % 2) * 20, y + 28, x0 + 140 - (j % 2) * 20, y + 40], fill=WHITE)
    d.ellipse([930, 140, 1090, 300], fill=WHITE)
    en_text(d, (1010, 220), 'ABC' if group == 'general' else 'A+', 56, main, 900, 'mm')
    save(img, c['image'])

# ---------- Article covers ----------
cover_cols = [(VIOLET, (240, 236, 250)), (TEAL, (234, 244, 245)), (CORAL, (252, 236, 231))]
for i, p in enumerate([p for p in DATA['posts'] if p['type'] == 'short-article']):
    main, light = cover_cols[i % 3]
    for lang in ('en', 'fa'):
        img = Image.new('RGB', (1200, 750), light)
        d = ImageDraw.Draw(img)
        blobs(d, 1200, 750, [main, MUSTARD, WHITE], i * 7 + (lang == 'fa'), 6)
        d.rounded_rectangle([80, 140, 1120, 610], radius=36, fill=WHITE)
        title = p[lang]['title']
        if lang == 'en':
            f = font(FIG, 76, 900)
            lines = wrap(title, f, 900, d)
            y = 375 - len(lines) * 48
            for ln in lines:
                d.text((140, y), ln, font=f, fill=INK); y += 96
            d.rounded_rectangle([140, y + 20, 300, y + 34], radius=7, fill=MUSTARD)
            en_text(d, (140, 200), 'TTC · LEARNING TIPS', 30, main, 800)
        else:
            f = font(EST, 70, 900)
            lines = wrap(title, f, 900, d, True)
            y = 380 - len(lines) * 55
            for ln in lines:
                d.text((1060, y), ln, font=f, fill=INK, anchor='ra', direction='rtl', language='fa'); y += 110
            d.rounded_rectangle([900, y + 20, 1060, y + 34], radius=7, fill=MUSTARD)
            fa_text(d, (1060, 190), 'TTC · نکته‌های یادگیری', 32, main, 800)
        save(img, p['image'] if lang == 'en' else p['image_fa'])

# ---------- Infographics ----------
info = {
    'tenses': {
        'en': ('English Grammar Made Easy', 'The 3 Basic Tenses', [('PAST', 'I watched a film yesterday.'), ('PRESENT', 'I watch films every weekend.'), ('FUTURE', 'I will watch a film tomorrow.')]),
        'fa': ('گرامر انگلیسی به زبان ساده', 'سه زمان اصلی', [('گذشته', 'I watched a film yesterday.'), ('حال', 'I watch films every weekend.'), ('آینده', 'I will watch a film tomorrow.')]),
    },
    'tips': {
        'en': ('Tips for Better Learning', 'Practise · Learn · Improve', [('1', 'Study 15 minutes every day'), ('2', 'Learn words in sentences'), ('3', 'Speak from day one'), ('4', 'Read & listen for fun'), ('5', 'Review every week'), ('6', 'Learn with friends')]),
        'fa': ('نکته‌هایی برای یادگیری بهتر', 'تمرین · یادگیری · پیشرفت', [('۱', 'هر روز ۱۵ دقیقه مطالعه کن'), ('۲', 'واژه‌ها را در جمله یاد بگیر'), ('۳', 'از روز اول صحبت کن'), ('۴', 'برای لذت بخوان و گوش کن'), ('۵', 'هر هفته مرور کن'), ('۶', 'با دوستانت یاد بگیر')]),
    },
    'verbs': {
        'en': ('Action Words', '12 Everyday Verbs', [('go', 'come'), ('eat', 'drink'), ('read', 'write'), ('speak', 'listen'), ('buy', 'sell'), ('open', 'close')]),
        'fa': ('Action Words', '۱۲ فعل پرکاربرد', [('go', 'come'), ('eat', 'drink'), ('read', 'write'), ('speak', 'listen'), ('buy', 'sell'), ('open', 'close')]),
    },
}
for p in [p for p in DATA['posts'] if p['type'] == 'infographic']:
    for lang in ('en', 'fa'):
        title, sub, items = info[p['key']][lang]
        rtl = lang == 'fa'
        img = Image.new('RGB', (1080, 1350), MUSTARD_L)
        d = ImageDraw.Draw(img)
        d.rectangle([0, 0, 1080, 330], fill=INK)
        blobs(d, 1080, 330, [(50, 50, 50)], 3, 3)
        if rtl and p['key'] != 'verbs':
            fa_text(d, (1000, 80), title, 64, MUSTARD, 900)
        else:
            en_text(d, (1000 if rtl else 80, 80), title, 72, MUSTARD, 900, 'ra' if rtl else 'la')
        if rtl:
            fa_text(d, (1000, 190), sub, 50, WHITE, 700)
        else:
            en_text(d, (80, 190), sub, 50, WHITE, 700)
        cols = [TEAL, CORAL, VIOLET, GREEN, MUSTARD, INK]
        if p['key'] == 'tenses':
            for j, (k, v) in enumerate(items):
                y = 400 + j * 290
                d.rounded_rectangle([80, y, 1000, y + 250], radius=30, fill=WHITE)
                d.rounded_rectangle([80, y, 1000, y + 70], radius=30, fill=cols[j])
                d.rectangle([80, y + 40, 1000, y + 70], fill=cols[j])
                if rtl:
                    fa_text(d, (960, y + 6), k, 40, WHITE, 800)
                else:
                    en_text(d, (120, y + 12), k, 40, WHITE, 800)
                en_text(d, (540, y + 160), v, 44, INK, 700, 'mm')
        elif p['key'] == 'tips':
            for j, (k, v) in enumerate(items):
                y = 390 + j * 152
                d.rounded_rectangle([80, y, 1000, y + 128], radius=26, fill=WHITE)
                cx = 930 if rtl else 150
                d.ellipse([cx - 44, y + 20, cx + 44, y + 108], fill=cols[j % len(cols)])
                if rtl:
                    fa_text(d, (cx, y + 64), k, 44, WHITE, 900, 'mm')
                    fa_text(d, (850, y + 64), v, 40, INK, 700, 'rm')
                else:
                    en_text(d, (cx, y + 64), k, 44, WHITE, 900, 'mm')
                    en_text(d, (230, y + 64), v, 40, INK, 700, 'lm')
        else:
            for j, (a, b) in enumerate(items):
                y = 400 + j * 150
                for k2, word in enumerate((a, b)):
                    x = 80 + k2 * 470
                    d.rounded_rectangle([x, y, x + 450, y + 125], radius=26, fill=WHITE)
                    d.rounded_rectangle([x, y, x + 24, y + 125], radius=12, fill=cols[(j * 2 + k2) % len(cols)])
                    en_text(d, (x + 245, y + 62), word, 56, INK, 800, 'mm')
        en_text(d, (540, 1300), 'TTC · The Teachers Club', 30, GRAPH, 700, 'mm')
        save(img, p['image'] if lang == 'en' else p['image_fa'])

# ---------- Products ----------
prod_titles = {
    'notes-g10': ('Grammar Notes', 'Grade 10', TEAL, 'PDF'),
    'notes-a1': ('Vocabulary Pack', 'A1', VIOLET, 'PDF'),
    'booklet-action': ('Action Words', 'Booklet', CORAL, 'PRINT'),
    'booklet-g12': ('Final Exam', 'Grade 12', INK, 'PRINT'),
}
for p in DATA['products']:
    t1, t2, col, tag = prod_titles[p['key']]
    img = Image.new('RGB', (900, 900), MUSTARD_L)
    d = ImageDraw.Draw(img)
    blobs(d, 900, 900, [(247, 222, 128), WHITE], len(t1), 4)
    d.rounded_rectangle([250, 120, 690, 780], radius=24, fill=(0, 0, 0, 40))
    d.rounded_rectangle([230, 100, 670, 760], radius=24, fill=col)
    d.rectangle([230, 100, 262, 760], fill=(0, 0, 0))
    en_text(d, (290, 160), 'TTC', 54, MUSTARD, 900)
    f = font(FIG, 62, 900)
    yy = 330
    for ln in wrap(t1, f, 340, d):
        d.text((290, yy), ln, font=f, fill=WHITE); yy += 74
    en_text(d, (290, yy + 20), t2, 46, MUSTARD, 800)
    d.rounded_rectangle([290, 680, 290 + 40 + len(tag) * 26, 728], radius=24, fill=MUSTARD)
    en_text(d, (310, 686), tag, 30, INK, 900)
    save(img, p['image'])

# ---------- Hero & community ----------
img = Image.new('RGB', (1200, 1000), TEAL)
d = ImageDraw.Draw(img)
blobs(d, 1200, 1000, [(42, 133, 144), (24, 90, 98)], 11, 6)
d.rounded_rectangle([110, 130, 700, 520], radius=28, fill=WHITE)
en_text(d, (170, 190), 'Hello!', 96, INK, 900)
en_text(d, (170, 320), 'Learn · Teach · Grow', 52, GRAPH, 700)
d.rounded_rectangle([170, 410, 470, 430], radius=10, fill=MUSTARD)
d.rounded_rectangle([170, 455, 600, 475], radius=10, fill=(232, 230, 224))
person(img, 880, 260, 1.05, SKIN[0], (60, 45, 40), MUSTARD, 'scarf')
for j, col in enumerate([MUSTARD, CORAL, WHITE]):
    d.rounded_rectangle([110 + j * 20, 860 - j * 70, 560 + j * 20, 920 - j * 70], radius=12, fill=col)
save(img, 'hero.jpg')

img = Image.new('RGB', (960, 640), INK)
d = ImageDraw.Draw(img)
d.ellipse([200, 60, 760, 620], fill=(43, 43, 43))
person(img, 300, 170, 0.62, SKIN[1], (40, 30, 25), TEAL, 'short')
person(img, 660, 170, 0.62, SKIN[3], (30, 25, 25), CORAL, 'long')
person(img, 480, 120, 0.72, SKIN[0], (60, 45, 40), MUSTARD, 'scarf')
save(img, 'community.jpg')
