"""Website design directions book (5 homepage mock-ups) -> branding/brand-kit/Bin_Shafi_Website_Design_Directions.html
Then print to PDF with Chrome headless (see HANDOVER / brand-kit-deliverables memory). Uses real product images."""
import os
ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
OUT = os.path.join(ROOT, "branding", "brand-kit")
W = "../web/"
PRODUCTS = [("Zevaro", "zevaro", "Woody Amber"), ("Velora", "velora", "Floral"), ("Silver Edge", "silver-edge", "Fresh Aromatic"),
            ("Black Monarch", "black-monarch", "Oud & Leather"), ("Noble Empire", "noble-empire", "Oud & Rose")]
from PIL import Image
IMG = os.path.join(OUT, "img"); os.makedirs(IMG, exist_ok=True)
def _small(src, name, h):
    dst = os.path.join(IMG, name)
    im = Image.open(os.path.join(ROOT, "branding", "web", src)); im.thumbnail((h * 2, h))
    if name.endswith(".png"): im.save(dst, optimize=True)
    else: im.convert("RGB").save(dst, quality=82)
    return "img/" + name
for _n, _s, _f in PRODUCTS:
    _small(f"backgrounds/{_s}/{_s}-cutout.png", f"{_s}.png", 560)
_small("scenes/banner-collection.jpg", "banner.jpg", 700)
cut = lambda s: f"img/{s}.png"
bg = lambda s, k: f"img/{s}.png"

