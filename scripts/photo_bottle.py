"""
Photo-based product images from the real Noble Empire bottle (frame from the client's video).

  python -I scripts/photo_bottle.py branding/web/products.json

The real bottle (glass, crystal cap, gold collar) is cut out of branding/frames/frame-008.png,
upscaled and cleaned, then the official label artwork (with each scent's name) is laid over the
blurry label so text stays crisp. Outputs:
  branding/web/products/<slug>.webp   transparent 4:5 cut-out (cards supply the background)
  branding/web/products/<slug>.jpg    studio shot on black (social / fallback)
  branding/web/hero-bottle.png        transparent Noble Empire for the home hero
NOTE: placeholder until a proper high-resolution product photo is supplied — re-run with that frame.
"""
import json
import os
import sys

from PIL import Image, ImageChops, ImageDraw, ImageEnhance, ImageFilter, ImageOps

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from brand_assets import label_with_name  # noqa: E402  (reuses the official label + name panel)

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
FRAME = os.path.join(ROOT, "branding", "frames", "frame-008.png")
OUT = os.path.join(ROOT, "branding", "web")

K = 4  # working scale vs. the 478x850 frame

# Outline of the real bottle in frame coordinates (measured on frame-008).
CAP = [(175, 97), (287, 97), (316, 132), (285, 201), (190, 201), (159, 132)]
COLLAR = [(191, 199), (287, 199), (281, 214), (278, 238), (292, 247), (292, 254), (185, 254), (185, 247), (199, 238), (196, 214)]
BODY = [(166, 252), (318, 252), (350, 298), (350, 530), (334, 549), (138, 549), (121, 530), (121, 298)]
LABEL_BOX = (127, 274, 347, 544)
LABEL_CHAMFER = 20


def scaled(poly):
    return [(x * K, y * K) for x, y in poly]


def poly_mask(size, polys, blur=1.2):
    m = Image.new("L", size, 0)
    d = ImageDraw.Draw(m)
    for p in polys:
        d.polygon(scaled(p), fill=255)
    return m.filter(ImageFilter.GaussianBlur(blur * K / 2))


def octagon(size, k):
    w, h = size
    m = Image.new("L", size, 0)
    ImageDraw.Draw(m).polygon([(k, 0), (w - k, 0), (w, k), (w, h - k), (w - k, h), (k, h), (0, h - k), (0, k)], fill=255)
    return m


src = Image.open(FRAME).convert("RGB")
big = src.resize((src.width * K, src.height * K), Image.LANCZOS)
big = big.filter(ImageFilter.UnsharpMask(radius=3, percent=90, threshold=2))
SIZE = big.size

# --- crystal cap: neutralise the background seen through it -> clear/frosted crystal
cap_m = poly_mask(SIZE, [CAP])
bb = cap_m.getbbox()
cap = ImageOps.autocontrast(ImageOps.grayscale(big).crop(bb), cutoff=1)
cap_rgb = Image.merge("RGB", [cap.point(lambda v: int(150 + v * 0.42)), cap.point(lambda v: int(154 + v * 0.40)), cap.point(lambda v: int(160 + v * 0.38))])
cap_full = Image.new("RGB", SIZE)
cap_full.paste(cap_rgb, bb[:2])
big = Image.composite(cap_full, big, cap_m)

# --- gold collar: lift and warm slightly
col_m = poly_mask(SIZE, [COLLAR])
gold = ImageEnhance.Contrast(ImageEnhance.Brightness(big).enhance(1.12)).enhance(1.15)
big = Image.composite(gold, big, col_m)

# --- body glass: deepen the scene seen through the glass margins to a neutral smoked tone
body_m = poly_mask(SIZE, [BODY])
smoke = ImageEnhance.Color(ImageEnhance.Brightness(big).enhance(0.95)).enhance(0.12)
big = Image.composite(smoke, big, body_m)

full_m = ImageChops.lighter(ImageChops.lighter(cap_m, col_m), body_m)


