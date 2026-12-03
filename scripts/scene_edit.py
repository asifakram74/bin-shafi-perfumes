"""
Per-fragrance product photos from the client's campaign image (branding/photos/1.webp, "ZEVARO").

  python -I scripts/scene_edit.py

For each fragrance, the name on the box panel (gold serif) and on the bottle label (white condensed)
is replaced, and the box size line is corrected to the real 30 ml / 1.0 FL.OZ.
Outputs (branding/web/scenes/):
  <slug>-scene.jpg    full 1536x1024 scene (product gallery / social)
  <slug>-square.jpg   1024x1024 crop of box + bottle (product card / featured image)
Also: banner-zevaro.jpg (pic 2 with 30 ml), banner-collection.jpg (pic 3).
"""
import os

from PIL import Image, ImageChops, ImageDraw, ImageFilter, ImageFont, ImageOps

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
PH = os.path.join(ROOT, "branding", "photos")
OUT = os.path.join(ROOT, "branding", "web", "scenes")
os.makedirs(OUT, exist_ok=True)

CINZEL = os.path.join(ROOT, "branding", "fonts", "Cinzel.ttf")
BAHN = "C:/Windows/Fonts/bahnschrift.ttf"
ARIAL = "C:/Windows/Fonts/arial.ttf"

FRAGRANCES = [
    ("Zevaro", "zevaro"),
    ("Velora", "velora"),
    ("Silver Edge", "silver-edge"),
    ("Black Monarch", "black-monarch"),
    ("Noble Empire", "noble-empire"),
]


def font(path, size, variation=None):
    f = ImageFont.truetype(path, size)
    if variation:
        try:
            f.set_variation_by_name(variation)
        except Exception:
            pass
    return f


def erase(img, rect, patch, feather=4):
    """Cover rect with tiles of a clean patch (mirrored to hide seams), feathered in."""
    x1, y1, x2, y2 = rect
    p = img.crop(patch)
    pm = ImageOps.mirror(p)
    fill = Image.new("RGB", (x2 - x1, y2 - y1))
    x, i = 0, 0
    while x < fill.width:
        t = p if i % 2 == 0 else pm
        th = t.resize((t.width, fill.height), Image.BICUBIC)
        fill.paste(th, (x, 0))
        x += t.width
        i += 1
    fill = fill.filter(ImageFilter.GaussianBlur(0.6))
    m = Image.new("L", fill.size, 0)
    ImageDraw.Draw(m).rectangle((feather, feather, fill.width - feather, fill.height - feather), fill=255)
    m = m.filter(ImageFilter.GaussianBlur(feather / 1.5))
    img.paste(fill, (x1, y1), m)


def fit(draw, text, fnt_fn, size, max_w, min_size=14):
    while size > min_size:
        f = fnt_fn(size)
        if draw.textlength(text, font=f) <= max_w:
            return f, size
        size -= 1
    return fnt_fn(min_size), min_size