DESIGNS = [
    dict(n="01", name="Luxury Champagne", mood="Ivory, beige, champagne gold and an elegant serif.", font=("Cormorant Garamond", "Manrope"),
         pal=[("#f3ead9", "Champagne ivory"), ("#e4d3b5", "Sand"), ("#c9a14a", "Gold"), ("#2a2218", "Espresso")],
         best="Gift buyers, women's and floral fragrances, a soft and welcoming first impression.",
         note="Warm and bright — the black bottle becomes the one dark, striking object on the page.",
         page="#f3ead9", ink="#2a2218", accent="#b48a34", card="#fbf6ec", heroimg=("velora", "ivory-studio", "sand-dune"),
         head="Essence of <i>Every Moment</i>", sub="Five signature 30 ml eau de parfums, crafted in black and gold.", kicker="SCENT IS MEMORY",
         herobg="background:radial-gradient(80% 90% at 50% 40%,#fffaf0,#e4d3b5)", cardbg="background:linear-gradient(#f4ead6,#e9d9bb)", layout="split", dark=False, font_h="'Cormorant Garamond'", radius=18),
    dict(n="02", name="Dark Luxury", mood="Black, gold, dramatic lighting and premium product imagery.", font=("Cormorant Garamond", "Manrope"),
         pal=[("#0b0a09", "Onyx"), ("#1c1812", "Charcoal"), ("#c9a14a", "Gold"), ("#ecd08c", "Champagne")],
         best="Oud, leather and woody scents; men's audience; the closest match to the existing box and crest.",
         note="Highest drama and best fit with the current packaging. Needs good photography on every page.",
         page="#0b0a09", ink="#ebe5d8", accent="#d8b462", card="#15120e", heroimg=("black-monarch", "black-marble", "charcoal-spot"),
         head="The Crown of <i>Fragrance</i>", sub="Oud, amber and leather — bottled for those who lead.", kicker="BIN SHAFI PERFUMES",
         herobg="background:radial-gradient(70% 90% at 72% 45%,#3d3120,#14110d 60%,#0b0a09)", cardbg="background:radial-gradient(90% 80% at 50% 40%,#2e271b,#12100d)", layout="center", dark=True, font_h="'Cormorant Garamond'", radius=16),
    dict(n="03", name="Modern Editorial", mood="A magazine-style split layout, fine lines and generous white space.", font=("Cormorant Garamond", "Manrope"),
         pal=[("#fbf7f0", "Paper"), ("#efe2cf", "Linen"), ("#8a6420", "Deep gold"), ("#1b1915", "Ink")],
         best="Story-led brand, journal and notes pages; a refined, fashion-house feel.",
         note="Fewer effects, more typography. Lets the descriptions and scent notes shine.",
         page="#fbf7f0", ink="#1b1915", accent="#8a6420", card="#ffffff", heroimg=("zevaro", "pure-white", "ivory-studio"),
         head="Harnessing the <i>beauty</i> of rare notes", sub="Premium fragrances rooted in tradition, finished with a contemporary edge.", kicker="THE COLLECTION",
         herobg="background:#efe2cf", cardbg="background:linear-gradient(#f6efe3,#ece0cd)", layout="editorial", dark=False, font_h="'Cormorant Garamond'", radius=2),
    dict(n="04", name="Clean Premium", mood="Quiet luxury: soft blush and sand, big calm headline, one hero bottle.", font=("Cormorant Garamond", "Manrope"),
         pal=[("#f1e4dc", "Blush sand"), ("#e2cdbd", "Clay"), ("#a4783b", "Bronze"), ("#2b231c", "Cocoa")],
         best="First-time visitors and mobile shoppers; a calm, modern, trustworthy look.",
         note="Least busy design: lowest risk, easiest to maintain, and fastest to read on a phone.",
         page="#f1e4dc", ink="#2b231c", accent="#a4783b", card="#f9f1ea", heroimg=("silver-edge", "blush-rose", "sand-dune"),
         head="The Art of <i>Quiet Luxury</i>", sub="Timeless fragrances, designed to be felt, never announced.", kicker="BIN SHAFI PARFUMS",
         herobg="background:radial-gradient(70% 90% at 70% 45%,#fbeee8,#e5cfc2)", cardbg="background:linear-gradient(#f3dfd4,#e8cfc0)", layout="right", dark=False, font_h="'Cormorant Garamond'", radius=26),
    dict(n="05", name="Royal Emerald", mood="Deep emerald and gold with Islamic geometric detail.", font=("Cormorant Garamond", "Manrope"),
         pal=[("#0e3b30", "Emerald"), ("#082a22", "Deep emerald"), ("#d8b462", "Gold"), ("#f3e9d3", "Cream")],
         best="Eid / Ramadan, wedding and gift campaigns; stands apart from other black-and-gold stores.",
         note="Most distinctive. Use as the seasonal theme or as the main look if the client wants to stand out.",
         page="#0e3b30", ink="#f3e9d3", accent="#d8b462", card="#0b3026", heroimg=("noble-empire", "midnight-emerald", "midnight-emerald"),
         head="Crafted for <i>Every Occasion</i>", sub="From Eid mornings to wedding nights — a fragrance with presence.", kicker="EID & GIFTING EDIT",
         herobg="background:radial-gradient(70% 90% at 72% 45%,#17694f,#0a3328 65%,#082a22)", cardbg="background:radial-gradient(90% 80% at 50% 40%,#146048,#0a3228)", layout="center", dark=True, font_h="'Cormorant Garamond'", radius=14, pattern=True),
]