def make_bottle(name, sub):
    """Return a transparent RGBA crop of the bottle with the given scent label."""
    im = big.copy().convert("RGBA")
    # label
    lx1, ly1, lx2, ly2 = [v * K for v in LABEL_BOX]
    lw, lh = lx2 - lx1, ly2 - ly1
    lab = label_with_name(name, sub).resize((lw, lh), Image.LANCZOS).convert("RGBA")
    lab = ImageEnhance.Brightness(lab).enhance(0.96)
    lab.putalpha(octagon((lw, lh), LABEL_CHAMFER * K).filter(ImageFilter.GaussianBlur(1.2)))
    im.alpha_composite(lab, (lx1, ly1))
    # glass sheen across the label + edge highlights (it sits behind the glass)
    fx = Image.new("RGBA", SIZE, (0, 0, 0, 0))
    d = ImageDraw.Draw(fx)
    d.polygon(scaled([(129, 276), (160, 276), (129, 330)]), fill=(255, 255, 255, 30))
    d.rectangle((136 * K, 285 * K, 139 * K, 535 * K), fill=(255, 255, 255, 40))
    d.line(scaled([(166, 253), (318, 253)]), fill=(255, 255, 255, 120), width=2 * K // 2)
    d.line(scaled([(121, 300), (121, 529)]), fill=(255, 255, 255, 90), width=K)
    d.line(scaled([(350, 300), (350, 529)]), fill=(255, 255, 255, 60), width=K)
    d.line(scaled([(140, 548), (332, 548)]), fill=(255, 255, 255, 110), width=K)
    fx = fx.filter(ImageFilter.GaussianBlur(K * 0.8))
    im.alpha_composite(fx)
    im.putalpha(full_m)
    x1, y1, x2, y2 = full_m.getbbox()
    return im.crop((x1, y1, x2, y2))


def cutout(bottle, W=1000, H=1250, fill=0.70):
    canvas = Image.new("RGBA", (W, H), (0, 0, 0, 0))
    b = bottle.copy()
    b.thumbnail((int(W * 0.66), int(H * fill)), Image.LANCZOS)
    x, y = (W - b.width) // 2, int(H * 0.86) - b.height
    sh = Image.new("L", (W, H), 0)
    ImageDraw.Draw(sh).ellipse((x + b.width * 0.06, y + b.height - 22, x + b.width * 0.94, y + b.height + 22), fill=150)
    sh = sh.filter(ImageFilter.GaussianBlur(20))
    shadow = Image.new("RGBA", (W, H), (0, 0, 0, 0))
    shadow.putalpha(sh)
    canvas.alpha_composite(shadow)
    # faint floor reflection
    ref = b.transpose(Image.FLIP_TOP_BOTTOM).crop((0, 0, b.width, int(b.height * 0.18)))
    fade = Image.linear_gradient("L").resize(ref.size).point(lambda v: int((255 - v) * 0.22))
    ref.putalpha(ImageChops.multiply(ref.getchannel("A"), fade))
    canvas.alpha_composite(ref, (x, y + b.height))
    canvas.alpha_composite(b, (x, y))
    return canvas


def studio(cut, W=1000, H=1250):
    bg = Image.new("RGB", (W, H))
    d = ImageDraw.Draw(bg)
    for yy in range(H):
        t = yy / H
        d.line((0, yy, W, yy), fill=(int(30 - 22 * t), int(27 - 19 * t), int(23 - 16 * t)))
    glow = Image.new("L", (W, H), 0)
    ImageDraw.Draw(glow).ellipse((W * .1, H * .12, W * .9, H * .8), fill=110)
    glow = glow.filter(ImageFilter.GaussianBlur(140))
    bg = Image.composite(Image.new("RGB", (W, H), (150, 112, 50)), bg, glow).convert("RGBA")
    bg.alpha_composite(cut)
    return bg.convert("RGB")


if __name__ == "__main__":
    os.makedirs(os.path.join(OUT, "products"), exist_ok=True)
    products = json.load(open(sys.argv[1], encoding="utf-8")) if len(sys.argv) > 1 else []
    for p in products:
        btl = make_bottle(p["name"], p.get("sub", "Eau de Parfum"))
        cut = cutout(btl)
        cut.save(os.path.join(OUT, "products", p["slug"] + ".webp"), quality=90, method=6)
        studio(cut).save(os.path.join(OUT, "products", p["slug"] + ".jpg"), quality=88, optimize=True, progressive=True)
        print("photo", p["slug"])
    hero = make_bottle("Noble Empire", "Eau de Parfum")
    hero.save(os.path.join(OUT, "hero-bottle.png"), optimize=True)
    print("done")
