"""
Extra marketing image types per fragrance, built from the bottle cut-outs (run backgrounds.py first):

  python -I scripts/shot_variants.py

  <slug>-notes-card.jpg      1000x1250  top / heart / base notes graphic (the "ingredient" shot used by PK perfume stores)
  <slug>-social-square.jpg   1080x1080  Instagram / Facebook post
  <slug>-social-story.jpg    1080x1920  Story / Reel cover / WhatsApp status

Notes text is read from branding/web/notes.json (exported from the product fields). Re-run after notes change.
"""
import json
import os

from PIL import Image, ImageDraw, ImageFilter, ImageFont

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
WEB = os.path.join(ROOT, "branding", "web")
BG = os.path.join(WEB, "backgrounds")
CINZEL = os.path.join(ROOT, "branding", "fonts", "Cinzel.ttf")
SANS = "C:/Windows/Fonts/segoeui.ttf"
WHATSAPP = "WhatsApp 0328 0328481"

GOLD = (212, 175, 90)
THEMES = {  # slug: (centre colour, edge colour, text colour, accent)
    "zevaro":        ((96, 62, 30), (24, 14, 8), (246, 236, 214), GOLD),
    "velora":        ((252, 232, 230), (216, 172, 176), (58, 34, 36), (150, 100, 60)),
    "silver-edge":   ((40, 92, 104), (8, 24, 32), (234, 246, 248), (200, 220, 224)),
    "black-monarch": ((70, 66, 62), (10, 9, 9), (246, 236, 214), GOLD),
    "noble-empire":  ((120, 36, 48), (30, 6, 12), (250, 238, 220), GOLD),
}


def font(path, size):
    f = ImageFont.truetype(path, size)
    return f


