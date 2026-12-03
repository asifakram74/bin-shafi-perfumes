"""
Build Bin Shafi web assets from the official branding artwork.

  python -I scripts/brand_assets.py <products.json>

Inputs  (branding/extracted/*.png  - pulled from the brand PDFs)
Outputs (branding/web/)
  crest.png            transparent crown + BS monogram
  wordmark.png         transparent "BIN SHAFI (R) PERFUMES" wordmark (from the label)
  logo-header.png      crest + wordmark, horizontal, transparent
  site-icon.png        512x512 crest on black (favicon / app icon)
  marble.jpg           black-and-gold marble texture strip for section backgrounds
  products/<slug>.jpg  studio render of the real bottle with the real label + scent name
  hero-bottle.png      large transparent bottle render (Noble Empire) for the home hero
"""
import json
import math
import os
import sys

from PIL import Image, ImageChops, ImageDraw, ImageFilter, ImageFont

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
EXT = os.path.join(ROOT, "branding", "extracted")
OUT = os.path.join(ROOT, "branding", "web")
os.makedirs(os.path.join(OUT, "products"), exist_ok=True)

LABEL = Image.open(os.path.join(EXT, "Bin_Shafi_Perfume_Label_img0.png")).convert("RGB")      # 1024x1536
LOGO = Image.open(os.path.join(EXT, "Bin_Shafi_Logo_with_Name_img0.png")).convert("RGB")       # 1200x900
FONT_BOLD = "C:/Windows/Fonts/arialbd.ttf"
FONT_SERIF = "C:/Windows/Fonts/georgia.ttf"
FONT_NAME = "C:/Windows/Fonts/bahnschrift.ttf"   # condensed bold, matches the printed name panel


def name_font(size):
    f = ImageFont.truetype(FONT_NAME, size)
    try:
        f.set_variation_by_name("Bold Condensed")
    except Exception:
        f = ImageFont.truetype(FONT_BOLD, size)
    return f


def gold_key(img, lo=38, hi=120):
    """Alpha from brightness: black background -> transparent, gold -> opaque."""
    rgb = img.convert("RGB")
    mx = ImageChops.lighter(ImageChops.lighter(rgb.getchannel("R"), rgb.getchannel("G")), rgb.getchannel("B"))
    a = mx.point(lambda v: 0 if v <= lo else 255 if v >= hi else int((v - lo) * 255 / (hi - lo)))
    out = rgb.copy()
    out.putalpha(a)
    return out


def ellipse_mask(size, inset=0.0, feather=40):
    w, h = size
    m = Image.new("L", size, 0)
    d = ImageDraw.Draw(m)
    d.ellipse((w * inset, h * inset, w * (1 - inset), h * (1 - inset)), fill=255)
    return m.filter(ImageFilter.GaussianBlur(feather))


def mult_alpha(img, mask):
    a = ImageChops.multiply(img.getchannel("A"), mask)
    img = img.copy()
    img.putalpha(a)
    return img


# ---------------------------------------------------------------- crest + wordmark
crest_src = LOGO.crop((0, 15, 1200, 715))
crest = gold_key(crest_src, lo=72, hi=150)
crest = mult_alpha(crest, ellipse_mask(crest.size, inset=-0.02, feather=30))
# remove marble veins in the top corners
corner = Image.new("L", crest.size, 255)
cd = ImageDraw.Draw(corner)
cd.polygon([(0, 0), (330, 0), (290, 120), (280, 330), (190, 480), (0, 500)], fill=0)
cd.polygon([(1200, 0), (880, 0), (930, 100), (950, 330), (1020, 480), (1200, 500)], fill=0)
crest = mult_alpha(crest, corner.filter(ImageFilter.GaussianBlur(25)))
crest = crest.crop(crest.getbbox())
crest.save(os.path.join(OUT, "crest.png"))

wsrc = LABEL.crop((48, 582, 976, 868))
ImageDraw.Draw(wsrc).rectangle((0, 0, 845, 34), fill=(0, 0, 0))   # drop flourish tips above the name (keep (R))
word = gold_key(wsrc, lo=62, hi=140)
word = word.crop(word.getbbox())
word.save(os.path.join(OUT, "wordmark.png"))

