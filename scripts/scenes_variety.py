"""
Varied lifestyle / campaign scenes (like a Google-Images perfume feed) for the 5 Bin Shafi bottles.

  python -I scripts/scenes_variety.py            (needs branding/web/backgrounds/<slug>/<slug>-cutout.png from backgrounds.py)

Every scene is generated procedurally (PIL + numpy) around the real bottle cutout, so the label and
bottle stay exact. Each fragrance gets its own accent tint (from the branding recommendations).

Output: branding/web/variety/<slug>/<slug>-<scene>.jpg   (1200x1500, 4:5)
        branding/web/variety/<slug>-banner.jpg           (1920x800 ad banner)
        branding/web/variety/collection-*.jpg            (all five bottles together)
        branding/web/variety/contact-sheet.jpg
"""
import math
import os
import random

import numpy as np
from PIL import Image, ImageChops, ImageDraw, ImageFilter, ImageFont

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
WEB = os.path.join(ROOT, "branding", "web")
SRC = os.path.join(WEB, "backgrounds")
OUT = os.path.join(WEB, "variety")
FONT = os.path.join(ROOT, "branding", "fonts", "Cinzel.ttf")
W, H = 1200, 1500

SLUGS = ["zevaro", "velora", "silver-edge", "black-monarch", "noble-empire"]
NAMES = {"zevaro": "ZEVARO", "velora": "VELORA", "silver-edge": "SILVER EDGE", "black-monarch": "BLACK MONARCH", "noble-empire": "NOBLE EMPIRE"}
# accent tint per fragrance: (main, light, dark)
TINT = {
    "zevaro":        ((185, 119, 46), (240, 196, 120), (70, 38, 10)),
    "velora":        ((201, 138, 150), (248, 214, 218), (92, 36, 52)),
    "silver-edge":   ((120, 150, 190), (214, 232, 248), (24, 44, 78)),
    "black-monarch": ((107, 42, 36), (214, 150, 120), (30, 10, 8)),
    "noble-empire":  ((140, 59, 90), (232, 176, 196), (48, 14, 34)),
}


# ---------------------------------------------------------------- helpers
def lerp(a, b, t):
    return tuple(int(a[i] + (b[i] - a[i]) * t) for i in range(3))


def vgrad(stops, size=(W, H)):
    """vertical gradient; stops = [(pos 0..1, (r,g,b)), ...]"""
    w, h = size
    col = np.zeros((h, 3), float)
    ys = np.linspace(0, 1, h)
    for c in range(3):
        col[:, c] = np.interp(ys, [s[0] for s in stops], [s[1][c] for s in stops])
    return Image.fromarray(np.repeat(col[:, None, :], w, 1).astype("uint8"))


def radial(c_in, c_out, cx=.5, cy=.4, r=.8, size=(W, H), squash=.8):
    w, h = size
    ys, xs = np.mgrid[0:h, 0:w]
    d = np.sqrt(((xs / w - cx)) ** 2 + ((ys / h - cy) * squash * h / w * 1.25) ** 2) / r
    t = np.clip(d, 0, 1)[..., None]
    a = np.array(c_in, float)
    b = np.array(c_out, float)
    return Image.fromarray((a + (b - a) * t).astype("uint8"))


def fbm(w, h, seed, octs=5, base=3):
    rng = np.random.default_rng(seed)
    out = np.zeros((h, w), float)
    amp, tot = 1.0, 0.0
    for o in range(octs):
        g = base * 2 ** o
        arr = rng.random((g, max(2, int(g * w / h)))).astype("float32")
        out += np.asarray(Image.fromarray(arr).resize((w, h), Image.BICUBIC)) * amp
        tot += amp
        amp *= .5
    out /= tot
    return (out - out.min()) / (out.max() - out.min())


def grain(img, amount=10, seed=1):
    a = np.asarray(img.convert("RGB")).astype(float)
    n = np.random.default_rng(seed).normal(0, amount, a.shape[:2])[..., None]
    return Image.fromarray(np.clip(a + n, 0, 255).astype("uint8"))


def vignette(img, strength=.45):
    w, h = img.size
    ys, xs = np.mgrid[0:h, 0:w]
    d = np.sqrt(((xs / w - .5) * 1.1) ** 2 + ((ys / h - .5)) ** 2)
    f = 1 - np.clip((d - .25) / .65, 0, 1) ** 1.6 * strength
    a = np.asarray(img.convert("RGB")).astype(float) * f[..., None]
    return Image.fromarray(a.astype("uint8"))


def screen(base, layer):
    return ImageChops.screen(base.convert("RGB"), layer.convert("RGB"))


def glow_layer(size, draw_fn, blur):
    m = Image.new("RGB", size, (0, 0, 0))
    draw_fn(ImageDraw.Draw(m))
    return m.filter(ImageFilter.GaussianBlur(blur))