DESIGNS2 = [
    dict(n="06", name="Rose Blush", mood="Soft pink, cream and rose gold: romantic and feminine.", font=("Cormorant Garamond", "Manrope"),
         pal=[("#f8e6e4", "Blush"), ("#ecc9c6", "Rose"), ("#b9825a", "Rose gold"), ("#3a2623", "Plum brown")],
         best="Velora and floral fragrances, women shoppers, Valentine and wedding gifting.",
         note="Gentle and inviting; the black bottle pops strongly against the pink.",
         page="#f8e6e4", ink="#3a2623", accent="#b9825a", card="#fdf3f1", heroimg=("velora", "", ""),
         head="Bloom in <i>Every Season</i>", sub="Floral, warm and unforgettable — in a bottle made to be gifted.", kicker="THE ROSE EDIT",
         herobg="background:radial-gradient(75% 90% at 70% 45%,#fff3f0,#efcdc9)", cardbg="background:linear-gradient(#fbe9e6,#efcfca)",
         layout="split", dark=False, font_h="'Cormorant Garamond'", radius=24),
    dict(n="07", name="Midnight Silver", mood="Deep navy and cool silver with a modern, fresh edge.", font=("Cormorant Garamond", "Manrope"),
         pal=[("#0d1626", "Midnight"), ("#1b2a44", "Navy"), ("#c9ced8", "Silver"), ("#d8b462", "Gold accent")],
         best="Silver Edge and fresh aromatic scents, younger men, sports and office wear.",
         note="Cooler and more contemporary than black; gold stays only as a small accent.",
         page="#0d1626", ink="#e6e9f0", accent="#d8b462", card="#121f36", heroimg=("silver-edge", "", ""),
         head="Sharp. Fresh. <i>Unmistakable</i>", sub="Clean aromatic notes with a long, confident trail.", kicker="THE SILVER EDIT",
         herobg="background:radial-gradient(70% 90% at 72% 45%,#2a3d62,#0d1626 70%)", cardbg="background:radial-gradient(90% 80% at 50% 40%,#25375a,#101b30)",
         layout="center", dark=True, font_h="'Cormorant Garamond'", radius=12),
    dict(n="08", name="Marble & Gold", mood="Pale marble, crisp white and bold gold lines: glamorous and bright.", font=("Cormorant Garamond", "Manrope"),
         pal=[("#ffffff", "White"), ("#ebe8e3", "Marble grey"), ("#c9a14a", "Gold"), ("#17140f", "Black")],
         best="Gift sets, the Discovery Set, wedding and corporate gifting.",
         note="Feels like a jewellery boutique; very clean, works well with the gold-framed labels.",
         page="#ffffff", ink="#17140f", accent="#b48a34", card="#f6f4f0", heroimg=("zevaro", "", ""),
         head="Pure Gold, <i>Pure Presence</i>", sub="A discovery set of five testers, boxed like a jewel.", kicker="THE GIFT EDIT",
         herobg="background:radial-gradient(70% 90% at 70% 45%,#ffffff,#e4e0d8)", cardbg="background:linear-gradient(#fbfaf7,#ebe7df)",
         layout="right", dark=False, font_h="'Cormorant Garamond'", radius=6),
    dict(n="09", name="Desert Sand", mood="Warm terracotta, sand and bronze: Arabian oud heritage.", font=("Cormorant Garamond", "Manrope"),
         pal=[("#ead7bb", "Sand"), ("#c58f5c", "Terracotta"), ("#7a4a22", "Bronze"), ("#2c1d12", "Oud brown")],
         best="Noble Empire, Black Monarch and oud scents; heritage and Eid storytelling.",
         note="Earthy and warm; evokes oud and amber without leaving the gold family.",
         page="#ead7bb", ink="#2c1d12", accent="#8a5526", card="#f3e5cd", heroimg=("noble-empire", "", ""),
         head="Born of <i>Sand &amp; Oud</i>", sub="Rich amber, rose and oud from a long tradition of scent.", kicker="THE OUD EDIT",
         herobg="background:radial-gradient(75% 90% at 70% 45%,#f6e6cb,#cf9a66)", cardbg="background:linear-gradient(#f1dfc2,#dcb98b)",
         layout="split", dark=False, font_h="'Cormorant Garamond'", radius=20),
    dict(n="10", name="Bold Monochrome", mood="High-contrast black and white with one gold accent and huge type.", font=("Cormorant Garamond", "Manrope"),
         pal=[("#ffffff", "White"), ("#f0f0ee", "Fog"), ("#000000", "Black"), ("#c9a14a", "Gold accent")],
         best="Social-first brand with a bold, fashion-led voice; fastest to read on phones.",
         note="Most modern and the least decorative: the bottles carry all the colour.",
         page="#ffffff", ink="#000000", accent="#c9a14a", card="#f4f4f2", heroimg=("black-monarch", "", ""),
         head="Own the <i>Room</i>", sub="Five fragrances. 30 ml each. One crown.", kicker="BIN SHAFI",
         herobg="background:#f0f0ee", cardbg="background:#ecece9",
         layout="right", dark=False, font_h="'Cormorant Garamond'", radius=0),
]
VOL = os.environ.get("VOL", "1")
if VOL == "2":
    DESIGNS = DESIGNS2

