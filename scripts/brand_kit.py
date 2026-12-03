"""Builds the Bin Shafi brand kit: 5 logo concepts (SVG) + two client documents (HTML -> PDF).
Run:  python scripts/brand_kit.py   (then scripts/brand_kit_pdf.ps1 or the chrome command in HANDOVER)
Outputs to branding/brand-kit/. Never touches the live site.
"""
import base64, os, re

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
OUT = os.path.join(ROOT, "branding", "brand-kit")
os.makedirs(os.path.join(OUT, "logos"), exist_ok=True)
FONT_B64 = base64.b64encode(open(os.path.join(ROOT, "branding", "fonts", "Cinzel.ttf"), "rb").read()).decode()

GOLD = "#c9a14a"; GOLD_L = "#ecd08c"; GOLD_D = "#8a6420"; INK = "#0b0a09"; CREAM = "#f7f4ee"


def defs(p):
    return f'''<defs>
<linearGradient id="{p}g" x1="0" y1="0" x2="1" y2="1">
<stop offset="0" stop-color="#9a7128"/><stop offset=".3" stop-color="#d8b462"/><stop offset=".5" stop-color="#f3dc9c"/>
<stop offset=".72" stop-color="#c9a14a"/><stop offset="1" stop-color="#9a7128"/></linearGradient></defs>'''


# ---- shared pieces (coordinates are local; wrap in <g transform>) ------------------
def crown(f, w=1.0):
    """Crown ~ 110 wide x 60 high, origin top centre."""
    return f'''<g fill="{f}">
<path d="M-50 44 L-55 12 L-32 30 L-26 8 L-12 28 L0 0 L12 28 L26 8 L32 30 L55 12 L50 44 Z"/>
<circle cx="-55" cy="9" r="3.6"/><circle cx="-26" cy="5" r="3.6"/><circle cx="0" cy="-4" r="4.2"/><circle cx="26" cy="5" r="3.6"/><circle cx="55" cy="9" r="3.6"/>
<rect x="-52" y="47" width="104" height="9" rx="2"/></g>'''


def mono(f, size=100, stroke=None):
    """BS monogram, two overlapped Cinzel capitals."""
    s = f' stroke="{stroke}" stroke-width="1.2"' if stroke else ""
    return f'''<g font-family="Cinzel" font-weight="600" font-size="{size}" fill="{f}"{s} text-anchor="middle">
<text x="{-size*0.18}" y="{size*0.36}">B</text><text x="{size*0.20}" y="{size*0.44}" opacity=".92">S</text></g>'''


def leaf(f, rot, x, y, s=1):
    return f'<path transform="translate({x} {y}) rotate({rot}) scale({s})" fill="{f}" d="M0 0 C14 -10 30 -30 34 -58 C10 -46 -6 -24 0 0 Z"/>'


def diamond(f, x, y, r=7):
    return f'<path fill="{f}" d="M{x} {y-r} L{x+r*.62} {y} L{x} {y+r*1.4} L{x-r*.62} {y} Z"/>'


def word(f, size=46, tracking=6, y=0, weight=700):
    return f'<text x="0" y="{y}" text-anchor="middle" font-family="Cinzel" font-weight="{weight}" font-size="{size}" letter-spacing="{tracking}" fill="{f}">BIN SHAFI</text>'


def sub(f, y, size=15, tracking=11, txt="PERFUMES"):
    return f'<text x="{tracking/2}" y="{y}" text-anchor="middle" font-family="Cinzel" font-weight="500" font-size="{size}" letter-spacing="{tracking}" fill="{f}">{txt}</text>'


# ---- the 5 concepts ----------------------------------------------------------------
def laurel(f, cx, cy, R):
    """Left laurel branch of paired leaves along a circle; mirrored for the right."""
    import math
    out = []
    for k, th in enumerate((104, 122, 140, 158, 176, 194)):
        x = cx + R * math.cos(math.radians(th)); y = cy + R * math.sin(math.radians(th))
        sc = 1.0 - k * 0.04
        for off in (-32, 32):
            out.append(f'<path transform="translate({x:.1f} {y:.1f}) rotate({th + 180 + off}) scale({sc:.2f})" fill="{f}" d="M0 0 C11 -8 11 -28 0 -44 C-11 -28 -11 -8 0 0 Z"/>')
    return "".join(out)


def logo1(f, p):  # Royal Crest — refined vector of the client's crest
    L = laurel(f, 200, 215, 100)
    return f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 500">{defs(p)}
