"""
Product images on different backgrounds.

  python -I scripts/backgrounds.py        (needs branding/web/scenes/<slug>-single.jpg from singles.py)

Cuts each bottle out of its single-bottle photo (all five bottles share one silhouette, so the mask is
a fixed polygon), then places it on several backgrounds with a contact shadow.

Output: branding/web/backgrounds/<slug>/<slug>-<background>.jpg  (1200x1500, 4:5)
        branding/web/backgrounds/<slug>/<slug>-cutout.png        (transparent)
        branding/web/backgrounds/contact-sheet.jpg
"""
import os

from PIL import Image, ImageChops, ImageDraw, ImageFilter

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
WEB = os.path.join(ROOT, "branding", "web")
SC = os.path.join(WEB, "scenes")
OUT = os.path.join(WEB, "backgrounds")
SLUGS = ["zevaro", "velora", "silver-edge", "black-monarch", "noble-empire"]

K = 1060 / 578  # polygon coordinates were measured on a 578 px wide preview
BODY = [(91, 277), (442, 277), (494, 343), (494, 740), (450, 804), (99, 804), (45, 740), (45, 343)]
NECK = [(158, 172), (368, 172), (372, 282), (160, 282)]
CAP = [(150, 18), (370, 18), (398, 92), (372, 176), (150, 176), (124, 92)]
W, H = 1200, 1500


NCORE = [(178, 176), (345, 176), (352, 282), (172, 282)]   # collar centre, always opaque
CORE = [(178, 30), (345, 30), (365, 100), (345, 176), (178, 176), (160, 100)]   # crystal centre, always opaque


def _poly_mask(size, polys, ss=3):
    m = Image.new("L", (size[0] * ss, size[1] * ss), 0)
    d = ImageDraw.Draw(m)
    for poly in polys:
        d.polygon([(x * K * ss, y * K * ss) for x, y in poly], fill=255)
    return m.resize(size, Image.LANCZOS)


def cutout(slug):
    import numpy as np
    im = Image.open(os.path.join(SC, f"{slug}-single.jpg")).convert("RGB")
    solid = _poly_mask(im.size, (BODY,))
    neck = _poly_mask(im.size, (NECK,))
    ncore = _poly_mask(im.size, (NCORE,))
    cap = _poly_mask(im.size, (CAP,))
    core = _poly_mask(im.size, (CORE,))
    # inside the cap, dark brown backdrop pixels become transparent; the glass keeps its bright facets
    a = np.asarray(im).astype(float)
    lum = 0.299 * a[..., 0] + 0.587 * a[..., 1] + 0.114 * a[..., 2]
    glass = Image.fromarray(np.clip((lum - 60) / 50, 0, 1).__mul__(255).astype("uint8")).filter(ImageFilter.GaussianBlur(1.5))
    cap_alpha = ImageChops.multiply(ImageChops.lighter(glass, core), cap)
    neck_alpha = ImageChops.multiply(ImageChops.lighter(glass, ncore), neck)
    m = ImageChops.lighter(ImageChops.lighter(solid, cap_alpha), neck_alpha).filter(ImageFilter.MinFilter(3)).filter(ImageFilter.GaussianBlur(1.1))
    rgba = im.convert("RGBA")
    rgba.putalpha(m)
    return rgba.crop(rgba.getbbox())


def radial(c_in, c_out, cx=.5, cy=.42, r=.85):
    small = Image.new("RGB", (120, 150))
    px = small.load()
    for y in range(150):
        for x in range(120):
            d = (((x / 120 - cx) * 1.0) ** 2 + ((y / 150 - cy) * 0.8) ** 2) ** .5 / r
            t = min(1, d)
            px[x, y] = tuple(int(c_in[i] + (c_out[i] - c_in[i]) * t) for i in range(3))
    return small.resize((W, H), Image.BICUBIC)


