"""
Premium product scenes: the client's real bottle (cut out of their campaign render) placed in
procedurally built studio sets - podium, sunlit arch, spotlight with glossy floor, satin drape, gold bokeh.

  python -I scripts/scenes_pro.py            (needs branding/web/backgrounds/<slug>/<slug>-cutout.png from backgrounds.py)

Output: branding/web/pro/<slug>/<slug>-<scene>.jpg   1600x2000 (4:5, product pages)
        branding/web/pro/<slug>/<slug>-<scene>-wide.jpg   2400x1350 (16:9, home hero / banners; bottle on the right)
        branding/web/pro/contact-sheet.jpg
"""
import math
import os
import random

import numpy as np
from PIL import Image, ImageChops, ImageDraw, ImageEnhance, ImageFilter

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
WEB = os.path.join(ROOT, "branding", "web")
CUT = os.path.join(WEB, "backgrounds")
OUT = os.path.join(WEB, "pro")
GOLD = (214, 176, 92)

# per bottle: three scenes and an accent colour for tinted sets
PLAN = {
    "zevaro":        {"accent": (176, 104, 40),  "scenes": ["podium-noir", "arch-sunlit", "spotlight-gloss"]},
    "velora":        {"accent": (214, 150, 160), "scenes": ["arch-sunlit", "satin-drape", "podium-noir"]},
    "silver-edge":   {"accent": (40, 110, 128),  "scenes": ["spotlight-gloss", "satin-drape", "arch-sunlit"]},
    "black-monarch": {"accent": (92, 76, 60),    "scenes": ["podium-noir", "gold-bokeh", "spotlight-gloss"]},
    "noble-empire":  {"accent": (130, 30, 48),   "scenes": ["satin-drape", "podium-noir", "gold-bokeh"]},
}


# ---------- primitives ----------
def to_img(arr):
    return Image.fromarray(np.clip(arr, 0, 255).astype("uint8"))


def gradient_radial(size, c_in, c_out, cx=.5, cy=.4, rx=.8, ry=.9):
    w, h = size
    yy, xx = np.mgrid[0:h, 0:w]
    d = np.sqrt(((xx / w - cx) / rx) ** 2 + ((yy / h - cy) / ry) ** 2)
    t = np.clip(d, 0, 1)[..., None]
    c1, c2 = np.array(c_in, float), np.array(c_out, float)
    return to_img(c1 + (c2 - c1) * t ** 1.2).convert("RGBA")


def gradient_linear(size, c_top, c_bot):
    w, h = size
    t = np.linspace(0, 1, h)[:, None, None]
    c1, c2 = np.array(c_top, float), np.array(c_bot, float)
    return to_img(np.broadcast_to(c1 + (c2 - c1) * t, (h, w, 3))).convert("RGBA")


def additive(base, layer, strength=1.0):
    """Screen-like additive blend of an RGB layer onto base (RGBA)."""
    a = np.asarray(base.convert("RGB"), float)
    b = np.asarray(layer.convert("RGB"), float) * strength
    out = 255 - (255 - a) * (255 - np.clip(b, 0, 255)) / 255
    return to_img(out).convert("RGBA")


def bokeh(size, rnd, n=34, color=GOLD, rmin=18, rmax=90, region=None):
    w, h = size
    layer = Image.new("RGB", size, (0, 0, 0))
    d = ImageDraw.Draw(layer)
    x0, y0, x1, y1 = region or (0, 0, w, h)
    for _ in range(n):
        r = rnd.randint(rmin, rmax)
        x, y = rnd.randint(x0, x1), rnd.randint(y0, y1)
        k = rnd.uniform(.25, .85)
        c = tuple(int(v * k) for v in color)
        d.ellipse((x - r, y - r, x + r, y + r), fill=c)
        d.ellipse((x - r, y - r, x + r, y + r), outline=tuple(int(v * min(1, k * 1.5)) for v in color), width=2)
    return layer.filter(ImageFilter.GaussianBlur(5))


def dust(size, rnd, n=260, color=(255, 232, 170), region=None):
    w, h = size
    layer = Image.new("RGB", size, (0, 0, 0))
    d = ImageDraw.Draw(layer)
    x0, y0, x1, y1 = region or (0, 0, w, h)
    for _ in range(n):
        x, y = rnd.randint(x0, x1), rnd.randint(y0, y1)
        r = rnd.choice([1, 1, 2, 2, 3, 4])
        k = rnd.uniform(.35, 1)
        d.ellipse((x - r, y - r, x + r, y + r), fill=tuple(int(c * k) for c in color))
    return Image.blend(layer, layer.filter(ImageFilter.GaussianBlur(2.2)), .5)