<g transform="translate(200 18)">{crown(f)}</g>
<g fill="none" stroke="{f}"><circle cx="200" cy="215" r="88" stroke-width="3.4"/><circle cx="200" cy="215" r="78" stroke-width="1.2"/></g>
<g>{L}</g><g transform="translate(400 0) scale(-1 1)">{L}</g>
<g transform="translate(200 202)">{mono(f, 96)}</g>
<path d="M200 322 L206 334 L200 348 L194 334 Z" fill="{f}"/>
<g transform="translate(200 410)">{word(f,50,5)}{sub(f,34,16,12)}</g>
<g stroke="{f}" stroke-width="1.2"><path d="M40 438H132"/><path d="M268 438H360"/></g>
</svg>'''


def logo2(f, p):  # Heritage Seal
    return f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400">{defs(p)}
<defs><path id="{p}top" d="M45 200 A155 155 0 0 1 355 200"/><path id="{p}bot" d="M35 200 A165 165 0 0 0 365 200"/></defs>
<circle cx="200" cy="200" r="188" fill="none" stroke="{f}" stroke-width="4"/>
<circle cx="200" cy="200" r="178" fill="none" stroke="{f}" stroke-width="1.2"/>
<circle cx="200" cy="200" r="112" fill="none" stroke="{f}" stroke-width="2"/>
<circle cx="200" cy="200" r="104" fill="none" stroke="{f}" stroke-width="1"/>
<text font-family="Cinzel" font-weight="700" font-size="36" letter-spacing="10" fill="{f}" text-anchor="middle"><textPath href="#{p}top" startOffset="50%">BIN SHAFI</textPath></text>
<text font-family="Cinzel" font-weight="500" font-size="19" letter-spacing="9" fill="{f}" text-anchor="middle"><textPath href="#{p}bot" startOffset="50%">PERFUMES</textPath></text>
{diamond(f,46,198,6)}{diamond(f,354,198,6)}
<g transform="translate(200 108) scale(.62)">{crown(f)}</g>
<g transform="translate(200 224)">{mono(f, 76)}</g>
</svg>'''


def logo3(f, p):  # Minimal Wordmark
    return f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 230">{defs(p)}
<g transform="translate(320 14) scale(.72)">{crown(f)}</g>
<g transform="translate(320 140)">{word(f,84,12,0,600)}</g>
<g stroke="{f}" stroke-width="1.4"><path d="M92 178H290"/><path d="M350 178H548"/></g>{diamond(f,320,168,7)}
<g transform="translate(320 214)">{sub(f,0,17,16)}</g>
</svg>'''


def logo4(f, p):  # Diamond Flacon
    return f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 480">{defs(p)}
<g fill="none" stroke="{f}"><path d="M200 12 L368 180 L200 348 L32 180 Z" stroke-width="4"/><path d="M200 30 L350 180 L200 330 L50 180 Z" stroke-width="1.2"/></g>
<g transform="translate(200 180)"><rect x="-8" y="-90" width="16" height="22" rx="2" fill="{f}"/>
<rect x="-26" y="-112" width="52" height="26" rx="4" fill="{f}"/>
<rect x="-44" y="-68" width="88" height="128" rx="14" fill="none" stroke="{f}" stroke-width="3.2"/>
<path d="M-34 30 H34" stroke="{f}" stroke-width="1" opacity=".6"/>
<g transform="translate(0 -14) scale(.46)">{mono(f,100)}</g></g>
<g transform="translate(200 410)">{word(f,48,6)}{sub(f,34,15,12)}</g>
</svg>'''


def logo5(f, p):  # Arabesque Star
    return f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 480">{defs(p)}