def rays(img, origin, angles, color=(255, 236, 190), alpha=26, length=2200, spread=.05, blur=14):
    lay = Image.new("RGB", img.size, (0, 0, 0))
    d = ImageDraw.Draw(lay)
    ox, oy = origin
    k = alpha / 255
    for a in angles:
        p1 = (ox + math.cos(a - spread) * length, oy + math.sin(a - spread) * length)
        p2 = (ox + math.cos(a + spread) * length, oy + math.sin(a + spread) * length)
        d.polygon([origin, p1, p2], fill=tuple(int(c * k * 3) for c in color))
    return screen(img, lay.filter(ImageFilter.GaussianBlur(blur)))


def place(canvas, bottle, cx=.5, base=.88, h=.72, angle=0, shadow=.5, refl=0.0, sh_dx=0, sh_w=1.0, scale_to=None):
    """paste bottle (RGBA) onto canvas (RGB); returns (canvas, bbox)"""
    cw, ch = canvas.size
    bh = int(ch * h)
    bw = int(bottle.width * bh / bottle.height)
    b = bottle.resize((bw, bh), Image.LANCZOS)
    canvas = canvas.convert("RGBA")
    x = int(cw * cx - bw / 2)
    y = int(ch * base - bh)
    by = y + bh
    if shadow:
        sh = Image.new("L", canvas.size, 0)
        ImageDraw.Draw(sh).ellipse((x - 30 + sh_dx - (sh_w - 1) * bw * .3, by - 28, x + bw + 30 + sh_dx + (sh_w - 1) * bw * .6, by + 36), fill=255)
        sh = sh.filter(ImageFilter.GaussianBlur(24)).point(lambda v: int(v * shadow))
        canvas.paste(Image.new("RGBA", canvas.size, (0, 0, 0, 255)), (0, 0), sh)
        tight = Image.new("L", canvas.size, 0)
        ImageDraw.Draw(tight).ellipse((x + 40, by - 10, x + bw - 40, by + 12), fill=255)
        tight = tight.filter(ImageFilter.GaussianBlur(7)).point(lambda v: int(v * min(1, shadow * 1.4)))
        canvas.paste(Image.new("RGBA", canvas.size, (0, 0, 0, 255)), (0, 0), tight)
    if refl:
        r = b.transpose(Image.FLIP_TOP_BOTTOM)
        fade = Image.linear_gradient("L").resize((bw, bh)).transpose(Image.FLIP_TOP_BOTTOM).point(lambda v: int(v * refl))
        r.putalpha(ImageChops.multiply(r.getchannel("A"), fade))
        canvas.alpha_composite(r.crop((0, 0, bw, int(bh * .3))), (x, by + 3))
    if angle:
        rb = b.rotate(angle, resample=Image.BICUBIC, expand=True)
        canvas.alpha_composite(rb, (x - (rb.width - bw) // 2, y - (rb.height - bh) // 2))
    else:
        canvas.alpha_composite(b, (x, y))
    return canvas.convert("RGB"), (x, y, bw, bh)


def petal(color, size=(180, 240), seed=0):
    rnd = random.Random(seed)
    ss = 3
    w, h = size[0] * ss, size[1] * ss
    p = Image.new("RGBA", (w, h), (0, 0, 0, 0))
    d = ImageDraw.Draw(p)
    d.ellipse((w * .08, h * .02, w * .92, h * .98), fill=color + (255,))
    # soft inner light + dark edge for volume
    hi = Image.new("RGBA", (w, h), (0, 0, 0, 0))
    ImageDraw.Draw(hi).ellipse((w * .22, h * .12, w * .62, h * .6), fill=lerp(color, (255, 255, 255), .35) + (150,))
    hi = hi.filter(ImageFilter.GaussianBlur(w * .12))
    p = Image.alpha_composite(p, hi)
    m = p.getchannel("A")
    p.putalpha(ImageChops.multiply(m, Image.new("L", (w, h), 255)))
    return p.resize(size, Image.LANCZOS)


def scatter_petals(img, color, count, rnd, area, blur_far=True, sizes=(.5, 1.4), avoid=None):
    img = img.convert("RGBA")
    x0, y0, x1, y1 = area
    for i in range(count):
        s = rnd.uniform(*sizes)
        col = lerp(color, rnd.choice([(255, 255, 255), (0, 0, 0)]), rnd.uniform(0, .18))
        p = petal(col, (int(160 * s), int(220 * s)), i).rotate(rnd.uniform(0, 360), expand=True, resample=Image.BICUBIC)
        if blur_far and s > 1.15:
            p = p.filter(ImageFilter.GaussianBlur(5))
        x, y = rnd.randint(x0, x1), rnd.randint(y0, y1)
        if avoid and avoid[0] < x < avoid[2] and avoid[1] < y < avoid[3]:
            continue
        img.alpha_composite(p, (x - p.width // 2, y - p.height // 2))
    return img.convert("RGB")


def droplets(img, rnd, count, area, rmax=16, tint=(255, 255, 255)):
    ss = 3
    lay = Image.new("RGBA", (img.width * ss, img.height * ss), (0, 0, 0, 0))
    d = ImageDraw.Draw(lay)
    x0, y0, x1, y1 = area
    for _ in range(count):
        r = rnd.uniform(3, rmax) * ss
        x, y = rnd.randint(x0, x1) * ss, rnd.randint(y0, y1) * ss
        d.ellipse((x - r, y - r, x + r, y + r), fill=tint + (40,), outline=tint + (170,), width=max(1, int(r / 7)))
        d.ellipse((x - r * .55, y - r * .6, x - r * .15, y - r * .2), fill=(255, 255, 255, 230))
    lay = lay.resize(img.size, Image.LANCZOS)
    out = img.convert("RGBA")
    out.alpha_composite(lay)
    return out.convert("RGB")


def citrus(r, rind=(236, 128, 28), flesh=(255, 168, 52)):
    ss = 3
    s = int(r * 2 * ss)
    im = Image.new("RGBA", (s, s), (0, 0, 0, 0))
    d = ImageDraw.Draw(im)
    d.ellipse((0, 0, s, s), fill=rind + (255,))
    d.ellipse((s * .05, s * .05, s * .95, s * .95), fill=(255, 238, 206, 255))
    d.ellipse((s * .09, s * .09, s * .91, s * .91), fill=flesh + (255,))
    for k in range(9):
        a = k * 2 * math.pi / 9
        d.line([(s / 2, s / 2), (s / 2 + math.cos(a) * s * .44, s / 2 + math.sin(a) * s * .44)], fill=(255, 240, 210, 255), width=int(s * .018))
    d.ellipse((s * .46, s * .46, s * .54, s * .54), fill=(255, 240, 210, 255))
    shine = Image.new("RGBA", (s, s), (0, 0, 0, 0))
    ImageDraw.Draw(shine).ellipse((s * .15, s * .12, s * .55, s * .45), fill=(255, 255, 255, 70))
    im = Image.alpha_composite(im, shine.filter(ImageFilter.GaussianBlur(s * .04)))
    return im.resize((s // ss, s // ss), Image.LANCZOS)


def paste_soft(img, obj, xy, shadow=70, blur=14, off=(10, 18)):
    img = img.convert("RGBA")
    sh = Image.new("RGBA", obj.size, (0, 0, 0, 0))
    sh.putalpha(obj.getchannel("A").point(lambda v: int(v * shadow / 255)))
    sh = sh.filter(ImageFilter.GaussianBlur(blur))
    big = Image.new("RGBA", img.size, (0, 0, 0, 0))
    big.paste(Image.new("RGBA", obj.size, (0, 0, 0, 255)), (xy[0] + off[0], xy[1] + off[1]), sh.getchannel("A"))
    img.alpha_composite(big)
    img.alpha_composite(obj, xy)
    return img.convert("RGB")


def text_center(d, xy, text, size, fill, spacing=0, anchor="mm"):
    f = ImageFont.truetype(FONT, size)
    if not spacing:
        d.text(xy, text, font=f, fill=fill, anchor=anchor)
        return
    widths = [d.textlength(c, font=f) for c in text]
    total = sum(widths) + spacing * (len(text) - 1)
    x = xy[0] - total / 2
    for c, w in zip(text, widths):
        d.text((x, xy[1]), c, font=f, fill=fill, anchor="lm")
        x += w + spacing


# ---------------------------------------------------------------- scenes
def ridge(seed, y0, amp, freq, w=W):
    rnd = random.Random(seed)
    ph = [rnd.uniform(0, 6.28) for _ in range(3)]
    xs = np.arange(0, w + 8, 8)
    ys = y0 + amp * (np.sin(xs / w * freq * 6.28 + ph[0]) * .6 + np.sin(xs / w * freq * 13 + ph[1]) * .3 + np.sin(xs / w * freq * 27 + ph[2]) * .1)
    return list(zip(xs.tolist(), ys.tolist()))


def scene_dunes(b, slug):
    main, light, dark = TINT[slug]
    img = vgrad([(0, (246, 196, 140)), (.45, (252, 226, 184)), (1, (240, 214, 176))])
    img = screen(img, glow_layer((W, H), lambda d: d.ellipse((650, 330, 1010, 690), fill=(255, 214, 140)), 120))
    d = ImageDraw.Draw(img)
    layers = [(.50, 40, 1.3, (232, 186, 130)), (.58, 55, 1.0, (214, 160, 104)), (.67, 50, 1.6, (196, 140, 86))]
    for i, (yy, am, fq, col) in enumerate(layers):
        pts = ridge(i + 5, H * yy, am, fq)
        d.polygon(pts + [(W, H), (0, H)], fill=col)
        d.line(pts, fill=lerp(col, (255, 238, 200), .7), width=3)
    ground = vgrad([(0, (206, 150, 96)), (1, (150, 100, 58))], (W, int(H * .36)))
    n = fbm(W, int(H * .36), 3, 6, 6)
    ga = np.asarray(ground).astype(float) * (0.9 + n[..., None] * .22)
    img.paste(Image.fromarray(np.clip(ga, 0, 255).astype("uint8")), (0, int(H * .64)))
    # ripple lines on sand
    d = ImageDraw.Draw(img)
    for k in range(26):
        y = int(H * .70) + k * 24 + random.Random(k).randint(-6, 6)
        pts = [(x, y + 9 * math.sin(x / 90 + k)) for x in range(0, W, 30)]
        d.line(pts, fill=(126, 82, 44), width=1)
    img = img.filter(ImageFilter.GaussianBlur(.6))
    img, _ = place(img, b, base=.89, h=.66, shadow=.6, sh_dx=60, sh_w=1.6)
    img = rays(img, (840, 460), [2.1, 2.3, 2.5], alpha=18, color=(255, 226, 170))
    return grain(vignette(img, .3), 5)


def scene_beach(b, slug):
    img = vgrad([(0, (96, 170, 224)), (.30, (170, 214, 240)), (.42, (240, 244, 244)), (.43, (70, 168, 190)), (.52, (36, 130, 160)), (.62, (20, 96, 128))])
    img = screen(img, glow_layer((W, H), lambda d: d.ellipse((700, 250, 1100, 560), fill=(255, 245, 220)), 130))
    d = ImageDraw.Draw(img)
    rnd = random.Random(2)
    for _ in range(260):  # sea sparkle
        y = rnd.randint(int(H * .44), int(H * .62))
        x = rnd.randint(0, W)
        l = rnd.randint(14, 70) * (y - H * .43) / (H * .2) * 1.3 + 8
        d.line([(x, y), (x + l, y)], fill=(236, 250, 255), width=1 + int((y - H * .43) / 90))
    # clouds
    cl = Image.new("L", (W, H), 0)
    cd = ImageDraw.Draw(cl)
    for _ in range(11):
        x, y = rnd.randint(0, W), rnd.randint(40, int(H * .3))
        for _k in range(6):
            r = rnd.randint(30, 80)
            ex, ey = x + rnd.randint(-110, 110), y + rnd.randint(-18, 18)
            cd.ellipse((ex - r, ey - r // 2, ex + r, ey + r // 2), fill=130)
    cl = cl.filter(ImageFilter.GaussianBlur(26))
    img.paste(Image.new("RGB", (W, H), (255, 255, 255)), (0, 0), cl)
    # wet sand + foam
    sand = vgrad([(0, (226, 200, 160)), (.25, (214, 184, 140)), (1, (176, 142, 98))], (W, int(H * .40)))
    n = fbm(W, int(H * .40), 8, 6, 6)
    sa = np.asarray(sand).astype(float) * (0.92 + n[..., None] * .18)
    sand = Image.fromarray(np.clip(sa, 0, 255).astype("uint8"))
    foam = Image.new("L", (W, int(H * .40)), 0)
    fd = ImageDraw.Draw(foam)
    pts = [(x, 6 + 10 * math.sin(x / 80) + 5 * math.sin(x / 31)) for x in range(0, W + 20, 20)]
    fd.polygon(pts + [(W, 0), (0, 0)], fill=255)
    foam = foam.filter(ImageFilter.GaussianBlur(3))
    surf = sand.copy()
    surf.paste(Image.new("RGB", sand.size, (150, 120, 84)), (0, 0), foam.point(lambda v: int(v * .25)).crop((0, 0, W, int(H * .40))).transform(sand.size, Image.AFFINE, (1, 0, 0, 0, 1, -20)))
    img.paste(sand, (0, int(H * .60)))
    d = ImageDraw.Draw(img)
    fy = int(H * .60)
    foam_line = [(x, fy + 8 + 8 * math.sin(x / 70) + 4 * math.sin(x / 23)) for x in range(0, W + 20, 20)]
    d.polygon([(0, fy - 12)] + foam_line + [(W, fy - 12)], fill=(250, 252, 252))
    img = img.filter(ImageFilter.GaussianBlur(.5))
    ov = Image.new("RGBA", (W, H), (0, 0, 0, 0))
    ImageDraw.Draw(ov).rectangle((0, fy, W, fy + 30), fill=(255, 255, 255, 50))
    img = Image.alpha_composite(img.convert("RGBA"), ov.filter(ImageFilter.GaussianBlur(10))).convert("RGB")
    img, _ = place(img, b, base=.9, h=.66, shadow=.5, sh_dx=-40, sh_w=1.5, refl=.18)
    return grain(img, 4)


def scene_splash(b, slug):
    main, light, dark = TINT[slug]
    aqua = lerp((30, 120, 190), main, .25)
    img = radial((140, 214, 244), lerp((10, 60, 120), dark, .2), cy=.45, r=.9)
    rnd = random.Random(7)
    img = droplets(img, rnd, 70, (60, 120, W - 60, H - 500), 10)
    # water surface
    water = vgrad([(0, lerp(aqua, (255, 255, 255), .1)), (1, lerp(aqua, (0, 20, 50), .5))], (W, int(H * .26)))
    img.paste(water, (0, int(H * .78)))
    wl = Image.new("RGB", (W, int(H * .26)), (0, 0, 0))
    wd = ImageDraw.Draw(wl)
    for k in range(40):
        y = rnd.randint(0, int(H * .26))
        x = rnd.randint(0, W)
        wd.arc((x - 160, y - 8, x + 160, y + 8), 200, 340, fill=(120, 190, 230), width=2)
    img = screen(img, Image.new("RGB", (W, H), (0, 0, 0)).copy()) if False else img
    tmp = Image.new("RGB", (W, H), (0, 0, 0))
    tmp.paste(wl, (0, int(H * .78)))
    img = screen(img, tmp.filter(ImageFilter.GaussianBlur(1)))
    bx, by = W // 2, int(H * .87)
    ov = Image.new("RGBA", (W, H), (0, 0, 0, 0))
    od = ImageDraw.Draw(ov)
    for k, r in enumerate([250, 360, 480]):
        od.ellipse((bx - r, by - r * .12, bx + r, by + r * .12), outline=(255, 255, 255, 150 - k * 35), width=3)
    img = Image.alpha_composite(img.convert("RGBA"), ov).convert("RGB")
    # citrus + ice behind/around
    img = img.convert("RGBA")
    for (cx, cy, r) in [(210, int(H * .72), 120), (1010, int(H * .66), 92), (150, int(H * .46), 62)]:
        c = citrus(r).rotate(rnd.uniform(0, 90), resample=Image.BICUBIC, expand=True)
        img = paste_soft(img, c, (cx - c.width // 2, cy - c.height // 2)).convert("RGBA")
    for (cx, cy, s, a) in [(1020, int(H * .82), 130, 14), (180, int(H * .83), 100, -20)]:
        ice = Image.new("RGBA", (s * 2, s * 2), (0, 0, 0, 0))
        ImageDraw.Draw(ice).rounded_rectangle((s * .3, s * .3, s * 1.7, s * 1.7), 22, fill=(225, 244, 255, 90), outline=(255, 255, 255, 200), width=3)
        ice = ice.rotate(a, resample=Image.BICUBIC).filter(ImageFilter.GaussianBlur(.8))
        img.alpha_composite(ice, (cx - s, cy - s))
    img = img.convert("RGB")
    img, _ = place(img, b, base=.875, h=.66, shadow=.3, refl=.28)
    # spray crown in front of the base
    img = img.convert("RGBA")
    big = Image.new("RGBA", (W * 2, H * 2), (0, 0, 0, 0))
    sd = ImageDraw.Draw(big)
    for _ in range(120):
        a = rnd.uniform(math.pi * 1.05, math.pi * 1.95)
        dist = rnd.uniform(150, 420)
        x, y = bx + math.cos(a) * dist, by - 10 + math.sin(a) * dist * .55
        r = rnd.uniform(3, 12) * (1.2 - dist / 520)
        sd.ellipse(((x - r) * 2, (y - r * 1.6) * 2, (x + r) * 2, (y + r * 1.6) * 2), fill=(240, 252, 255, 120), outline=(255, 255, 255, 220))
    img.alpha_composite(big.resize((W, H), Image.LANCZOS))
    return grain(vignette(img.convert("RGB"), .25), 3)


def scene_petals(b, slug):
    main, light, dark = TINT[slug]
    img = radial(lerp(light, (255, 255, 255), .45), lerp(main, (255, 255, 255), .15), cy=.42, r=.9)
    rnd = random.Random(21)
    img = scatter_petals(img, main, 26, rnd, (0, int(H * .45), W, H - 40), sizes=(.45, .9))
    img, box = place(img, b, base=.86, h=.64, shadow=.45)
    img = scatter_petals(img, lerp(main, dark, .15), 16, rnd, (0, 0, W, H), sizes=(.5, 1.7), avoid=(300, 200, 900, 1300))
    img = droplets(img, rnd, 14, (200, 900, 1000, 1350), 5, tint=(255, 255, 255))
    return grain(vignette(img, .22), 4)


def scene_smoke(b, slug):
    main, light, dark = TINT[slug]
    img = radial((52, 44, 40), (4, 3, 3), cy=.5, r=.85)
    f1 = fbm(W, H, 4, 6, 3)
    f2 = fbm(W, H, 9, 5, 4)
    fog = np.clip((f1 * .6 + f2 * .4 - .35) * 2.2, 0, 1)
    glow = np.array(lerp(light, (255, 220, 160), .4), float)
    fy = np.linspace(.2, 1, H)[:, None]
    a = np.asarray(img).astype(float) + fog[..., None] * glow * (.42 * fy)[..., None]
    img = Image.fromarray(np.clip(a, 0, 255).astype("uint8"))
    img = screen(img, glow_layer((W, H), lambda d: d.ellipse((260, 880, 940, 1300), fill=tuple(int(c * .35) for c in main)), 150))
    img = rays(img, (600, -80), [1.35, 1.57, 1.8], alpha=22, color=(255, 232, 190), spread=.07)
    img, _ = place(img, b, base=.87, h=.68, shadow=.8, refl=.28)
    # low mist in front
    f3 = fbm(W, H, 33, 5, 3)
    mist = np.clip((f3 - .45) * 3, 0, 1) * np.clip((np.linspace(0, 1, H) - .72) * 4, 0, 1)[:, None]
    a = np.asarray(img).astype(float) + mist[..., None] * 55
    img = Image.fromarray(np.clip(a, 0, 255).astype("uint8"))
    return grain(vignette(img, .4), 6)


def scene_bokeh(b, slug):
    main, light, dark = TINT[slug]
    img = radial(lerp(main, (255, 220, 140), .3), lerp(dark, (0, 0, 0), .6), cy=.4, r=.95)
    rnd = random.Random(12)
    lay = Image.new("RGB", (W, H), (0, 0, 0))
    d = ImageDraw.Draw(lay)
    for _ in range(70):
        r = rnd.randint(14, 80)
        x, y = rnd.randint(-20, W + 20), rnd.randint(0, H)
        c = tuple(int(v * rnd.uniform(.25, .75)) for v in (255, 214, 140))
        d.ellipse((x - r, y - r, x + r, y + r), fill=c)
        d.ellipse((x - r, y - r, x + r, y + r), outline=tuple(min(255, int(v * 1.3)) for v in c), width=2)
    img = screen(img, lay.filter(ImageFilter.GaussianBlur(5)))
    # gold dust
    dust = Image.new("RGB", (W, H), (0, 0, 0))
    dd = ImageDraw.Draw(dust)
    for _ in range(420):
        x, y, r = rnd.randint(0, W), rnd.randint(0, H), rnd.choice([1, 1, 2, 2, 3])
        dd.ellipse((x - r, y - r, x + r, y + r), fill=(255, 224, 150))
    img = screen(img, dust.filter(ImageFilter.GaussianBlur(.8)))
    img, _ = place(img, b, base=.87, h=.68, shadow=.7, refl=.3)
    return grain(vignette(img, .35), 4)


def scene_podium(b, slug):
    main, light, dark = TINT[slug]
    wall = lerp(light, (255, 255, 255), .55)
    img = radial(wall, lerp(light, main, .4), cy=.35, r=.95)
    d = ImageDraw.Draw(img)
    arch = lerp(main, (255, 255, 255), .35)
    d.rounded_rectangle((260, 150, 940, 1100), 340, fill=arch)
    d.rounded_rectangle((300, 190, 900, 1100), 300, fill=lerp(arch, (255, 255, 255), .15))
    img = img.filter(ImageFilter.GaussianBlur(1))
    # floor
    floor = vgrad([(0, lerp(light, main, .5)), (1, lerp(main, dark, .25))], (W, int(H * .2)))
    img.paste(floor, (0, int(H * .8)))
    # podium cylinder
    pcx, ptop, pw, ph = W // 2, int(H * .72), 360, 230
    cyl = Image.new("RGBA", (W, H), (0, 0, 0, 0))
    cd = ImageDraw.Draw(cyl)
    side = np.zeros((ph, pw * 2, 3), float)
    xs = np.linspace(0, 1, pw * 2)
    shade = (.72 + .38 * np.sin(xs * math.pi)) * (1 - xs * .25)
    base_col = np.array(lerp(light, (255, 255, 255), .45), float)
    side[:] = base_col[None, None, :] * shade[None, :, None]
    sd = Image.fromarray(np.clip(side, 0, 255).astype("uint8")).convert("RGBA")
    m = Image.new("L", sd.size, 0)
    ImageDraw.Draw(m).rectangle((0, 0, pw * 2, ph - 40), fill=255)
    ImageDraw.Draw(m).ellipse((0, ph - 80, pw * 2, ph), fill=255)
    sd.putalpha(m)
    cyl.alpha_composite(sd, (pcx - pw, ptop))
    cd.ellipse((pcx - pw, ptop - 40, pcx + pw, ptop + 40), fill=lerp(light, (255, 255, 255), .75) + (255,))
    # soft floor shadow
    sh = Image.new("L", (W, H), 0)
    ImageDraw.Draw(sh).ellipse((pcx - pw - 60, ptop + ph - 70, pcx + pw + 170, ptop + ph + 30), fill=255)
    sh = sh.filter(ImageFilter.GaussianBlur(28)).point(lambda v: int(v * .45))
    img.paste(Image.new("RGB", (W, H), lerp(dark, (0, 0, 0), .4)), (0, 0), sh)
    img = Image.alpha_composite(img.convert("RGBA"), cyl).convert("RGB")
    img, _ = place(img, b, base=(ptop + 6) / H, h=.5, shadow=.5, sh_w=1.2)
    # small sphere
    sph = Image.new("RGBA", (180, 180), (0, 0, 0, 0))
    sa = radial(lerp(light, (255, 255, 255), .6), lerp(main, dark, .3), cx=.35, cy=.3, r=.8, size=(180, 180), squash=1.25).convert("RGBA")
    mm = Image.new("L", (180, 180), 0)
    ImageDraw.Draw(mm).ellipse((4, 4, 176, 176), fill=255)
    sa.putalpha(mm)
    img = paste_soft(img, sa, (170, int(H * .8) + 20), shadow=90, blur=18, off=(28, 8))
    return grain(vignette(img, .18), 4)


def scene_levitate(b, slug):
    main, light, dark = TINT[slug]
    img = radial(lerp(light, (255, 255, 255), .3), lerp(dark, main, .35), cy=.42, r=.9)
    img = rays(img, (300, -60), [1.0, 1.18, 1.36], alpha=20, color=(255, 255, 255), spread=.06)
    rnd = random.Random(31)
    sh = Image.new("L", (W, H), 0)
    ImageDraw.Draw(sh).ellipse((330, 1235, 870, 1305), fill=255)
    sh = sh.filter(ImageFilter.GaussianBlur(30)).point(lambda v: int(v * .55))
    img.paste(Image.new("RGB", (W, H), lerp(dark, (0, 0, 0), .5)), (0, 0), sh)
    img, _ = place(img, b, cx=.5, base=.82, h=.64, angle=-9, shadow=0)
    # floating gold specks
    dust = Image.new("RGB", (W, H), (0, 0, 0))
    dd = ImageDraw.Draw(dust)
    for _ in range(150):
        x, y, r = rnd.randint(60, W - 60), rnd.randint(150, 1250), rnd.choice([1, 2, 2, 3, 4])
        dd.ellipse((x - r, y - r, x + r, y + r), fill=(255, 226, 160))
    img = screen(img, dust.filter(ImageFilter.GaussianBlur(1)))
    return grain(vignette(img, .25), 4)


def scene_gobo(b, slug):
    main, light, dark = TINT[slug]
    img = vgrad([(0, lerp(light, (255, 245, 230), .5)), (.7, lerp(light, main, .35)), (.7001, lerp(main, dark, .25)), (1, lerp(dark, main, .3))])
    # palm-leaf shadows
    sh = Image.new("L", (W, H), 0)
    d = ImageDraw.Draw(sh)
    rnd = random.Random(8)
    for stem in [(1250, -80, 700, 620), (1300, 300, 640, 980)]:
        sx, sy, ex, ey = stem
        d.line([(sx, sy), (ex, ey)], fill=255, width=7)
        for t in np.linspace(.12, .98, 20):
            px, py = sx + (ex - sx) * t, sy + (ey - sy) * t
            for side in (-1, 1):
                ang = math.atan2(ey - sy, ex - sx) + side * rnd.uniform(.9, 1.25)
                ln = 260 * (1 - abs(t - .5) * .8) + rnd.randint(-20, 20)
                d.polygon([(px, py), (px + math.cos(ang - .09) * ln * .5, py + math.sin(ang - .09) * ln * .5 + 18), (px + math.cos(ang) * ln, py + math.sin(ang) * ln), (px + math.cos(ang + .09) * ln * .5, py + math.sin(ang + .09) * ln * .5 - 18)], fill=255)
    sh = sh.filter(ImageFilter.GaussianBlur(11)).point(lambda v: int(v * .48))
    img.paste(Image.new("RGB", (W, H), lerp(dark, (0, 0, 0), .55)), (0, 0), sh)
    img, _ = place(img, b, base=.9, h=.64, shadow=.55, sh_dx=40, sh_w=1.4)
    return grain(vignette(img, .2), 4)


def scene_marble_gold(b, slug):
    main, light, dark = TINT[slug]
    img = radial((246, 242, 236), (206, 200, 192), cy=.4, r=.9)
    f = fbm(W, H, 17, 6, 3)
    veins = np.abs(np.sin(f * 14 + fbm(W, H, 5, 4, 2) * 5))
    v = np.clip(1 - veins * 5, 0, 1) ** 2
    a = np.asarray(img).astype(float)
    a = a * (1 - v[..., None] * .35) + v[..., None] * np.array([150, 130, 100]) * .35
    img = Image.fromarray(np.clip(a, 0, 255).astype("uint8")).filter(ImageFilter.GaussianBlur(.7))
    # gold ring accent + tray
    d = ImageDraw.Draw(img)
    d.rounded_rectangle((220, 1080, 980, 1170), 40, fill=(190, 150, 74))
    d.rounded_rectangle((226, 1084, 974, 1130), 36, fill=(232, 198, 116))
    img, _ = place(img, b, base=1075 / H, h=.62, shadow=.35, refl=0.0)
    return grain(vignette(img, .2), 4)


SCENES = {
    "dunes": scene_dunes, "beach": scene_beach, "splash": scene_splash, "petals": scene_petals,
    "smoke": scene_smoke, "bokeh-gold": scene_bokeh, "podium": scene_podium, "levitate": scene_levitate,
    "palm-shadow": scene_gobo, "marble-tray": scene_marble_gold,
}


# ---------------------------------------------------------------- banners & collections
def banner(b, slug):
    main, light, dark = TINT[slug]
    w, h = 1920, 800
    img = radial(lerp(main, (0, 0, 0), .35), (8, 6, 5), cx=.72, cy=.5, r=.9, size=(w, h), squash=1.0)
    img = screen(img, glow_layer((w, h), lambda d: d.ellipse((1100, 100, 1700, 700), fill=tuple(int(c * .4) for c in light)), 120))
    d = ImageDraw.Draw(img)
    d.rectangle((60, 60, w - 60, h - 60), outline=(196, 160, 82), width=2)
    nm = NAMES[slug]
    text_center(d, (560, 250), "NEW ARRIVAL", 28, (214, 176, 92), spacing=10)
    text_center(d, (560, 360), nm, 92 if len(nm) < 9 else 66, (246, 232, 196), spacing=6)
    d.line([(360, 430), (760, 430)], fill=(196, 160, 82), width=2)
    text_center(d, (560, 485), "EAU DE PARFUM  ·  30 ML", 26, (232, 220, 196), spacing=6)
    d.rounded_rectangle((420, 560, 700, 626), 33, fill=(196, 160, 82))
    text_center(d, (560, 593), "SHOP NOW", 24, (20, 14, 8), spacing=5)
    bh = 640
    bw = int(b.width * bh / b.height)
    big = Image.new("RGB", (w, h))
    big.paste(img)
    canvas, _ = place(big, b, cx=1380 / w, base=.9, h=bh / h, shadow=.7, refl=.3)
    return grain(canvas, 4)


def collection(bottles, kind="steps"):
    w, h = 1800, 1400
    img = radial((70, 58, 44), (6, 5, 4), cy=.45, r=.9, size=(w, h), squash=1.0)
    img = screen(img, glow_layer((w, h), lambda d: d.ellipse((350, 60, 1450, 700), fill=(78, 56, 24)), 160))
    img = rays(img, (900, -80), [1.38, 1.57, 1.76], alpha=20, spread=.09)
    d = ImageDraw.Draw(img)
    order = ["velora", "zevaro", "black-monarch", "silver-edge", "noble-empire"] if kind == "steps" else SLUGS
    heights = [.50, .58, .66, .58, .50]
    xs = [.17, .335, .5, .665, .83]
    canvas = img
    for slug, hh, cx in sorted(zip(order, heights, xs), key=lambda t: t[1]):
        canvas, _ = place(canvas, bottles[slug], cx=cx, base=.84, h=hh, shadow=.7, refl=.28)
    d = ImageDraw.Draw(canvas)
    d.rectangle((0, int(h * .84)), (w, h), fill=(8, 6, 5)) if False else None
    text_center(d, (w // 2, 150), "THE BIN SHAFI COLLECTION", 52, (232, 200, 120), spacing=10)
    d.line([(w // 2 - 260, 205), (w // 2 + 260, 205)], fill=(196, 160, 82), width=2)
    for slug, cx in zip(order, xs):
        text_center(d, (int(w * cx), int(h * .93)), NAMES[slug], 24, (232, 220, 196), spacing=4)
    return grain(vignette(canvas, .35), 5)


def main():
    os.makedirs(OUT, exist_ok=True)
    bottles = {s: Image.open(os.path.join(SRC, s, f"{s}-cutout.png")).convert("RGBA") for s in SLUGS}
    sheet_rows = []
    for slug in SLUGS:
        folder = os.path.join(OUT, slug)
        os.makedirs(folder, exist_ok=True)
        row = []
        for name, fn in SCENES.items():
            img = fn(bottles[slug], slug)
            img.save(os.path.join(folder, f"{slug}-{name}.jpg"), quality=92, optimize=True)
            t = img.copy()
            t.thumbnail((200, 250))
            row.append(t)
        banner(bottles[slug], slug).save(os.path.join(OUT, f"{slug}-banner.jpg"), quality=92)
        sheet_rows.append(row)
        print("done", slug, flush=True)
    collection(bottles).save(os.path.join(OUT, "collection-podium.jpg"), quality=92)
    cols, rows = len(SCENES), len(SLUGS)
    sheet = Image.new("RGB", (cols * 200, rows * 250), (24, 24, 24))
    for r, row in enumerate(sheet_rows):
        for c, t in enumerate(row):
            sheet.paste(t, (c * 200, r * 250))
    sheet.save(os.path.join(OUT, "contact-sheet.jpg"), quality=88)


if __name__ == "__main__":
    main()