from urllib.parse import quote
_svg = ("<svg xmlns='http://www.w3.org/2000/svg' width='60' height='60'><g fill='none' stroke='#d8b462' stroke-opacity='.18' stroke-width='1'>"
        "<rect x='12' y='12' width='36' height='36'/><rect x='12' y='12' width='36' height='36' transform='rotate(45 30 30)'/></g></svg>")
PATTERN = "background-image:url(data:image/svg+xml," + quote(_svg) + ");"


def mock(d):
    P, I, A, C, R = d["page"], d["ink"], d["accent"], d["card"], d["radius"]
    b1, b2, b3 = d["heroimg"]
    hero_prod = b1
    dark = d["dark"]
    btn1 = f"background:{I if not dark else A};color:{P if not dark else '#0b0a09'}"
    btn2 = f"border:1px solid {I}55;color:{I}"
    nav = f'''<div style="display:flex;align-items:center;justify-content:space-between;padding:14px 26px;font-size:9px;letter-spacing:.14em;color:{I}">
<b style="font-family:Cinzel;font-size:15px;letter-spacing:.12em">BIN SHAFI</b>
<span style="display:flex;gap:18px;opacity:.8">HOME &nbsp; SHOP &nbsp; DISCOVERY SET &nbsp; ABOUT &nbsp; CONTACT</span><span style="opacity:.8">SEARCH &nbsp; CART (0)</span></div>'''
    ann = f'<div style="background:{A};color:{"#0b0a09" if dark else "#fff"};text-align:center;font-size:8.5px;letter-spacing:.14em;padding:5px">CASH ON DELIVERY · FREE DELIVERY ON BANK TRANSFER · ORDER ON WHATSAPP</div>'
    hfont = d["font_h"]
    h = f'<h2 style="font-family:{hfont};font-weight:400;font-size:{50 if d["layout"] in ("split","editorial") else 42}px;line-height:1.02;color:{I};margin:10px 0">{d["head"]}</h2>'
    kick = f'<div style="font-size:9px;letter-spacing:.24em;color:{A};font-weight:700">{d["kicker"]}</div>'
    sub = f'<p style="font-size:11.5px;line-height:1.6;color:{I};opacity:.75;max-width:230px">{d["sub"]}</p>'
    btns = f'<div style="display:flex;gap:10px;margin-top:16px"><span style="{btn1};padding:10px 20px;border-radius:99px;font-size:10px;font-weight:600">Shop collection →</span><span style="{btn2};padding:10px 20px;border-radius:99px;font-size:10px;font-weight:600">Discovery Set</span></div>'
    if d["layout"] == "split":
        hero = f'''<div style="display:grid;grid-template-columns:1fr 1.05fr;height:318px;align-items:center;padding:0 30px;gap:10px">
<div>{kick}{h}{sub}{btns}</div>
<div style="height:292px;border-radius:{R}px;background:{d["herobg"]};position:relative;overflow:hidden"><img src="{cut(hero_prod)}" style="position:absolute;height:92%;left:50%;top:5%;transform:translateX(-50%);filter:drop-shadow(0 18px 18px rgba(60,40,10,.35))"></div></div>'''
    elif d["layout"] == "right":
        hero = f'''<div style="height:330px;background:{d["herobg"]};position:relative;margin:0 22px;border-radius:{R}px;overflow:hidden">
<div style="position:absolute;left:34px;top:70px;width:330px">{kick}{h}{sub}{btns}</div>
<img src="{cut(hero_prod)}" style="position:absolute;height:88%;right:60px;top:8%;filter:drop-shadow(0 20px 20px rgba(60,40,20,.35))"></div>'''
    elif d["layout"] == "editorial":
        hero = f'''<div style="display:grid;grid-template-columns:1fr 1.1fr;height:330px;border-top:1px solid {I}33;border-bottom:1px solid {I}33;margin:0 26px">
<div style="padding:40px 30px 0 0;border-right:1px solid {I}33">{kick}{h}{sub}<div style="margin-top:14px;font-size:10px;letter-spacing:.14em;color:{A};border-bottom:1px solid {A};display:inline-block;padding-bottom:3px">SHOP THE COLLECTION →</div></div>
<div style="background:url(img/banner.jpg) center/cover"></div></div>'''
    else:  # center
        pat = PATTERN if d.get("pattern") else ""
        hero = f'''<div style="height:330px;background:{d["herobg"]};position:relative;overflow:hidden;margin:0 22px;border-radius:{R}px">
<div style="position:absolute;inset:0;{pat}"></div><div style="position:absolute;inset:0;background:linear-gradient(90deg,{P}ee 0%,{P}99 38%,transparent 62%)"></div>
<div style="position:absolute;left:36px;top:66px;width:320px">{kick}{h}{sub}{btns}</div>
<img src="{cut(hero_prod)}" style="position:absolute;height:90%;right:80px;top:6%;filter:drop-shadow(0 20px 24px rgba(0,0,0,.6))"></div>'''
    cards = ""
    for nm, sl, fam in PRODUCTS:
        cards += f'''<div style="background:{C};border-radius:{max(R-4,2)}px;padding:8px 8px 10px;text-align:center;border:1px solid {I}1a">
<div style="height:104px;border-radius:{max(R-8,2)}px;background:{d["cardbg"]};display:flex;justify-content:center;align-items:flex-end;overflow:hidden"><img src="{cut(sl)}" style="height:100px;margin-bottom:2px"></div>
<div style="font-family:{hfont};font-size:14px;color:{I};margin-top:6px">{nm}</div><div style="font-size:7.5px;letter-spacing:.1em;opacity:.65;color:{I}">{fam.upper()} · 30 ML</div>
<div style="margin-top:5px;font-size:8px;font-weight:700;color:{A}">ADD TO CART</div></div>'''
    strip = f'<div style="padding:14px 26px 0;display:grid;grid-template-columns:repeat(5,1fr);gap:9px">{cards}</div>'
    trust = f'<div style="display:flex;justify-content:space-around;font-size:8px;letter-spacing:.12em;color:{I};opacity:.7;padding:11px 0 0">✦ 100% AUTHENTIC &nbsp;&nbsp; ✦ DELIVERY ACROSS PAKISTAN &nbsp;&nbsp; ✦ EASY WHATSAPP SUPPORT &nbsp;&nbsp; ✦ DISCOVERY SET OF 5 TESTERS</div>'
    return f'''<div style="width:735px;height:626px;border-radius:12px;overflow:hidden;background:{P};{PATTERN if d.get("pattern") else ""}box-shadow:0 18px 40px rgba(0,0,0,.28);border:1px solid #0002">
<div style="height:20px;background:#e6e1d8;display:flex;align-items:center;gap:5px;padding:0 10px"><i style="width:7px;height:7px;border-radius:50%;background:#e0695d"></i><i style="width:7px;height:7px;border-radius:50%;background:#e5b84a"></i><i style="width:7px;height:7px;border-radius:50%;background:#62c175"></i><span style="margin-left:14px;font-size:8px;color:#777;background:#fff;border-radius:6px;padding:1px 40px">binshafiperfumes.com</span></div>
{ann}{nav}{hero}{strip}{trust}</div>'''