def radial(size, c_in, c_out, cy=.42, r=.9):
    w, h = size
    small = Image.new("RGB", (w // 8, h // 8))
    px = small.load()
    for y in range(small.height):
        for x in range(small.width):
            d = ((((x / small.width) - .5)) ** 2 + ((y / small.height - cy) * .8) ** 2) ** .5 / r
            t = min(1, d)
            px[x, y] = tuple(int(c_in[i] + (c_out[i] - c_in[i]) * t) for i in range(3))
    return small.resize(size, Image.BICUBIC)


def spaced(draw, xy, text, fnt, fill, spacing=6, anchor="center"):
    widths = [draw.textlength(ch, font=fnt) for ch in text]
    total = sum(widths) + spacing * (len(text) - 1)
    x, y = xy
    if anchor == "center":
        x -= total / 2
    for ch, w in zip(text, widths):
        draw.text((x, y), ch, font=fnt, fill=fill)
        x += w + spacing
    return total


def place_bottle(canvas, slug, height, cx, base_y, shadow=True):
    b = Image.open(os.path.join(BG, slug, f"{slug}-cutout.png")).convert("RGBA")
    w = int(b.width * height / b.height)
    b = b.resize((w, height), Image.LANCZOS)
    if shadow:
        sh = Image.new("L", canvas.size, 0)
        ImageDraw.Draw(sh).ellipse((cx - w // 2 - 10, base_y - 18, cx + w // 2 + 10, base_y + 26), fill=200)
        sh = sh.filter(ImageFilter.GaussianBlur(20)).point(lambda v: int(v * .6))
        canvas.paste(Image.new("RGBA", canvas.size, (0, 0, 0, 255)), (0, 0), sh)
    canvas.alpha_composite(b, (cx - w // 2, base_y - height))


def gold_rule(d, x1, x2, y, color):
    d.line([(x1, y), (x2, y)], fill=color, width=2)
    d.ellipse((x1 - 4, y - 4, x1 + 4, y + 4), fill=color)
    d.ellipse((x2 - 4, y - 4, x2 + 4, y + 4), fill=color)


def notes_card(slug, n, theme):
    c_in, c_out, txt, acc = theme
    W, H = 1000, 1250
    img = radial((W, H), c_in, c_out).convert("RGBA")
    d = ImageDraw.Draw(img)
    spaced(d, (W // 2, 70), "BIN SHAFI PERFUMES", font(SANS, 22), acc, 8)
    d.text((W // 2, 120), n["name"].upper(), font=font(CINZEL, 78), fill=txt, anchor="mt")
    spaced(d, (W // 2, 222), n["family"].upper(), font(SANS, 24), acc, 6)
    place_bottle(img, slug, 560, W // 2, 850)
    cols = [("TOP", n["top"]), ("HEART", n["heart"]), ("BASE", n["base"])]
    cw = W // 3
    for i, (label, notes) in enumerate(cols):
        cx = i * cw + cw // 2
        spaced(d, (cx, 930), label, font(SANS, 22), acc, 6)
        gold_rule(d, cx - 40, cx + 40, 975, acc)
        words = [w.strip() for w in notes.split(",")]
        for j, w in enumerate(words[:3]):
            d.text((cx, 1000 + j * 42), w, font=font(SANS, 30), fill=txt, anchor="mt")
    spaced(d, (W // 2, 1190), "EAU DE PARFUM  ·  50 ML", font(SANS, 20), acc, 6)
    return img.convert("RGB")


def social_square(slug, n, theme):
    c_in, c_out, txt, acc = theme
    W = H = 1080
    img = radial((W, H), c_in, c_out, cy=.5, r=.95).convert("RGBA")
    d = ImageDraw.Draw(img)
    place_bottle(img, slug, 700, 290, 930)
    spaced(d, (790, 250), "BIN SHAFI", font(SANS, 22), acc, 8)
    d.text((790, 295), n["name"].upper(), font=font(CINZEL, 62), fill=txt, anchor="mt")
    gold_rule(d, 650, 930, 385, acc)
    d.text((790, 410), n["family"], font=font(SANS, 30), fill=txt, anchor="mt")
    d.text((790, 465), n["top"].split(",")[0] + " · " + n["heart"].split(",")[0] + " · " + n["base"].split(",")[0], font=font(SANS, 24), fill=acc, anchor="mt")
    d.rounded_rectangle((650, 760, 930, 830), radius=35, outline=acc, width=2)
    d.text((790, 795), "Order on WhatsApp", font=font(SANS, 26), fill=txt, anchor="mm")
    d.text((790, 900), WHATSAPP, font=font(SANS, 22), fill=acc, anchor="mt")
    return img.convert("RGB")


def social_story(slug, n, theme):
    c_in, c_out, txt, acc = theme
    W, H = 1080, 1920
    img = radial((W, H), c_in, c_out, cy=.45, r=.9).convert("RGBA")
    d = ImageDraw.Draw(img)
    spaced(d, (W // 2, 170), "BIN SHAFI PERFUMES", font(SANS, 26), acc, 9)
    d.text((W // 2, 230), n["name"].upper(), font=font(CINZEL, 110), fill=txt, anchor="mt")
    spaced(d, (W // 2, 370), n["family"].upper(), font(SANS, 30), acc, 7)
    place_bottle(img, slug, 900, W // 2, 1400)
    d.text((W // 2, 1500), n["top"].split(",")[0] + "  ·  " + n["heart"].split(",")[0] + "  ·  " + n["base"].split(",")[0], font=font(SANS, 34), fill=txt, anchor="mt")
    d.rounded_rectangle((300, 1630, 780, 1730), radius=50, outline=acc, width=3)
    d.text((W // 2, 1680), "Order on WhatsApp", font=font(SANS, 38), fill=txt, anchor="mm")
    d.text((W // 2, 1780), WHATSAPP + "  ·  50 ml", font=font(SANS, 28), fill=acc, anchor="mt")
    return img.convert("RGB")


def main():
    notes = json.load(open(os.path.join(WEB, "notes.json"), encoding="utf-8"))
    for slug, n in notes.items():
        th = THEMES[slug]
        folder = os.path.join(BG, slug)
        notes_card(slug, n, th).save(os.path.join(folder, f"{slug}-notes-card.jpg"), quality=92)
        social_square(slug, n, th).save(os.path.join(folder, f"{slug}-social-square.jpg"), quality=92)
        social_story(slug, n, th).save(os.path.join(folder, f"{slug}-social-story.jpg"), quality=90)
        print("done", slug)


if __name__ == "__main__":
    main()