def gold_text(img, text, cx, cy, size, max_w, tracking=0.04):
    """Bevelled metallic-gold Cinzel text centred at (cx, cy)."""
    d = ImageDraw.Draw(img)
    fn = lambda s: font(CINZEL, s, "Bold")  # noqa: E731
    f, size = fit(d, text, fn, size, max_w)
    S = 3
    fb = fn(size * S)
    # letter-spaced layout
    track = int(size * S * tracking)
    widths = [ImageDraw.Draw(Image.new("L", (1, 1))).textlength(ch, font=fb) for ch in text]
    tw = int(sum(widths) + track * (len(text) - 1))
    asc, desc = fb.getmetrics()
    W, H = tw + 40 * S, asc + desc + 30 * S
    mask = Image.new("L", (W, H), 0)
    md = ImageDraw.Draw(mask)
    x = 20 * S
    for ch, w in zip(text, widths):
        md.text((x, 15 * S), ch, font=fb, fill=255)
        x += w + track
    if tw > max_w * S:
        mask = mask.resize((int(W * max_w * S / tw), H), Image.LANCZOS)
        W = mask.width
    # vertical gold gradient
    grad = Image.new("RGB", (W, H))
    gd = ImageDraw.Draw(grad)
    stops = [(0.0, (120, 82, 28)), (0.30, (238, 204, 120)), (0.48, (255, 236, 170)), (0.62, (214, 166, 76)), (1.0, (130, 90, 30))]
    top = 15 * S + int(asc * 0.25)
    bot = 15 * S + asc
    for y in range(H):
        t = min(1, max(0, (y - top) / max(1, bot - top)))
        for i in range(len(stops) - 1):
            if stops[i][0] <= t <= stops[i + 1][0]:
                a, b = stops[i], stops[i + 1]
                k = (t - a[0]) / (b[0] - a[0])
                c = tuple(int(a[1][j] + (b[1][j] - a[1][j]) * k) for j in range(3))
                break
        gd.line((0, y, W, y), fill=c)
    layer = Image.new("RGBA", (W, H), (0, 0, 0, 0))
    # drop shadow
    sh = mask.filter(ImageFilter.GaussianBlur(2 * S))
    shadow = Image.new("RGBA", (W, H), (0, 0, 0, 0))
    shadow.putalpha(sh.point(lambda v: int(v * 0.8)))
    layer.alpha_composite(shadow, (S, 2 * S))
    # dark rim
    rim = Image.new("RGBA", (W, H), (70, 45, 12, 0))
    rim.putalpha(mask.filter(ImageFilter.MaxFilter(3)))
    layer.alpha_composite(rim)
    body = grad.convert("RGBA")
    body.putalpha(mask)
    layer.alpha_composite(body)
    # top-left highlight (bevel)
    hl = ImageChops.subtract(mask, ImageChops.offset(mask, S, S))
    hil = Image.new("RGBA", (W, H), (255, 246, 210, 0))
    hil.putalpha(hl.point(lambda v: int(v * 0.7)))
    layer.alpha_composite(hil)
    layer = layer.resize((W // S, H // S), Image.LANCZOS)
    img_rgba = img.convert("RGBA")
    img_rgba.alpha_composite(layer, (int(cx - layer.width / 2), int(cy - (15 + (asc / S) * 0.62) - 0)))
    return img_rgba.convert("RGB")


def label_text(img, text, cx, cy, size, max_w):
    """White condensed bold, like the printed bottle label."""
    d = ImageDraw.Draw(img)
    fn = lambda s: font(BAHN, s, "Bold Condensed")  # noqa: E731
    f, size = fit(d, text, fn, size, max_w)
    tw = d.textlength(text, font=f)
    asc, desc = f.getmetrics()
    y = cy - asc * 0.62
    layer = Image.new("RGBA", img.size, (0, 0, 0, 0))
    ld = ImageDraw.Draw(layer)
    ld.text((cx - tw / 2 + 1, y + 2), text, font=f, fill=(0, 0, 0, 200))
    ld.text((cx - tw / 2, y), text, font=f, fill=(236, 236, 236, 255))
    # soft top-down shading to sit in the glossy print
    shade = Image.linear_gradient("L").resize(img.size).point(lambda v: int(v * 0.0))
    out = img.convert("RGBA")
    out.alpha_composite(layer)
    return out.convert("RGB")


def small_text(img, text, x, y, size, color=(214, 168, 88), anchor="la"):
    d = ImageDraw.Draw(img)
    d.text((x, y), text, font=font(ARIAL, size), fill=color, anchor=anchor)


def scene_for(name):
    im = Image.open(os.path.join(PH, "1.webp")).convert("RGB")
    up = name.upper()
    # box panel name
    erase(im, (446, 568, 758, 642), (442, 568, 500, 642))
    im = gold_text(im, up, 606, 605, 58, 292)
    # bottle label name
    erase(im, (900, 750, 1192, 812), (896, 750, 968, 812))
    im = label_text(im, up, 1047, 781, 54, 272)
    # box size line -> 30 ml
    erase(im, (410, 800, 490, 844), (500, 800, 580, 844), feather=3)
    erase(im, (684, 800, 776, 844), (560, 800, 652, 844), feather=3)
    small_text(im, "30ml \u212e", 418, 815, 19)
    small_text(im, "1.0 FL.OZ.", 769, 815, 19, anchor="ra")
    return im


if __name__ == "__main__":
    for name, slug in FRAGRANCES:
        sc = scene_for(name)
        sc.save(os.path.join(OUT, slug + "-scene.jpg"), quality=90, optimize=True, progressive=True)
        sc.crop((246, 0, 1270, 1024)).save(os.path.join(OUT, slug + "-square.jpg"), quality=90, optimize=True, progressive=True)
        print("scene", slug)
    # campaign banners
    b2 = Image.open(os.path.join(PH, "2.webp")).convert("RGB")
    erase(b2, (342, 781, 426, 811), (440, 781, 524, 811), feather=3)
    erase(b2, (570, 781, 652, 811), (446, 781, 528, 811), feather=3)
    small_text(b2, "30 ml ℮", 348, 785, 18)
    small_text(b2, "1.0 FL.OZ.", 647, 785, 18, anchor="ra")
    b2.save(os.path.join(OUT, "banner-zevaro.jpg"), quality=90, optimize=True, progressive=True)
    Image.open(os.path.join(PH, "3.webp")).convert("RGB").save(os.path.join(OUT, "banner-collection.jpg"), quality=90, optimize=True, progressive=True)
    print("done")