CSS = f'''
@font-face{{font-family:"Cinzel";src:url("../fonts/Cinzel.ttf");font-weight:400 900}}
@import url("https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Manrope:wght@400;500;600;700&display=swap");
@page{{size:297mm 210mm;margin:0}}
*{{box-sizing:border-box;margin:0;padding:0}}
html{{-webkit-print-color-adjust:exact;print-color-adjust:exact}}
body{{font-family:Manrope,sans-serif;color:#1b1915;font-size:11px;line-height:1.6}}
.pg{{width:297mm;height:210mm;position:relative;overflow:hidden;page-break-after:always;padding:12mm 12mm 10mm;background:#f7f4ee}}
.pg.dk{{background:#0b0a09;color:#ebe5d8}}
h1,h2,h3{{font-family:"Cormorant Garamond",serif;font-weight:500}}
.ey{{font-size:9px;letter-spacing:.22em;font-weight:700;color:#8a6420;text-transform:uppercase}}
.dk .ey{{color:#c9a14a}}
.side{{position:absolute;right:12mm;top:12mm;bottom:10mm;width:62mm}}
.sw{{display:flex;gap:6px;margin:8px 0}} .sw div{{flex:1}} .sw i{{display:block;height:34px;border-radius:8px;border:1px solid #0003}} .sw span{{font-size:8px;display:block;margin-top:2px;line-height:1.3}}
.ft{{position:absolute;left:12mm;bottom:5mm;font-size:8px;letter-spacing:.14em;text-transform:uppercase;color:#8d8372}}
'''
pages = []
pages.append(f'''<section class="pg dk" style="display:flex;flex-direction:column;justify-content:center;padding-left:24mm">
<div class="ey">Website design directions · Option book{" · Volume 2" if VOL=="2" else ""}</div>
<h1 style="font-size:82px;line-height:1;margin:10px 0;color:#f7f1e4">{"Five more looks<br>for the store" if VOL=="2" else "Five looks for<br>the Bin Shafi store"}</h1>
<p style="max-width:150mm;font-size:14px;color:#b9b0a0">{"Five further homepage mock-ups on the real bottles: rose blush, midnight silver, marble &amp; gold, desert sand and bold monochrome. Mix and match with Volume 1 — for example a dark main site with a campaign theme per fragrance." if VOL=="2" else "Homepage mock-ups using the real bottles and photography, shown in five styles — from soft champagne to dark luxury and royal emerald. Pick one, or mix: for example a dark main site with a seasonal emerald Eid theme."}</p>
<div style="display:flex;gap:6px;margin-top:14mm">{"".join(f'<div style="width:42mm;height:30mm;border-radius:10px;{d["herobg"]};border:1px solid #c9a14a55;position:relative;overflow:hidden"><img src="{cut(d["heroimg"][0])}" style="position:absolute;height:92%;left:50%;top:6%;transform:translateX(-50%)"></div>' for d in DESIGNS)}</div>
<div class="ft" style="color:#7d7364">Bin Shafi Perfumes · Prepared for client review · December 2026</div></section>''')
for d in DESIGNS:
    sw = "".join(f'<div><i style="background:{h}"></i><span>{n}<br>{h.upper()}</span></div>' for h, n in d["pal"])
    pages.append(f'''<section class="pg"><div style="position:absolute;left:12mm;top:12mm">{mock(d)}</div>
<div class="side"><div class="ey">Design {d["n"]}</div><h2 style="font-size:36px;line-height:1.02;margin:4px 0 6px">{d["name"]}</h2>
<p style="font-size:11px;color:#4a443a;font-style:italic">{d["mood"]}</p>
<div class="ey" style="margin-top:14px">Palette</div><div class="sw">{sw}</div>
<div class="ey" style="margin-top:10px">Type</div><p style="font-size:11px;margin-top:2px"><b>Headings</b> {d["font"][0]}<br><b>Body</b> {d["font"][1]}<br><b>Logo</b> Cinzel crest</p>
<div class="ey" style="margin-top:12px">Best for</div><p style="font-size:10.5px;color:#4a443a">{d["best"]}</p>
<div class="ey" style="margin-top:12px">Character</div><p style="font-size:10.5px;color:#4a443a">{d["note"]}</p>
<div style="position:absolute;bottom:0;font-size:8.5px;color:#8d8372;line-height:1.4">Mock-up for discussion. Headline and tagline text is sample copy; products, bottles and photos are the real Bin Shafi assets.</div></div>
<div class="ft">Bin Shafi · Website design directions · {DESIGNS.index(d)+2:02d}</div></section>''')
rows1 = [("01 Luxury Champagne", "Soft, gift-friendly", "★★★", "★★★★", "Low"),
        ("02 Dark Luxury", "Dramatic, matches the box", "★★★★★", "★★★★", "Medium"),
        ("03 Modern Editorial", "Fashion-house, story-led", "★★★", "★★★", "Medium"),
        ("04 Clean Premium", "Calm, modern, mobile-first", "★★★★", "★★★★★", "Low"),
        ("05 Royal Emerald", "Distinct, festive, heritage", "★★★★", "★★★", "Medium")]