<g transform="translate(200 188)" fill="none" stroke="{f}">
<rect x="-110" y="-110" width="220" height="220" stroke-width="3.4"/>
<rect x="-110" y="-110" width="220" height="220" stroke-width="3.4" transform="rotate(45)"/>
<circle r="76" stroke-width="2.4"/><circle r="68" stroke-width="1"/></g>
<g transform="translate(200 162) scale(.5)">{crown(f)}</g>
<g transform="translate(200 214)">{mono(f, 68)}</g>
<g transform="translate(200 412)">{word(f,48,6)}{sub(f,34,15,12)}</g>
</svg>'''


CONCEPTS = [
    dict(id="01", slug="royal-crest", name="Royal Crest", fn=logo1,
         tag="The evolution of your current crest",
         desc="Keeps everything the client already loves — crown, entwined B + S monogram, laurel flourish and diamond finial — but redrawn as a clean vector so it stays sharp from a 16 px favicon to a billboard, prints in one colour, and no longer depends on a 3D gold render.",
         best="Closest to the existing identity; zero re-education for customers. Strongest on the box lid and acrylic tester stands.",
         watch="Most detailed concept: use the monogram-only version below 80 px wide."),
    dict(id="02", slug="heritage-seal", name="Heritage Seal", fn=logo2,
         tag="A round stamp of authenticity",
         desc="A circular seal with the name set around the rim, crown on top and the monogram at the centre. Reads like a hallmark or wax seal, which signals trust and craftsmanship.",
         best="Perfect for bottle caps, sticker seals, the 'Authentic' badge, gift-box closure stickers and social avatars.",
         watch="Name is smaller than in stacked layouts; pair with the wordmark on large formats."),
    dict(id="03", slug="minimal-wordmark", name="Minimal Wordmark", fn=logo3,
         tag="Quiet, modern, high-fashion",
         desc="A confident wide-tracked BIN SHAFI in Cinzel with a small crown, a hairline rule and a single diamond. No heavy ornament — the type does the work, in the manner of global luxury houses.",
         best="Website header, email signature, invoices, packaging foil-stamp, WhatsApp catalogue banners.",
         watch="Least ownable on its own; always keep the crown so it differs from generic serif logos."),
    dict(id="04", slug="diamond-flacon", name="Diamond Flacon", fn=logo4,
         tag="The bottle inside the jewel",
         desc="A double-line diamond frame (echoing the diamond finial of the current crest) holding a perfume-bottle silhouette that carries the BS monogram. Tells the story — fragrance as a jewel — at a glance.",
         best="Social media, product-category icons, loyalty / discovery-set cards, reels intro.",
         watch="Bottle shape is generic; works best with the monogram on the glass."),
    dict(id="05", slug="arabesque-star", name="Arabesque Star", fn=logo5,
         tag="Heritage geometry for the Pakistan market",
         desc="An eight-pointed star (two interlocked squares), the classic motif of Islamic geometric design, framing a circle with the crowned monogram. Premium and culturally resonant without being literal.",
         best="Ramadan / Eid campaigns, gift sets, packaging pattern, bold shop-front signage.",
         watch="Geometric look is a step away from the current ornate crest — a deliberate refresh."),
]


def svg_standalone(c, fill_kind):
    """Standalone SVG with embedded font (opens correctly anywhere)."""
    p = c["slug"][:3] + fill_kind[:1]
    fill = f"url(#{p}g)" if fill_kind == "gold" else (GOLD_D if fill_kind == "bronze" else "#000000")
    s = c["fn"](fill, p)
    font = f'<style>@font-face{{font-family:Cinzel;src:url(data:font/ttf;base64,{FONT_B64});font-weight:400 900}}</style>'
    return s.replace("</svg>", font + "</svg>", 1)


for c in CONCEPTS:
    for kind in ("gold", "bronze", "black"):
        open(os.path.join(OUT, "logos", f"{c['id']}-{c['slug']}-{kind}.svg"), "w", encoding="utf-8").write(svg_standalone(c, kind))


def inline(c, fill_kind, tag):
    p = f"{tag}{c['id']}{fill_kind[:1]}"
    fill = f"url(#{p}g)" if fill_kind == "gold" else (GOLD_D if fill_kind == "bronze" else INK)
    return c["fn"](fill, p)


BASE_CSS = f'''
@font-face{{font-family:"Cinzel";src:url("../fonts/Cinzel.ttf");font-weight:400 900}}
@import url("https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Manrope:wght@400;500;600;700&display=swap");
@page{{size:A4;margin:0}}
*{{box-sizing:border-box;margin:0;padding:0}}
html{{-webkit-print-color-adjust:exact;print-color-adjust:exact}}
body{{font-family:"Manrope",sans-serif;color:#1b1915;background:#fff;font-size:11.5px;line-height:1.6}}
.page{{width:210mm;height:297mm;padding:16mm 16mm 14mm;position:relative;overflow:hidden;page-break-after:always;background:{CREAM}}}
.page.dark{{background:{INK};color:#ebe5d8}}
h1,h2,h3{{font-family:"Cormorant Garamond",serif;font-weight:500;color:#12100d;line-height:1.05}}
.dark h1,.dark h2,.dark h3{{color:#f7f1e4}}
h1{{font-size:54px}} h2{{font-size:36px;margin-bottom:6px}} h3{{font-size:22px;margin-bottom:4px}}
.eyebrow{{font-size:9.5px;letter-spacing:.22em;text-transform:uppercase;font-weight:700;color:{GOLD_D};margin-bottom:10px}}
.dark .eyebrow{{color:{GOLD}}}
.lead{{font-size:13.5px;color:#4a443a;max-width:150mm;margin-top:8px}} .dark .lead{{color:#b9b0a0}}
.muted{{color:#6e665a}} .dark .muted{{color:#a2998a}}
.foot{{position:absolute;left:16mm;right:16mm;bottom:8mm;display:flex;justify-content:space-between;font-size:8.5px;letter-spacing:.12em;text-transform:uppercase;color:#8d8372}}
.rule{{height:1px;background:linear-gradient(90deg,{GOLD},transparent);margin:10px 0 14px;border:0}}
.tile{{border-radius:14px;display:flex;align-items:center;justify-content:center;overflow:hidden}}
.tile svg{{display:block}}
.ink{{background:{INK}}} .cream{{background:#fff;border:1px solid #e4dccd}} .gold{{background:{GOLD}}}
.chip{{display:inline-block;font-size:9px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;padding:3px 9px;border-radius:99px;background:{INK};color:{GOLD_L}}}
table{{border-collapse:collapse;width:100%}} td,th{{padding:6px 8px;text-align:left;border-bottom:1px solid #e4dccd;font-size:11px;vertical-align:top}}
th{{font-size:9px;letter-spacing:.14em;text-transform:uppercase;color:{GOLD_D}}}
'''


def doc(title, body):
    return f'<!doctype html><html lang="en"><head><meta charset="utf-8"><title>{title}</title><style>{BASE_CSS}</style></head><body>{body}</body></html>'


# ---------------- Document 1: Logo concepts --------------------------------------------
def cover(title, sub_, kicker):
    return f'''<section class="page dark" style="display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center">
<div style="width:70mm">{inline(CONCEPTS[0],"gold","cv")}</div>
<div class="eyebrow" style="margin-top:14mm">{kicker}</div>
<h1 style="font-size:60px">{title}</h1><p class="lead" style="text-align:center;margin:10px auto 0">{sub_}</p>
<div class="foot" style="color:#7d7364"><span>Bin Shafi Perfumes</span><span>Prepared for client review · December 2026</span></div></section>'''


pages = [cover("Logo Concepts", "Five directions for the Bin Shafi mark — all built on the black-and-gold crest language the brand already owns.", "Brand identity · Option book")]

# overview page
def _ov(c):
    sv = inline(c, "gold", "ov").replace("<svg ", '<svg style="height:26mm;width:auto" ', 1)
    return f'<div style="text-align:center"><div class="tile ink" style="height:34mm;margin-bottom:6px">{sv}</div><b style="font-size:11px">{c["id"]} · {c["name"]}</b><div class="muted" style="font-size:9.5px">{c["tag"]}</div></div>'
rows = "".join(_ov(c) for c in CONCEPTS)
pages.append(f'''<section class="page"><div class="eyebrow">Overview</div><h2>The brief & the five options</h2>
<hr class="rule"><p class="lead" style="margin-top:0">Your current logo is a crowned <b>BS</b> monogram inside a circle with laurel flourishes, a diamond finial and the <b>BIN SHAFI PERFUMES</b> name set in a high-contrast serif. It is rich, but it is a rendered 3D-gold image: it blurs at small sizes, cannot be stamped in one colour and is hard to reproduce on stickers, foil or embroidery. Each option below is a true vector logo that keeps your core symbols (crown · monogram · gold on black) and solves that.</p>
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:10mm">{rows}</div>
<h3 style="margin-top:12mm">How to read the next pages</h3>
<table><tr><th>Shown</th><th>Meaning</th></tr>
<tr><td>Gold on black</td><td>Primary version — website dark theme, box lid, premium packaging.</td></tr>
<tr><td>Bronze on cream</td><td>Flat one-colour version (#8A6420) for the light website theme, paper and invoices.</td></tr>
<tr><td>Black on gold</td><td>Single-colour stamp version for foil, stickers and gold paper.</td></tr>
<tr><td>Small-size test</td><td>How the mark holds at favicon / social-avatar size.</td></tr>
<tr><td>Best for / watch-out</td><td>Where we recommend using it, and the one trade-off to know.</td></tr></table>
<div class="foot"><span>Bin Shafi Perfumes · Logo Concepts</span><span>02</span></div></section>''')

for c in CONCEPTS:
    sm = inline(c, "gold", "s").replace("<svg ", '<svg style="height:15mm;width:auto" ', 1)
    sm2 = inline(c, "bronze", "t").replace("<svg ", '<svg style="height:15mm;width:auto" ', 1)
    big = inline(c, "gold", "b").replace("<svg ", '<svg style="height:100mm;width:auto;max-width:150mm" ', 1)
    flat = inline(c, "bronze", "c").replace("<svg ", '<svg style="height:48mm;width:auto;max-width:76mm" ', 1)
    rev = inline(c, "black", "d").replace("<svg ", '<svg style="height:48mm;width:auto;max-width:76mm" ', 1)
    pages.append(f'''<section class="page dark"><div class="eyebrow">Concept {c['id']}</div><h2>{c['name']}</h2><p class="muted" style="font-size:13px;font-style:italic">{c['tag']}</p>
<div class="tile ink" style="height:112mm;margin-top:7mm;border:1px solid #2a241b;background:radial-gradient(70% 70% at 50% 45%,#1d1810,#0b0a09)">{big}</div>
<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;margin-top:7mm">
<div class="tile cream" style="height:52mm">{flat}</div>
<div class="tile gold" style="height:52mm">{rev}</div>
<div style="display:flex;flex-direction:column;gap:8px"><div class="tile ink" style="flex:1;border:1px solid #2a241b">{sm}</div><div class="tile cream" style="flex:1">{sm2}</div></div></div>
<div style="display:grid;grid-template-columns:1.3fr 1fr 1fr;gap:14px;margin-top:7mm;font-size:11px">
<div><b style="color:{GOLD}">Idea</b><br><span class="muted">{c['desc']}</span></div>
<div><b style="color:{GOLD}">Best for</b><br><span class="muted">{c['best']}</span></div>
<div><b style="color:{GOLD}">Watch-out</b><br><span class="muted">{c['watch']}</span></div></div>
<div class="foot" style="color:#7d7364"><span>Bin Shafi Perfumes · Logo Concepts</span><span>{int(c['id'])+2:02d}</span></div></section>''')

# comparison + recommendation
cmp_rows = [("01 Royal Crest", "★★★★★", "★★★", "★★★★", "Primary logo / box lid"),
            ("02 Heritage Seal", "★★★★", "★★★★★", "★★★★★", "Stickers, caps, avatar"),
            ("03 Minimal Wordmark", "★★★", "★★★★★", "★★★★★", "Web header, stationery"),
            ("04 Diamond Flacon", "★★★", "★★★★", "★★★★", "Social, icons, set cards"),
            ("05 Arabesque Star", "★★★★", "★★★★", "★★★★", "Eid / gifting campaigns")]
tbl = "".join(f"<tr><td><b>{a}</b></td><td>{b}</td><td>{c_}</td><td>{d}</td><td>{e}</td></tr>" for a, b, c_, d, e in cmp_rows)
pages.append(f'''<section class="page"><div class="eyebrow">Decision guide</div><h2>Side by side & our recommendation</h2><hr class="rule">
<table><tr><th>Concept</th><th>Fit with current brand</th><th>Small-size clarity</th><th>One-colour print</th><th>Best home</th></tr>{tbl}</table>
<h3 style="margin-top:12mm">Recommended system</h3>
<p class="lead" style="margin-top:4px">You do not have to choose only one. A strong brand uses a <b>primary logo</b> plus a few <b>supporting marks</b>. Our recommendation:</p>
<table style="margin-top:6px"><tr><td style="width:34mm"><b>Primary logo</b></td><td>01 Royal Crest — the hero mark for the box lid, website footer, hero banners and acrylic stands.</td></tr>
<tr><td><b>Horizontal / header</b></td><td>03 Minimal Wordmark — clean lockup for the website header, emails and invoices.</td></tr>
<tr><td><b>Seal / sticker</b></td><td>02 Heritage Seal — bottle caps, tester stickers, social profile picture, “Authentic” badge.</td></tr>
<tr><td><b>Campaign pattern</b></td><td>05 Arabesque Star (optional) — seasonal Eid / Ramadan artwork and gift-set packaging.</td></tr></table>
<h3 style="margin-top:12mm">Next steps</h3>
<table><tr><td style="width:8mm"><b>1</b></td><td>Client picks a favourite (or a combination) and flags any changes — colour, crown style, letter style, tagline.</td></tr>
<tr><td><b>2</b></td><td>We refine the chosen mark(s) and export the final kit: SVG, PNG (transparent), favicon, social avatar, print PDF.</td></tr>
<tr><td><b>3</b></td><td>Update the website header/footer/favicon and the sticker, label and box artwork to match.</td></tr></table>
<p class="muted" style="margin-top:10mm;font-size:10px">Note: these are design concepts for discussion. The monogram uses the Cinzel typeface (free, open-licence). Before final production the chosen mark should be checked for trademark clearance in Pakistan and any export markets.</p>
<div class="foot"><span>Bin Shafi Perfumes · Logo Concepts</span><span>{len(CONCEPTS)+3:02d}</span></div></section>''')

open(os.path.join(OUT, "Bin_Shafi_Logo_Concepts.html"), "w", encoding="utf-8").write(doc("Bin Shafi — Logo Concepts", "".join(pages)))

# ---------------- Document 2: Brand guidelines ------------------------------------------
W = "../web/"
sw = lambda name, hexv, use, dark=False: f'<div><div style="height:22mm;border-radius:12px;background:{hexv};border:1px solid #d8cfbd;display:flex;align-items:flex-end;padding:8px;color:{"#fff" if dark else "#1b1915"};font-weight:700;font-size:11px">{name}</div><div style="font-size:10px;margin-top:4px"><b>{hexv.upper()}</b><br><span class="muted">{use}</span></div></div>'
g = []
g.append(cover("Brand Guidelines", "The visual and verbal identity of the Bin Shafi Perfumes website and packaging — a single reference for the client, designers and developers.", "Brand book · Version 1.0"))
g.append(f'''<section class="page"><div class="eyebrow">01 · Brand essence</div><h2>Who we are</h2><hr class="rule">
<p class="lead" style="margin-top:0">Bin Shafi Perfumes is a Pakistani fragrance house offering a focused collection of five 30&nbsp;ml eau de parfums, a Discovery Set of testers, and a premium presentation in black and gold.</p>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:12mm;margin-top:10mm">
<div><h3>Personality</h3><p class="muted">Regal · Confident · Warm · Refined. A crown-and-monogram heritage feel, delivered with a modern, uncluttered web presentation.</p>
<h3 style="margin-top:8mm">Promise</h3><p class="muted">Luxury fragrance that feels like a gift: beautiful to receive, simple to order, easy to trust.</p></div>
<div><h3>Audience</h3><p class="muted">Fragrance lovers in Pakistan who shop on mobile, order by Cash on Delivery or bank transfer and often by WhatsApp.</p>
<h3 style="margin-top:8mm">Principles</h3><p class="muted">1. Gold is a jewel, used sparingly.<br>2. Dark is for drama; light is for clarity.<br>3. Big serif headlines, calm sans body.<br>4. Always show the bottle, the box, the crown.</p></div></div>
<div class="tile ink" style="height:62mm;margin-top:10mm;overflow:hidden"><img src="{W}scenes/banner-collection.jpg" style="width:100%;height:100%;object-fit:cover"></div>
<div class="foot"><span>Bin Shafi Perfumes · Brand Guidelines</span><span>02</span></div></section>''')
L1 = CONCEPTS[0]
g.append(f'''<section class="page"><div class="eyebrow">02 · Logo</div><h2>The crest</h2><hr class="rule">
<div style="display:grid;grid-template-columns:1.1fr 1fr;gap:10mm">
<div class="tile ink" style="height:105mm"><img src="{W}logo-stacked.png" style="height:88mm"></div>
<div><h3>Current approved logo</h3><p class="muted">The crowned BS monogram with laurel flourish, diamond finial and the BIN SHAFI / PERFUMES lockup. Supplied by the client as Bin_Shafi_Logo_with_Name.pdf.</p>
<h3 style="margin-top:6mm">Parts</h3><p class="muted"><b>Crown</b> — nobility, the “king” of fragrance.<br><b>BS monogram</b> — the short-form mark for avatars and icons.<br><b>Laurel</b> — achievement and craft.<br><b>Wordmark</b> — Cinzel capitals, wide-tracked.</p>
<h3 style="margin-top:6mm">Colour versions</h3><p class="muted">Metallic gold on black (primary) · flat gold #C9A14A on black · deep gold #8A6420 on light · pure white or black for single-colour printing.</p>
<h3 style="margin-top:6mm">Clear space & size</h3><p class="muted">Keep clear space equal to the height of the “B” monogram on all sides. Minimum width: 28 mm in print, 120 px on screen; below that use the monogram only.</p></div></div>
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin-top:8mm;font-size:10px">
<div class="tile cream" style="height:30mm;flex-direction:column;gap:4px;color:#8a1c1c">✕<span>Do not stretch</span></div>
<div class="tile cream" style="height:30mm;flex-direction:column;gap:4px;color:#8a1c1c">✕<span>Do not recolour (no blue / red)</span></div>
<div class="tile cream" style="height:30mm;flex-direction:column;gap:4px;color:#8a1c1c">✕<span>No gold on busy photos</span></div>
<div class="tile cream" style="height:30mm;flex-direction:column;gap:4px;color:#8a1c1c">✕<span>Do not rotate or add effects</span></div></div>
<p class="muted" style="margin-top:6mm;font-size:10px">Alternative vector logo directions are in the separate document <i>Bin Shafi — Logo Concepts</i>. Once the client chooses, this page will be updated with the final mark and export kit.</p>
<div class="foot"><span>Bin Shafi Perfumes · Brand Guidelines</span><span>03</span></div></section>''')

g.append(f'''<section class="page"><div class="eyebrow">03 · Colour</div><h2>Palette</h2><hr class="rule">
<p class="lead" style="margin-top:0">Taken directly from the crest and implemented as tokens in the website theme (light and dark).</p>
<h3 style="margin-top:7mm">Brand golds</h3>
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px">{sw("Crest Gold","#c9a14a","Buttons glow, rules, icons")}{sw("Gold Light","#ecd08c","Highlights, text on dark")}{sw("Gold Deep","#8a6420","Accent text on light, flat logo",True)}{sw("Gold Foil","#d8b462","Metallic mid-tone")}</div>
<div style="height:10mm;border-radius:99px;margin-top:8px;background:linear-gradient(110deg,#9a7128 0%,#d8b462 35%,#f3dc9c 50%,#c9a14a 70%,#9a7128 100%)"></div>
<p class="muted" style="font-size:10px;margin-top:3px">Metallic gradient — progress bar, logo foil, button sheen.</p>
<h3 style="margin-top:7mm">Light theme (default)</h3>
<div style="display:grid;grid-template-columns:repeat(5,1fr);gap:10px">{sw("Ivory","#f7f4ee","Page background")}{sw("Sand","#efe9df","Alternate sections")}{sw("White","#ffffff","Cards, forms")}{sw("Ink","#12100d","Headings, buttons",True)}{sw("Stone","#6e665a","Muted text",True)}</div>
<h3 style="margin-top:7mm">Dark theme</h3>
<div style="display:grid;grid-template-columns:repeat(5,1fr);gap:10px">{sw("Onyx","#0b0a09","Page background",True)}{sw("Charcoal","#12100d","Alternate sections",True)}{sw("Surface","#161310","Cards, forms",True)}{sw("Champagne","#ebe5d8","Body text")}{sw("Warm Gold","#dcbb70","Accent text")}</div>
<h3 style="margin-top:7mm">Proportion</h3>
<div style="display:flex;height:14mm;border-radius:10px;overflow:hidden;border:1px solid #d8cfbd"><div style="flex:55;background:#f7f4ee"></div><div style="flex:20;background:#12100d"></div><div style="flex:15;background:#efe9df"></div><div style="flex:10;background:linear-gradient(110deg,#9a7128,#d8b462,#c9a14a)"></div></div>
<p class="muted" style="font-size:10px;margin-top:3px">≈ 55% ivory / dark base · 20% ink · 15% sand · 10% gold. Gold is the accent, never the background of large text blocks.</p>
<div class="foot"><span>Bin Shafi Perfumes · Brand Guidelines</span><span>04</span></div></section>''')

g.append(f'''<section class="page"><div class="eyebrow">04 · Typography</div><h2>Type system</h2><hr class="rule">
<div style="display:grid;gap:8mm">
<div><div class="muted" style="font-size:9.5px;letter-spacing:.14em;text-transform:uppercase">Logo · Cinzel (open licence)</div><div style="font-family:Cinzel;font-weight:700;font-size:40px;letter-spacing:6px;margin:4px 0">BIN SHAFI</div><div class="muted">Capitals only, wide tracking. Used in the logo, labels and sticker. Not for body text.</div></div>
<div><div class="muted" style="font-size:9.5px;letter-spacing:.14em;text-transform:uppercase">Headlines · Cormorant Garamond (400–600)</div><div style="font-family:'Cormorant Garamond';font-size:56px;line-height:1.02;margin:4px 0">The scent of nobility</div><div style="font-family:'Cormorant Garamond';font-size:28px;font-style:italic;color:{GOLD_D}">Black Monarch — Oud &amp; Leather</div><div class="muted" style="margin-top:4px">Editorial serif for page titles, product names, quotes and numbers. Fluid size: 44–72 px on shop pages.</div></div>
<div><div class="muted" style="font-size:9.5px;letter-spacing:.14em;text-transform:uppercase">Interface &amp; body · Manrope (400–700)</div><div style="font-family:Manrope;font-size:16px;margin:4px 0;max-width:140mm">Five signature fragrances in 30&nbsp;ml. Order online with Cash on Delivery or Bank Transfer, or message us on WhatsApp for help choosing.</div><div style="font-family:Manrope;font-size:12px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:{GOLD_D}">Small caps label · 12 px · tracking .14em</div><div class="muted" style="margin-top:4px">Clean sans for body (16 px / 1.7), buttons (14 px, 600), menus and forms.</div></div></div>
<h3 style="margin-top:10mm">Scale</h3>
<table><tr><th>Use</th><th>Font</th><th>Size</th><th>Weight</th></tr>
<tr><td>Page title</td><td>Cormorant Garamond</td><td>44–72 px</td><td>400</td></tr>
<tr><td>Section title</td><td>Cormorant Garamond</td><td>34–48 px</td><td>400–500</td></tr>
<tr><td>Product name (card)</td><td>Cormorant Garamond</td><td>24 px</td><td>500</td></tr>
<tr><td>Body text</td><td>Manrope</td><td>16 px / 1.7</td><td>400</td></tr>
<tr><td>Button</td><td>Manrope</td><td>14 px</td><td>600</td></tr>
<tr><td>Eyebrow / label</td><td>Manrope</td><td>12 px, uppercase</td><td>700</td></tr></table>
<div class="foot"><span>Bin Shafi Perfumes · Brand Guidelines</span><span>05</span></div></section>''')

g.append(f'''<section class="page"><div class="eyebrow">05 · Interface style</div><h2>How the website feels</h2><hr class="rule">
<div style="display:grid;grid-template-columns:1fr 1fr;gap:10mm">
<div><h3>Buttons</h3>
<div style="display:flex;gap:10px;flex-wrap:wrap;margin:6px 0 4px"><span style="background:#12100d;color:#f7f4ee;border-radius:99px;padding:12px 24px;font-weight:600;font-size:12.5px">Add to cart →</span><span style="border:1px solid rgba(27,25,21,.25);border-radius:99px;padding:12px 24px;font-weight:600;font-size:12.5px">Order on WhatsApp</span></div>
<p class="muted">Pill-shaped (fully rounded). Solid ink for the main action, outline for secondary. On hover: lifts 2 px with a soft gold glow.</p>
<h3 style="margin-top:7mm">Shape &amp; depth</h3><p class="muted">Radii: 16 px (inputs) · 24 px (cards) · 32 px (large panels) · pill (buttons, filters). Shadow is a long, soft warm-brown drop; borders are 10% ink.</p>
<h3 style="margin-top:7mm">Motion</h3><p class="muted">Calm and expensive: page fade-in, cards lift on hover, headline words rise in, gold scroll-progress bar, gentle 3-D tilt on product cards. All switch off for visitors who prefer reduced motion.</p></div>
<div><h3>Core components</h3><table>
<tr><td><b>Announcement bar</b></td><td>Delivery / offer message, top of site</td></tr>
<tr><td><b>Header</b></td><td>Frosted ivory (or onyx) bar, crest logo, menu, cart</td></tr>
<tr><td><b>Product card</b></td><td>Bottle on soft gradient stage, name, “family · notes · 30 ml”, price, Add to cart; hover swaps to the single-bottle photo</td></tr>
<tr><td><b>Scent-family pills</b></td><td>Filter chips on shop pages</td></tr>
<tr><td><b>Discovery Set</b></td><td>Feature block with the black gift box and 5 testers</td></tr>
<tr><td><b>WhatsApp button</b></td><td>Floating pill, bottom-right, gentle pulse</td></tr>
<tr><td><b>Trust rows</b></td><td>Authentic · delivery · easy returns under the buy buttons</td></tr></table></div></div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:9mm">
<div class="tile ink" style="height:70mm"><img src="{W}scenes/zevaro-feature.jpg" style="width:100%;height:100%;object-fit:cover"></div>
<div class="tile ink" style="height:70mm"><img src="{W}scenes/discovery-set-open.jpg" style="width:100%;height:100%;object-fit:cover"></div></div>
<div class="foot"><span>Bin Shafi Perfumes · Brand Guidelines</span><span>06</span></div></section>''')

g.append(f'''<section class="page dark"><div class="eyebrow">06 · Imagery</div><h2>Photography &amp; campaign direction</h2><hr class="rule">
<p class="lead" style="margin-top:0">Dramatic still-life: black, gold and marble. The bottle is always the hero, lit like jewellery.</p>
<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;margin-top:6mm">
<div class="tile ink" style="height:78mm"><img src="{W}scenes/black-monarch-single.jpg" style="width:100%;height:100%;object-fit:cover"></div>
<div class="tile ink" style="height:78mm"><img src="{W}scenes/velora-scene.jpg" style="width:100%;height:100%;object-fit:cover"></div>
<div class="tile ink" style="height:78mm"><img src="{W}scenes/silver-edge-lineup.jpg" style="width:100%;height:100%;object-fit:cover"></div></div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:14mm;margin-top:8mm">
<div><h3>Do</h3><p class="muted">Black / marble / warm gold surfaces · one hero bottle with soft rim light · the black gift box and testers · the crest visible on box, cap or stand · generous empty space for text.</p></div>
<div><h3>Avoid</h3><p class="muted">Bright flat backgrounds · cluttered props · stock “lifestyle” faces · cheap glitter or neon · anything that hides the product name label.</p></div></div>
<h3 style="margin-top:8mm">Product formats</h3><table style="color:#ebe5d8"><tr><th>Type</th><th>Used for</th></tr>
<tr><td>Square (1:1)</td><td>Product cards, Instagram feed</td></tr><tr><td>Scene / lineup (wide)</td><td>Homepage hero, category banners</td></tr>
<tr><td>Single bottle on cutout</td><td>Product gallery, hover swap, alternate backgrounds</td></tr><tr><td>Story (9:16)</td><td>Instagram / WhatsApp status</td></tr></table>
<div class="foot" style="color:#7d7364"><span>Bin Shafi Perfumes · Brand Guidelines</span><span>07</span></div></section>''')

prod = [("Zevaro", "Woody Amber", "Bergamot, Black Pepper · Lavender, Cedarwood · Amber, Vetiver, Musk"),
        ("Velora", "Floral", "Pear, Pink Pepper · Rose, Jasmine · Vanilla, White Musk"),
        ("Silver Edge", "Fresh Aromatic", "Bergamot, Mint · Lavender, Sea Notes · Ambroxan, Cedar"),
        ("Black Monarch", "Oud & Leather", "Saffron, Cardamom · Oud, Leather · Patchouli, Amber"),
        ("Noble Empire", "Oud & Rose", "Bergamot, Saffron · Oud, Rose · Amber, Sandalwood, Musk")]
prows = "".join(f"<tr><td><b>{a}</b></td><td>{b}</td><td>{c_}</td></tr>" for a, b, c_ in prod)
g.append(f'''<section class="page"><div class="eyebrow">07 · Voice &amp; range</div><h2>How we speak, what we sell</h2><hr class="rule">
<div style="display:grid;grid-template-columns:1fr 1fr;gap:12mm"><div><h3>Voice</h3><p class="muted">Warm, assured, concise. Speak like a trusted fragrance advisor, not a salesperson. Short sentences, sensory words, no hype.</p>
<h3 style="margin-top:6mm">Say</h3><p class="muted">“Five signature fragrances. One crown.”<br>“Find your scent with the Discovery Set.”<br>“Need help choosing? Message us on WhatsApp.”</p></div>
<div><h3>Don’t say</h3><p class="muted">“Cheap”, “knock-off”, “inspired by [designer]”, “limited time!!!”, shouting in capitals or stacked exclamation marks.</p>
<h3 style="margin-top:6mm">Language</h3><p class="muted">English primary; Urdu (Roman or Nastaliq) can be added for banners and WhatsApp. Prices in PKR, e.g. “Rs 4,500”.</p></div></div>
<h3 style="margin-top:9mm">The range — 30 ml eau de parfum</h3>
<table><tr><th>Fragrance</th><th>Family</th><th>Notes (top · heart · base)</th></tr>{prows}</table>
<p class="muted" style="font-size:10px;margin-top:4px">Notes and families are working copy and need client confirmation before launch. Discovery Set: gift box with all five testers.</p>
<h3 style="margin-top:9mm">Contact &amp; commerce</h3>
<table><tr><td style="width:36mm"><b>WhatsApp</b></td><td>+92 328 0328481 (printed on the box and testers)</td></tr>
<tr><td><b>Market</b></td><td>Pakistan · Currency PKR</td></tr>
<tr><td><b>Payment</b></td><td>Cash on Delivery · Bank Transfer (free delivery on bank transfer) — live gateways to be confirmed</td></tr>
<tr><td><b>Website</b></td><td>Divi 5 + WooCommerce, with a custom Bin Shafi child theme (light &amp; dark)</td></tr></table>
<div class="foot"><span>Bin Shafi Perfumes · Brand Guidelines</span><span>08</span></div></section>''')

g.append(f'''<section class="page"><div class="eyebrow">08 · Asset checklist</div><h2>What is in the brand kit</h2><hr class="rule">
<table><tr><th>Asset</th><th>File / location</th><th>Status</th></tr>
<tr><td>Current logo with name</td><td>branding/Bin_Shafi_Logo_with_Name.pdf</td><td>Client supplied</td></tr>
<tr><td>Bottle label &amp; sticker</td><td>Bin_Shafi_Perfume_Label.pdf · Sticker_2.3x3in.pdf</td><td>Client supplied</td></tr>
<tr><td>Web logos &amp; crest</td><td>branding/web/logo-header.png · logo-stacked.png · crest.png · site-icon.png</td><td>In use on site</td></tr>
<tr><td>Logo concepts (5)</td><td>branding/brand-kit/logos/*.svg (gold · bronze · black)</td><td>For client choice</td></tr>
<tr><td>Typeface files</td><td>branding/fonts/Cinzel.ttf (Cormorant Garamond &amp; Manrope load from Google Fonts)</td><td>Ready</td></tr>
<tr><td>Product &amp; scene photography</td><td>branding/web/scenes · products · backgrounds</td><td>Ready; notes cards are placeholder</td></tr>
<tr><td>Campaign references</td><td>branding/photos/1–3.webp · branding/videos</td><td>Client supplied</td></tr>
<tr><td>Theme tokens (CSS)</td><td>theme/binshafi-divi-child/style.css (:root colours, radii, fonts)</td><td>Live</td></tr></table>
<h3 style="margin-top:10mm">Still needed from the client</h3>
<p class="muted">Final logo choice · confirmed prices (currently placeholder) · fragrance notes, families and gender · email address · delivery and returns policy · real bank details · social links · testimonials.</p>
<div class="foot"><span>Bin Shafi Perfumes · Brand Guidelines</span><span>09</span></div></section>''')

open(os.path.join(OUT, "Bin_Shafi_Brand_Guidelines.html"), "w", encoding="utf-8").write(doc("Bin Shafi — Brand Guidelines", "".join(g)))
print("ok")