def beam(size, apex, spread, length, strength=95, tint=(255, 238, 200)):
    w, h = size
    layer = Image.new("L", size, 0)
    d = ImageDraw.Draw(layer)
    ax, ay = apex
    d.polygon([(ax - 20, ay), (ax + 20, ay), (ax + spread, ay + length), (ax - spread, ay + length)], fill=strength)
    layer = layer.filter(ImageFilter.GaussianBlur(40))
    # fade along the beam
    fade = np.linspace(1, .15, h)[:, None]
    arr = np.asarray(layer, float) * fade
    rgb = np.stack([arr * tint[0] / 255, arr * tint[1] / 255, arr * tint[2] / 255], -1)
    return to_img(rgb)


def vignette(img, s=.45):
    w, h = img.size
    yy, xx = np.mgrid[0:h, 0:w]
    d = np.sqrt(((xx / w - .5) / .75) ** 2 + ((yy / h - .5) / .8) ** 2)
    m = 1 - np.clip(d - .45, 0, 1) * s * 1.6
    a = np.asarray(img.convert("RGB"), float) * m[..., None]
    return to_img(a).convert("RGBA")


def grain(img, amount=5):
    a = np.asarray(img.convert("RGB"), float)
    n = np.random.default_rng(3).normal(0, amount, a.shape[:2])[..., None]
    return to_img(a + n).convert("RGBA")


def shadow_ellipse(canvas, cx, cy, rx, ry, opacity=.65, blur=30):
    sh = Image.new("L", canvas.size, 0)
    ImageDraw.Draw(sh).ellipse((cx - rx, cy - ry, cx + rx, cy + ry), fill=255)
    sh = sh.filter(ImageFilter.GaussianBlur(blur)).point(lambda v: int(v * opacity))
    canvas.paste(Image.new("RGBA", canvas.size, (0, 0, 0, 255)), (0, 0), sh)


def reflection(canvas, bottle, x, base_y, strength=.30, length=.40, blur=2.5):
    ref = bottle.transpose(Image.FLIP_TOP_BOTTOM)
    keep = int(ref.height * length)
    ref = ref.crop((0, 0, ref.width, keep))
    fade = np.linspace(strength, 0, keep)[:, None]
    alpha = np.asarray(ref.getchannel("A"), float) * fade
    ref.putalpha(Image.fromarray(alpha.astype("uint8")))
    ref = ref.filter(ImageFilter.GaussianBlur(blur))
    canvas.alpha_composite(ref, (x, base_y + 3))


def rim_glow(canvas, bottle, x, y, color, radius=60, strength=.55):
    pad = radius * 3
    big = Image.new("L", (bottle.width + pad * 2, bottle.height + pad * 2), 0)
    big.paste(bottle.getchannel("A"), (pad, pad))
    a = big.filter(ImageFilter.MaxFilter(9)).filter(ImageFilter.GaussianBlur(radius)).point(lambda v: int(v * strength))
    g = Image.new("RGBA", big.size, color + (255,))
    g.putalpha(a)
    layer = Image.new("RGBA", canvas.size, (0, 0, 0, 0))
    layer.alpha_composite(g, (x - pad, y - pad)) if (x - pad >= 0 and y - pad >= 0) else layer.paste(g, (x - pad, y - pad))
    canvas.alpha_composite(layer)


def veins(size, rnd, count=8, color=GOLD, alpha=(60, 150)):
    w, h = size
    v = Image.new("RGBA", size, (0, 0, 0, 0))
    d = ImageDraw.Draw(v)
    for _ in range(count):
        x, y = rnd.randint(0, w), rnd.randint(0, h)
        ang = rnd.uniform(0, 6.28)
        for _s in range(rnd.randint(10, 22)):
            nx, ny = x + math.cos(ang) * rnd.randint(25, 60), y + math.sin(ang) * rnd.randint(25, 60)
            d.line([(x, y), (nx, ny)], fill=color + (rnd.randint(*alpha),), width=rnd.choice([1, 1, 2]))
            x, y, ang = nx, ny, ang + rnd.uniform(-.6, .6)
    return v.filter(ImageFilter.GaussianBlur(.7))


def grade_bottle(b):
    rgb = b.convert("RGB")
    rgb = ImageEnhance.Contrast(rgb).enhance(1.06)
    rgb = ImageEnhance.Sharpness(rgb).enhance(1.35)
    out = rgb.convert("RGBA")
    out.putalpha(b.getchannel("A"))
    return out