rows2 = [("06 Rose Blush", "Romantic, feminine", "★★", "★★★★", "Low"), ("07 Midnight Silver", "Cool, modern, fresh", "★★★", "★★★★", "Medium"),
         ("08 Marble & Gold", "Jewellery-boutique bright", "★★★★", "★★★★", "Low"), ("09 Desert Sand", "Warm, oud heritage", "★★★", "★★★★", "Medium"),
         ("10 Bold Monochrome", "Fashion-led, high contrast", "★★", "★★★★★", "Low")]
rows = rows2 if VOL == "2" else rows1
tb = "".join(f'<tr><td><b>{a}</b></td><td>{b}</td><td>{c}</td><td>{e}</td><td>{f}</td></tr>' for a, b, c, e, f in rows)
REC1 = '<div><h3 style="font-size:24px">Our pick</h3><p style="color:#4a443a;margin-top:4px"><b>02 Dark Luxury</b> as the main site: it matches the black-and-gold box, labels and acrylic stands.</p></div><div><h3 style="font-size:24px">Add-on</h3><p style="color:#4a443a;margin-top:4px"><b>05 Royal Emerald</b> as a seasonal Eid page, or <b>01 Champagne</b> as the light theme.</p></div>'
REC2 = '<div><h3 style="font-size:24px">Closest to the brand</h3><p style="color:#4a443a;margin-top:4px"><b>08 Marble &amp; Gold</b> keeps the gold identity but in a bright, gift-friendly setting; <b>09 Desert Sand</b> suits the oud story.</p></div><div><h3 style="font-size:24px">Use as campaign themes</h3><p style="color:#4a443a;margin-top:4px"><b>06 Rose Blush</b> for Velora / gifting, <b>07 Midnight Silver</b> for Silver Edge, <b>10 Monochrome</b> for social-first launches.</p></div>'
REC = REC2 if VOL == "2" else REC1
pages.append(f'''<section class="pg"><div class="ey">Decision guide</div><h2 style="font-size:46px;margin:4px 0 10px">Side by side &amp; our recommendation</h2>
<table style="width:100%;border-collapse:collapse;font-size:11.5px"><tr style="text-align:left;font-size:9px;letter-spacing:.14em;color:#8a6420;text-transform:uppercase"><th style="padding:6px">Design</th><th>Feeling</th><th>Fit with current box &amp; crest</th><th>Phone-friendliness</th><th>Build effort</th></tr>{tb.replace("<td>","<td style='padding:7px 6px;border-top:1px solid #e0d6c3'>")}</table>
<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12mm;margin-top:10mm">
{REC}
<div><h3 style="font-size:24px">Next steps</h3><p style="color:#4a443a;margin-top:4px">1. Client chooses a direction and logo.<br>2. We apply it to the live theme (colours, fonts, hero, cards).<br>3. Review on phone and desktop, then launch.</p></div></div>
<p style="margin-top:12mm;font-size:10px;color:#8d8372">The current site already has a light and a dark theme; any direction here can be applied without rebuilding products or checkout.</p>
<div class="ft">Bin Shafi · Website design directions · 07</div></section>''')
html = f'<!doctype html><html><head><meta charset="utf-8"><title>Bin Shafi — Website Design Directions</title><style>{CSS}</style></head><body>{"".join(pages)}</body></html>'
open(os.path.join(OUT, "Bin_Shafi_Website_Design_Directions" + ("_Vol2" if VOL == "2" else "") + ".html"), "w", encoding="utf-8").write(html)
print("ok")