# header logo: crest + wordmark
H = 220
c = crest.resize((int(crest.width * H / crest.height), H), Image.LANCZOS)
wh = int(H * 0.62)
w = word.resize((int(word.width * wh / word.height), wh), Image.LANCZOS)
logo = Image.new("RGBA", (c.width + 40 + w.width, H), (0, 0, 0, 0))
logo.alpha_composite(c, (0, 0))
logo.alpha_composite(w, (c.width + 40, (H - wh) // 2))
logo.save(os.path.join(OUT, "logo-header.png"))

# stacked logo (crest above wordmark) for footer / about
SW = 900
cs = crest.resize((SW, int(crest.height * SW / crest.width)), Image.LANCZOS)
ws = word.resize((int(SW * 0.86), int(word.height * SW * 0.86 / word.width)), Image.LANCZOS)
stack = Image.new("RGBA", (SW, cs.height + 30 + ws.height), (0, 0, 0, 0))
stack.alpha_composite(cs, (0, 0))
stack.alpha_composite(ws, ((SW - ws.width) // 2, cs.height + 30))
stack.save(os.path.join(OUT, "logo-stacked.png"))

icon = Image.new("RGBA", (512, 512), (10, 9, 8, 255))
ci = crest.copy()
ci.thumbnail((440, 440), Image.LANCZOS)
icon.alpha_composite(ci, ((512 - ci.width) // 2, (512 - ci.height) // 2))
icon.convert("RGB").save(os.path.join(OUT, "site-icon.png"))

# marble texture (top-left of the logo artwork has gold veins on black)
marble = LOGO.crop((0, 0, 420, 300)).resize((1400, 1000), Image.LANCZOS)
marble.save(os.path.join(OUT, "marble.jpg"), quality=84)


# ---------------------------------------------------------------- bottle render
def label_with_name(name, sub):
    lab = LABEL.copy()
    d = ImageDraw.Draw(lab)
    # inner black panel of the label: x 80..945, y 1045..1385 (ornament below ~1340)
    cx, top, bottom, maxw = 512, 1062, 1318, 760
    words = name.upper()
    lines = [words]
    size = 118
    f = name_font(size)
    if d.textlength(words, font=f) > maxw and " " in words:
        parts = words.split(" ")
        best = None
        for i in range(1, len(parts)):
            a, b = " ".join(parts[:i]), " ".join(parts[i:])
            m = max(d.textlength(a, font=f), d.textlength(b, font=f))
            if best is None or m < best[0]:
                best = (m, [a, b])
        lines = best[1]
        size = 100
    while True:
        f = name_font(size)
        if max(d.textlength(l, font=f) for l in lines) <= maxw or size < 40:
            break
        size -= 4
    fs = ImageFont.truetype(FONT_SERIF, 30)
    sub_txt = "  ".join(sub.upper())
    line_h = int(size * 1.08)
    block = line_h * len(lines) + 24 + 34
    y = top + (bottom - top - block) // 2
    for l in lines:
        tw = d.textlength(l, font=f)
        d.text((cx - tw / 2 + 3, y + 4), l, font=f, fill=(0, 0, 0))
        d.text((cx - tw / 2, y), l, font=f, fill=(238, 236, 230))
        y += line_h
    y += 24
    tw = d.textlength(sub_txt, font=fs)
    d.text((cx - tw / 2, y), sub_txt, font=fs, fill=(214, 178, 104))
    return lab


def octagon(size, k):
    w, h = size
    m = Image.new("L", size, 0)
    ImageDraw.Draw(m).polygon([(k, 0), (w - k, 0), (w, k), (w, h - k), (w - k, h), (k, h), (0, h - k), (0, k)], fill=255)
    return m


def lerp(a, b, t):
    return tuple(int(a[i] + (b[i] - a[i]) * t) for i in range(len(a)))


def render_bottle(name, sub, S=2):
    """Transparent RGBA render of the bottle, 1000x1400 (supersampled)."""
    W, Hh = 1000 * S, 1400 * S
    im = Image.new("RGBA", (W, Hh), (0, 0, 0, 0))
    cx = W // 2

    # --- glass body
    bw, bh = 640 * S, 880 * S
    bx, by = cx - bw // 2, 470 * S
    r = 56 * S
    body = Image.new("RGBA", (bw, bh), (0, 0, 0, 0))
    bd = ImageDraw.Draw(body)
    bd.rounded_rectangle((0, 0, bw - 1, bh - 1), radius=r, fill=(150, 162, 170, 34))
    # thick glass base
    bd.rounded_rectangle((0, bh - 70 * S, bw - 1, bh - 1), radius=r, fill=(205, 215, 222, 78))
    # edge highlights
    bd.rounded_rectangle((3 * S, 3 * S, bw - 4 * S, bh - 4 * S), radius=r, outline=(255, 255, 255, 150), width=4 * S)
    bd.rectangle((18 * S, 60 * S, 26 * S, bh - 90 * S), fill=(255, 255, 255, 120))
    bd.rectangle((bw - 30 * S, 70 * S, bw - 24 * S, bh - 100 * S), fill=(255, 255, 255, 70))
    im.alpha_composite(body, (bx, by))

    # --- label
    lab = label_with_name(name, sub)
    lw = bw - 70 * S
    lh = int(lab.height * lw / lab.width)
    if lh > bh - 110 * S:
        lh = bh - 110 * S
        lw = int(lab.width * lh / lab.height)
    lab = lab.resize((lw, lh), Image.LANCZOS).convert("RGBA")
    lab.putalpha(octagon((lw, lh), int(lw * 0.075)))
    ly = by + 30 * S
    im.alpha_composite(lab, (cx - lw // 2, ly))
    # glass sheen over the label
    sheen = Image.new("RGBA", (lw, lh), (0, 0, 0, 0))
    sd = ImageDraw.Draw(sheen)
    sd.polygon([(0, 0), (int(lw * 0.22), 0), (0, int(lh * 0.32))], fill=(255, 255, 255, 26))
    sd.rectangle((int(lw * 0.06), 0, int(lw * 0.075), lh), fill=(255, 255, 255, 22))
    sheen.putalpha(ImageChops.multiply(sheen.getchannel("A"), octagon((lw, lh), int(lw * 0.075))))
    im.alpha_composite(sheen, (cx - lw // 2, ly))

    # --- neck + gold ribbed collar
    nd = ImageDraw.Draw(im)
    nd.rectangle((cx - 70 * S, 440 * S, cx + 70 * S, by + 6 * S), fill=(190, 200, 205, 120))
    cw, ctop, cbot = 190 * S, 330 * S, 452 * S
    collar = Image.new("RGBA", (cw, cbot - ctop), (0, 0, 0, 0))
    for x in range(cw):
        t = x / (cw - 1)
        k = 0.5 + 0.5 * math.sin(t * math.pi * 2.0 - 0.9)
        col = lerp((110, 80, 30), (250, 222, 150), k)
        ImageDraw.Draw(collar).line((x, 0, x, cbot - ctop), fill=col + (255,))
    rd = ImageDraw.Draw(collar)
    for y in range(0, cbot - ctop, 12 * S):
        rd.rectangle((0, y, cw, y + 3 * S), fill=(70, 48, 16, 120))
    im.alpha_composite(collar, (cx - cw // 2, ctop))

    # --- faceted crystal cap
    cap = Image.new("RGBA", (W, Hh), (0, 0, 0, 0))
    cd = ImageDraw.Draw(cap)
    yb, ym, yt = 335 * S, 205 * S, 70 * S          # base, girdle, table
    wb, wm, wt = 170 * S, 300 * S, 190 * S         # half-widths... (full widths)
    pts_girdle = [cx - wm // 2, cx - wm // 4, cx, cx + wm // 4, cx + wm // 2]
    pts_table = [cx - wt // 2, cx - wt // 6, cx + wt // 6, cx + wt // 2]
    base = [cx - wb // 2, cx, cx + wb // 2]
    shades = [(214, 224, 232, 165), (250, 252, 255, 200), (150, 165, 180, 150), (232, 238, 246, 185), (120, 135, 152, 150), (196, 208, 220, 170)]
    # lower pavilion (girdle -> base)
    cd.polygon([(pts_girdle[0], ym), (pts_girdle[1], ym), (base[0], yb)], fill=shades[2])
    cd.polygon([(pts_girdle[1], ym), (pts_girdle[2], ym), (base[1], yb), (base[0], yb)], fill=shades[0])
    cd.polygon([(pts_girdle[2], ym), (pts_girdle[3], ym), (base[2], yb), (base[1], yb)], fill=shades[3])
    cd.polygon([(pts_girdle[3], ym), (pts_girdle[4], ym), (base[2], yb)], fill=shades[4])
    # crown (table -> girdle)
    cd.polygon([(pts_table[0], yt), (pts_table[1], yt), (pts_girdle[1], ym), (pts_girdle[0], ym)], fill=shades[1])
    cd.polygon([(pts_table[1], yt), (pts_table[2], yt), (pts_girdle[3], ym), (pts_girdle[1], ym)], fill=shades[5])
    cd.polygon([(pts_table[1], yt), (pts_table[2], yt), (pts_girdle[2], ym)], fill=(255, 255, 255, 225))
    cd.polygon([(pts_table[2], yt), (pts_table[3], yt), (pts_girdle[4], ym), (pts_girdle[3], ym)], fill=shades[4])
    # facet edges
    edge = (255, 255, 255, 235)
    for p in [((pts_table[0], yt), (pts_table[3], yt)), ((pts_girdle[0], ym), (pts_girdle[4], ym))]:
        cd.line(p, fill=edge, width=3 * S)
    for i, gx in enumerate(pts_girdle):
        tx = pts_table[min(3, int(i * 3 / 4 + 0.5))]
        cd.line(((tx, yt), (gx, ym)), fill=(255, 255, 255, 170), width=2 * S)
        bx2 = base[min(2, int(i / 2 + 0.25))]
        cd.line(((gx, ym), (bx2, yb)), fill=(255, 255, 255, 150), width=2 * S)
    im.alpha_composite(cap)

    return im.resize((1000, 1400), Image.LANCZOS)


def studio(bottle, W=1200, H=1500):
    """Product photo: black studio backdrop, gold glow, floor reflection."""
    bg = Image.new("RGB", (W, H))
    d = ImageDraw.Draw(bg)
    for y in range(H):
        t = y / H
        d.line((0, y, W, y), fill=lerp((28, 25, 21), (8, 8, 7), t))
    glow = Image.new("L", (W, H), 0)
    ImageDraw.Draw(glow).ellipse((W * 0.12, H * 0.10, W * 0.88, H * 0.78), fill=150)
    glow = glow.filter(ImageFilter.GaussianBlur(150))
    gold = Image.new("RGB", (W, H), (176, 132, 58))
    bg = Image.composite(gold, bg, glow.point(lambda v: int(v * 0.45)))
    bg = bg.convert("RGBA")
    b = bottle.copy()
    b.thumbnail((int(W * 0.78), int(H * 0.80)), Image.LANCZOS)
    x, y = (W - b.width) // 2, int(H * 0.06)
    # reflection
    ref = b.transpose(Image.FLIP_TOP_BOTTOM)
    fade = Image.new("L", ref.size, 0)
    fd = ImageDraw.Draw(fade)
    for yy in range(ref.height):
        fd.line((0, yy, ref.width, yy), fill=max(0, int(70 * (1 - yy / (ref.height * 0.25)))))
    ref.putalpha(ImageChops.multiply(ref.getchannel("A"), fade))
    bg.alpha_composite(ref, (x, y + b.height - 6))
    # contact shadow
    sh = Image.new("L", (W, H), 0)
    ImageDraw.Draw(sh).ellipse((x + b.width * 0.12, y + b.height - 30, x + b.width * 0.88, y + b.height + 18), fill=170)
    sh = sh.filter(ImageFilter.GaussianBlur(18))
    bg = Image.composite(Image.new("RGBA", (W, H), (0, 0, 0, 255)), bg, sh)
    bg.alpha_composite(b, (x, y))
    return bg.convert("RGB")


def cutout(bottle, W=1000, H=1250):
    """Transparent 4:5 product cut-out with a soft contact shadow (cards supply the background)."""
    im = Image.new("RGBA", (W, H), (0, 0, 0, 0))
    b = bottle.copy()
    b.thumbnail((int(W * 0.80), int(H * 0.84)), Image.LANCZOS)
    x, y = (W - b.width) // 2, int(H * 0.06)
    sh = Image.new("L", (W, H), 0)
    ImageDraw.Draw(sh).ellipse((x + b.width * 0.08, y + b.height - 34, x + b.width * 0.92, y + b.height + 26), fill=120)
    sh = sh.filter(ImageFilter.GaussianBlur(22))
    shadow = Image.new("RGBA", (W, H), (0, 0, 0, 0))
    shadow.putalpha(sh)
    im.alpha_composite(shadow)
    im.alpha_composite(b, (x, y))
    return im


if __name__ == "__main__":
    products = json.load(open(sys.argv[1], encoding="utf-8")) if len(sys.argv) > 1 else []
    for p in products:
        btl = render_bottle(p["name"], p.get("sub", "Eau de Parfum"))
        studio(btl).save(os.path.join(OUT, "products", p["slug"] + ".jpg"), quality=88, optimize=True, progressive=True)
        cutout(btl).save(os.path.join(OUT, "products", p["slug"] + ".webp"), quality=90, method=6)
        print("rendered", p["slug"])
    hero = render_bottle("Noble Empire", "Eau de Parfum")
    hero.save(os.path.join(OUT, "hero-bottle.png"), optimize=True)
    print("assets done")