def load_bottle(slug, height):
    b = Image.open(os.path.join(CUT, slug, f"{slug}-cutout.png")).convert("RGBA")
    w = int(b.width * height / b.height)
    return grade_bottle(b.resize((w, height), Image.LANCZOS))


# ---------- scenes (all draw into a canvas of the given size; bottle centre x passed in) ----------
def podium(canvas, cx, top_y, rx, ry, height, rnd, body=(22, 20, 18)):
    w, h = canvas.size
    bw = rx * 2
    # side with cylindrical shading + marble veins
    side = Image.new("RGBA", (bw, height), body + (255,))
    xs = np.linspace(0, math.pi, bw)
    shade = (.35 + .85 * np.sin(xs) ** 1.4)[None, :, None]
    arr = np.asarray(side.convert("RGB"), float) * shade
    side = to_img(arr).convert("RGBA")
    side.alpha_composite(veins((bw, height), rnd, 6, alpha=(40, 110)))
    mask = Image.new("L", (bw, height + ry * 2), 0)
    md = ImageDraw.Draw(mask)
    md.rectangle((0, ry, bw, height + ry), fill=255)
    md.ellipse((0, height, bw, height + ry * 2), fill=255)
    full = Image.new("RGBA", (bw, height + ry * 2), (0, 0, 0, 0))
    full.paste(side, (0, ry))
    full.paste(side.crop((0, height - ry, bw, height)), (0, height))
    full.putalpha(mask)
    canvas.alpha_composite(full, (cx - rx, top_y))
    d = ImageDraw.Draw(canvas)
    # top surface (glossy dark marble) + gold edge rings
    top = Image.new("RGBA", (bw, ry * 2), (0, 0, 0, 0))
    tm = Image.new("L", (bw, ry * 2), 0)
    ImageDraw.Draw(tm).ellipse((0, 0, bw - 1, ry * 2 - 1), fill=255)
    tg = gradient_radial((bw, ry * 2), (58, 52, 46), (14, 12, 11), cy=.4)
    tg.alpha_composite(veins((bw, ry * 2), rnd, 3, alpha=(50, 120)))
    top.paste(tg, (0, 0), tm)
    canvas.alpha_composite(top, (cx - rx, top_y))
    d.ellipse((cx - rx, top_y, cx + rx, top_y + ry * 2), outline=GOLD, width=5)
    d.arc((cx - rx, top_y + height, cx + rx, top_y + height + ry * 2), 0, 180, fill=GOLD, width=5)
    band = top_y + int(height * .12)
    d.arc((cx - rx, band, cx + rx, band + ry * 2), 0, 180, fill=(170, 138, 70), width=3)


def scene_podium_noir(slug, size, accent, rnd, wide=False):
    w, h = size
    bg = gradient_radial(size, (62, 50, 38), (6, 5, 5), cx=.5 if not wide else .68, cy=.35, rx=.7, ry=.85)
    # thin gold arch lines behind
    d = ImageDraw.Draw(bg)
    acx = int(w * (.5 if not wide else .68))
    for i, off in enumerate((0, 36)):
        r = int(h * (.34 + .0 * i)) if wide else int(w * .34)
        d.arc((acx - r - off, int(h * .08) - off, acx + r + off, int(h * .08) + 2 * r + off), 180, 360, fill=GOLD + (), width=3)
        d.line([(acx - r - off, int(h * .08) + r), (acx - r - off, int(h * .88))], fill=GOLD, width=3)
        d.line([(acx + r + off, int(h * .08) + r), (acx + r + off, int(h * .88))], fill=GOLD, width=3)
    bg = bg.filter(ImageFilter.GaussianBlur(1.2))
    bg = additive(bg, bokeh(size, rnd, 30, region=(0, 0, w, int(h * .7))), .55)
    bg = additive(bg, beam(size, (acx, 0), int(w * .16), int(h * .85), 70))
    # floor
    floor = gradient_linear((w, int(h * .2)), (20, 17, 14), (4, 4, 4))
    bg.alpha_composite(floor, (0, int(h * .8)))
    return bg, acx