def marble():
    """Black marble with fine gold veins (generated, seeded so it is repeatable)."""
    import random
    rnd = random.Random(11)
    base = radial((38, 34, 30), (6, 5, 5), cy=.4, r=.9)
    veins = Image.new("RGBA", (W, H), (0, 0, 0, 0))
    d = ImageDraw.Draw(veins)
    for _ in range(9):
        x, y = rnd.choice([(rnd.randint(0, W), 0), (0, rnd.randint(0, H)), (W, rnd.randint(0, H))])
        ang = rnd.uniform(.9, 2.2) if y == 0 else rnd.uniform(-.5, .5) + (0 if x == 0 else 3.14)
        import math
        for _s in range(rnd.randint(18, 30)):
            nx = x + math.cos(ang) * rnd.randint(30, 70)
            ny = y + math.sin(ang) * rnd.randint(30, 70)
            d.line([(x, y), (nx, ny)], fill=(214, 176, 92, rnd.randint(70, 170)), width=rnd.choice([1, 2, 2, 3]))
            if rnd.random() < .18:  # branch
                bx, by = nx + rnd.randint(-70, 70), ny + rnd.randint(-70, 70)
                d.line([(nx, ny), (bx, by)], fill=(214, 176, 92, 90), width=1)
            x, y = nx, ny
            ang += rnd.uniform(-.55, .55)
    glow = veins.filter(ImageFilter.GaussianBlur(5))
    out = base.convert("RGBA")
    out.alpha_composite(glow)
    out.alpha_composite(veins.filter(ImageFilter.GaussianBlur(.6)))
    return out.convert("RGB")


BACKGROUNDS = {
    "ivory-studio":     (lambda: radial((252, 248, 240), (222, 212, 194)), False),
    "pure-white":       (lambda: Image.new("RGB", (W, H), (255, 255, 255)), False),
    "black-marble":     (marble, True),
    "charcoal-spot":    (lambda: radial((78, 74, 70), (14, 13, 12), cy=.4, r=.8), True),
    "gold-glow":        (lambda: radial((240, 206, 130), (104, 70, 24), cy=.45, r=.9), True),
    "blush-rose":       (lambda: radial((250, 226, 224), (214, 170, 172)), False),
    "midnight-emerald": (lambda: radial((34, 86, 70), (6, 24, 20), cy=.4, r=.85), True),
    "sand-dune":        (lambda: radial((238, 218, 186), (190, 152, 104)), False),
}


def compose(bg, bottle, dark):
    canvas = bg.convert("RGBA")
    bh = int(H * .74)
    bw = int(bottle.width * bh / bottle.height)
    b = bottle.resize((bw, bh), Image.LANCZOS)
    x, y = (W - bw) // 2, int(H * .88) - bh
    base_y = y + bh
    # contact shadow
    sh = Image.new("L", (W, H), 0)
    ImageDraw.Draw(sh).ellipse((x - 20, base_y - 26, x + bw + 20, base_y + 34), fill=190 if not dark else 230)
    sh = sh.filter(ImageFilter.GaussianBlur(26))
    canvas.paste(Image.new("RGBA", (W, H), (0, 0, 0, 255)), (0, 0), sh.point(lambda v: int(v * .55)))
    # soft reflection on dark backgrounds
    if dark:
        ref = b.transpose(Image.FLIP_TOP_BOTTOM)
        fade = Image.linear_gradient("L").resize((bw, bh)).transpose(Image.FLIP_TOP_BOTTOM)
        fade = fade.point(lambda v: int(v * .22))
        ref.putalpha(ImageChops.multiply(ref.getchannel("A"), fade))
        canvas.alpha_composite(ref.crop((0, 0, bw, int(bh * .22))), (x, base_y + 2))
    canvas.alpha_composite(b, (x, y))
    return canvas.convert("RGB")


def main():
    os.makedirs(OUT, exist_ok=True)
    thumbs = []
    for slug in SLUGS:
        folder = os.path.join(OUT, slug)
        os.makedirs(folder, exist_ok=True)
        b = cutout(slug)
        b.save(os.path.join(folder, f"{slug}-cutout.png"))
        row = []
        for name, (make, dark) in BACKGROUNDS.items():
            img = compose(make(), b, dark)
            img.save(os.path.join(folder, f"{slug}-{name}.jpg"), quality=92, optimize=True)
            t = img.copy()
            t.thumbnail((240, 300))
            row.append(t)
        thumbs.append(row)
        print("done", slug)
    cols, rows = len(BACKGROUNDS), len(SLUGS)
    tw, th = 240, 300
    sheet = Image.new("RGB", (cols * tw, rows * th), (30, 30, 30))
    for r, row in enumerate(thumbs):
        for c, t in enumerate(row):
            sheet.paste(t, (c * tw, r * th))
    sheet.save(os.path.join(OUT, "contact-sheet.jpg"), quality=88)


if __name__ == "__main__":
    main()