def build(slug, scene, size, wide=False):
    rnd = random.Random(hash((slug, scene)) % 10 ** 6)
    w, h = size
    accent = PLAN[slug]["accent"]
    bottle_h = int(h * (.53 if not wide else .66))
    b = load_bottle(slug, bottle_h)
    cx = int(w * (.5 if not wide else .70))
    if scene == "podium-noir":
        canvas, _ = scene_podium_noir(slug, size, accent, rnd, wide)
        prx, pry = int(b.width * .85), int(b.width * .13)
        ptop = int(h * (.62 if not wide else .70))
        shadow_ellipse(canvas, cx, ptop + int(h * .30), int(prx * 1.15), int(pry * 1.2), .7, 45)
        podium(canvas, cx, ptop, prx, pry, int(h * (.26 if not wide else .20)), rnd)
        by = ptop + pry - 4
        rim_glow(canvas, b, cx - b.width // 2, by - b.height, GOLD, 70, .55)
        shadow_ellipse(canvas, cx, by, b.width // 2 + 10, 16, .8, 14)
        canvas.alpha_composite(b, (cx - b.width // 2, by - b.height))
        canvas = additive(canvas, dust(size, rnd, 220, region=(int(w * .15), 0, int(w * .85), int(h * .75))), .8)
    elif scene == "arch-sunlit":
        canvas = gradient_linear(size, (240, 228, 208), (214, 196, 168))
        d = ImageDraw.Draw(canvas)
        acx = cx
        r = int(w * (.30 if not wide else .17))
        arch = Image.new("L", size, 0)
        ad = ImageDraw.Draw(arch)
        ad.rectangle((acx - r, int(h * .22) + r, acx + r, int(h * .80)), fill=255)
        ad.ellipse((acx - r, int(h * .22), acx + r, int(h * .22) + 2 * r), fill=255)
        glow = gradient_radial(size, (255, 246, 226), (226, 190, 140), cx=acx / w, cy=.45, rx=.35, ry=.5)
        canvas.paste(glow, (0, 0), arch.filter(ImageFilter.GaussianBlur(2)))
        d.arc((acx - r, int(h * .22), acx + r, int(h * .22) + 2 * r), 180, 360, fill=(190, 150, 90), width=4)
        # sun beam from the upper left
        sun = Image.new("L", size, 0)
        sd = ImageDraw.Draw(sun)
        sd.polygon([(-100, int(h * .05)), (int(w * .35), int(h * .0)), (int(w * .95), int(h * .85)), (int(w * .30), int(h * .95))], fill=70)
        sun = sun.filter(ImageFilter.GaussianBlur(70))
        canvas = additive(canvas, Image.merge("RGB", [sun.point(lambda v: v), sun.point(lambda v: int(v * .92)), sun.point(lambda v: int(v * .7))]), 1.0)
        # table
        ty = int(h * (.74 if not wide else .80))
        table = gradient_linear((w, h - ty), (205, 182, 150), (150, 124, 94))
        canvas.alpha_composite(table, (0, ty))
        ImageDraw.Draw(canvas).line([(0, ty), (w, ty)], fill=(235, 220, 195), width=3)
        by = ty + int(h * .05)
        shadow_ellipse(canvas, cx + 40, by, b.width // 2 + 70, 28, .55, 26)
        # long soft shadow cast to the right
        sh = Image.new("L", size, 0)
        ImageDraw.Draw(sh).polygon([(cx - b.width // 3, by), (cx + b.width // 3, by), (cx + int(b.width * 1.9), by + 40), (cx + int(b.width * 1.1), by + 10)], fill=120)
        canvas.paste(Image.new("RGBA", size, (60, 40, 20, 255)), (0, 0), sh.filter(ImageFilter.GaussianBlur(22)))
        reflection(canvas, b, cx - b.width // 2, by, .16, .22, 3)
        canvas.alpha_composite(b, (cx - b.width // 2, by - b.height))
        canvas = additive(canvas, dust(size, rnd, 90, color=(255, 240, 200), region=(int(w * .2), int(h * .1), int(w * .8), int(h * .7))), .5)
    elif scene == "spotlight-gloss":
        canvas = gradient_radial(size, (60, 58, 56), (5, 5, 5), cx=cx / w, cy=.45, rx=.55, ry=.7)
        canvas = additive(canvas, beam(size, (cx, 0), int(w * .20), int(h * .85), 120, (255, 244, 220)))
        fy = int(h * (.70 if not wide else .76))
        floor = gradient_linear((w, h - fy), (30, 28, 26), (3, 3, 3))
        canvas.alpha_composite(floor, (0, fy))
        pool = gradient_radial(size, (255, 236, 190), (0, 0, 0), cx=cx / w, cy=fy / h + .02, rx=.22, ry=.06)
        canvas = additive(canvas, pool, .45)
        by = fy + int(h * .045)
        shadow_ellipse(canvas, cx, by, b.width // 2, 14, .85, 12)
        reflection(canvas, b, cx - b.width // 2, by, .38, .45)
        rim_glow(canvas, b, cx - b.width // 2, by - b.height, (255, 226, 160), 60, .45)
        canvas.alpha_composite(b, (cx - b.width // 2, by - b.height))
        canvas = additive(canvas, dust(size, rnd, 300, region=(int(w * .25), 0, int(w * .75), int(h * .8))), .9)
    elif scene == "satin-drape":
        yy, xx = np.mgrid[0:h, 0:w]
        wave = (np.sin(xx / w * 9 + yy / h * 3.4) * .5 + np.sin(xx / w * 17 - yy / h * 2.2) * .25 + np.sin(yy / h * 6 + xx / w * 4) * .25)
        base = np.array(accent, float)
        lum = (.55 + .45 * wave)[..., None]
        arr = base * lum * 1.15 + np.array([14, 10, 10])
        canvas = to_img(arr).convert("RGBA")
        canvas = Image.blend(canvas, gradient_radial(size, tuple(min(255, int(c * 1.5)) for c in accent), (4, 3, 4), cx=cx / w, cy=.42, rx=.8, ry=.9), .55)
        canvas = canvas.filter(ImageFilter.GaussianBlur(3))
        sheen = beam(size, (int(w * .1), 0), int(w * .25), int(h * .95), 60, (255, 230, 220))
        canvas = additive(canvas, sheen, .6)
        ty = int(h * (.74 if not wide else .80))
        shelf = gradient_linear((w, h - ty), tuple(int(c * .55) for c in accent), (6, 4, 4))
        canvas.alpha_composite(shelf, (0, ty))
        ImageDraw.Draw(canvas).line([(0, ty), (w, ty)], fill=GOLD, width=2)
        by = ty + int(h * .045)
        shadow_ellipse(canvas, cx, by, b.width // 2 + 20, 16, .85, 14)
        reflection(canvas, b, cx - b.width // 2, by, .26, .32)
        rim_glow(canvas, b, cx - b.width // 2, by - b.height, GOLD, 60, .45)
        canvas.alpha_composite(b, (cx - b.width // 2, by - b.height))
        canvas = additive(canvas, bokeh(size, rnd, 16, rmin=10, rmax=40, region=(0, 0, w, int(h * .7))), .35)
        canvas = additive(canvas, dust(size, rnd, 160, region=(int(w * .1), 0, int(w * .9), int(h * .8))), .7)
    else:  # gold-bokeh
        canvas = gradient_radial(size, (120, 82, 30), (14, 9, 4), cx=cx / w, cy=.4, rx=.8, ry=.9)
        canvas = additive(canvas, bokeh(size, rnd, 44, GOLD, 14, 110), .85)
        canvas = additive(canvas, bokeh(size, rnd, 20, (255, 236, 180), 8, 36), .6)
        fy = int(h * (.72 if not wide else .78))
        floor = gradient_linear((w, h - fy), (60, 40, 14), (6, 4, 2))
        canvas.alpha_composite(floor, (0, fy))
        ImageDraw.Draw(canvas).line([(0, fy), (w, fy)], fill=(240, 205, 120), width=2)
        by = fy + int(h * .04)
        shadow_ellipse(canvas, cx, by, b.width // 2 + 10, 14, .85, 12)
        reflection(canvas, b, cx - b.width // 2, by, .34, .42)
        rim_glow(canvas, b, cx - b.width // 2, by - b.height, (255, 214, 130), 70, .6)
        canvas.alpha_composite(b, (cx - b.width // 2, by - b.height))
        canvas = additive(canvas, dust(size, rnd, 320, region=(0, 0, w, int(h * .85))), .9)
    canvas = vignette(canvas, .35 if scene != "arch-sunlit" else .18)
    canvas = grain(canvas, 3.5)
    return canvas.convert("RGB")


def main(slugs=None, sizes=None):
    os.makedirs(OUT, exist_ok=True)
    thumbs = []
    for slug, plan in PLAN.items():
        if slugs and slug not in slugs:
            continue
        folder = os.path.join(OUT, slug)
        os.makedirs(folder, exist_ok=True)
        row = []
        for scene in plan["scenes"]:
            img = build(slug, scene, (1600, 2000))
            img.save(os.path.join(folder, f"{slug}-{scene}.jpg"), quality=90, optimize=True)
            t = img.copy()
            t.thumbnail((320, 400))
            row.append(t)
        thumbs.append(row)
        print("done", slug)
    if thumbs:
        sheet = Image.new("RGB", (len(thumbs[0]) * 320, len(thumbs) * 400), (30, 30, 30))
        for r, row in enumerate(thumbs):
            for c, t in enumerate(row):
                sheet.paste(t, (c * 320, r * 400))
        sheet.save(os.path.join(OUT, "contact-sheet.jpg"), quality=88)


if __name__ == "__main__":
    import sys
    main(sys.argv[1:] or None)
