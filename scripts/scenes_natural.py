"""
Natural, lifestyle-looking product scenes: the real bottle (cut out of the client's render) in believable
settings with directional light, matching cast shadows, depth of field and textured surfaces.
Files only - nothing is uploaded.

  python -I scripts/scenes_natural.py        (needs branding/web/backgrounds/<slug>/<slug>-cutout.png)

Output: branding/web/natural/<slug>/<slug>-<scene>.jpg (1200x1500, 4:5) + contact-sheet.jpg
Scenes: window-wood, travertine-morning, linen-garden, marble-vanity, oud-evening, sunlit-ledge
"""
import math
import os
import random

import numpy as np
from PIL import Image, ImageChops, ImageDraw, ImageFilter

from scenes_variety import (SLUGS, TINT, W, H, fbm, grain, lerp, screen, vgrad, vignette)  # noqa: F401

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SRC = os.path.join(ROOT, "branding", "web", "backgrounds")
OUT = os.path.join(ROOT, "branding", "web", "natural")


def arr(im):
    return np.asarray(im.convert("RGB")).astype(float)


def img(a):
    return Image.fromarray(np.clip(a, 0, 255).astype("uint8"))


def lit(base, tex, k=.35):
    """modulate a base image with a 0..1 texture"""
    return img(arr(base) * (1 - k + tex[..., None] * k * 2))


# ------------------------------------------------------------ surfaces
def wood(w, h, seed, dark=(70, 44, 26), light=(128, 84, 50)):
    rng = np.random.default_rng(seed)
    streak = np.asarray(Image.fromarray(rng.random((h, max(2, w // 38))).astype("float32")).resize((w, h), Image.BICUBIC))
    low = fbm(w, h, seed, 4, 2)
    ys = np.arange(h)[:, None]
    rings = .5 + .5 * np.sin(ys * .06 + low * 14 + streak * 2.2)
    t = np.clip(rings * .55 + streak * .45, 0, 1)
    a = np.array(dark, float) + (np.array(light, float) - np.array(dark, float)) * t[..., None]
    return img(a)


def plaster(w, h, seed, c=(226, 210, 188)):
    n = fbm(w, h, seed, 6, 3)
    a = np.array(c, float)[None, None, :] * (.94 + n[..., None] * .12)
    return img(a)


def travertine(w, h, seed):
    base = np.array((226, 212, 188), float)
    n = fbm(w, h, seed, 6, 3)
    rng = np.random.default_rng(seed)
    bands = np.asarray(Image.fromarray(rng.random((h // 6, 3)).astype("float32")).resize((w, h), Image.BICUBIC))
    pores = (rng.random((h, w)) > .9985).astype(float)
    pores = np.asarray(Image.fromarray((pores * 255).astype("uint8")).filter(ImageFilter.MaxFilter(3)).filter(ImageFilter.GaussianBlur(.8))).astype(float) / 255
    a = base[None, None, :] * (.9 + n[..., None] * .14 + (bands[..., None] - .5) * .1) - pores[..., None] * 60
    return img(a)


def linen(w, h, seed, c=(222, 206, 180)):
    n = fbm(w, h, seed, 5, 2)
    gy, gx = np.gradient(n * 40)
    shade = np.clip(1 + (-gx - gy) * .5, .55, 1.4)                   # soft folds from a low-frequency height map
    ys, xs = np.mgrid[0:h, 0:w]
    weave = 1 + .035 * (np.sin(xs * 2.2) * np.sin(ys * 2.2)) + np.random.default_rng(seed).normal(0, .018, (h, w))
    a = np.array(c, float)[None, None, :] * (shade * weave)[..., None]
    return img(a)


def marble_white(w, h, seed):
    f = fbm(w, h, seed, 6, 3)
    g = fbm(w, h, seed + 5, 4, 2)
    vein = np.clip(1 - np.abs(np.sin(f * 11 + g * 5)) * 7, 0, 1) ** 2
    a = np.array((238, 236, 232), float)[None, None, :] * (.97 + g[..., None] * .05) - vein[..., None] * np.array((70, 72, 78), float) * .55
    return img(a)


def foliage(w, h, seed, sun=(255, 236, 170)):
    rnd = random.Random(seed)
    base = vgrad([(0, (74, 112, 56)), (.55, (122, 150, 74)), (1, (60, 84, 44))], (w, h))
    lay = Image.new("RGB", (w, h), (0, 0, 0))
    d = ImageDraw.Draw(lay)
    for _ in range(90):
        r = rnd.randint(30, 150)
        x, y = rnd.randint(-40, w + 40), rnd.randint(-40, h)
        g = rnd.choice([(34, 70, 28), (70, 110, 40), (100, 140, 52), (150, 176, 76)])
        d.ellipse((x - r, y - r * .6, x + r, y + r * .6), fill=g)
    lay = lay.filter(ImageFilter.GaussianBlur(26))
    a = arr(base) * .45 + arr(lay) * .7
    out = img(a)
    sp = Image.new("RGB", (w, h), (0, 0, 0))
    sd = ImageDraw.Draw(sp)
    for _ in range(60):
        r = rnd.randint(8, 34)
        x, y = rnd.randint(0, w), rnd.randint(0, int(h * .8))
        sd.ellipse((x - r, y - r, x + r, y + r), fill=tuple(int(c * rnd.uniform(.3, .8)) for c in sun))
    return screen(out, sp.filter(ImageFilter.GaussianBlur(7)))


def window_light(size, origin=(840, 60), panes=True, strength=.55, tint=(255, 236, 200), angle_dx=-260, angle_dy=520):
    """parallelogram of sunlight with mullion shadows, cast on a wall"""
    w, h = size
    lay = Image.new("L", (w, h), 0)
    d = ImageDraw.Draw(lay)
    x0, y0 = origin
    pw, ph = 190, 270
    for i in range(2):
        for j in range(2):
            px, py = x0 + i * (pw + 14), y0 + j * (ph + 14)
            d.polygon([(px, py), (px + pw, py), (px + pw + angle_dx * .4, py + ph + angle_dy * .15), (px + angle_dx * .4, py + ph + angle_dy * .15)], fill=255)
    lay = lay.filter(ImageFilter.GaussianBlur(26)).point(lambda v: int(v * strength * .8))
    return lay


def apply_light(base, mask, tint=(255, 236, 200)):
    a = arr(base)
    m = np.asarray(mask).astype(float)[..., None] / 255
    return img(a + (np.array(tint, float) - a * .0) * m * .35 + a * m * .35)


# ------------------------------------------------------------ bottle integration
def place(canvas, bottle, cx=.5, base=.86, h=.62, warm=(1.0, .96, .90), dirx=1, shadow=.5, refl=0.0, spread=1.1):
    cw, ch = canvas.size
    bh = int(ch * h)
    bw = int(bottle.width * bh / bottle.height)
    b = bottle.resize((bw, bh), Image.LANCZOS)
    # match ambient colour
    r, g, bl, a = b.split()
    r = r.point(lambda v: int(v * warm[0]))
    g = g.point(lambda v: int(v * warm[1]))
    bl = bl.point(lambda v: int(v * warm[2]))
    b = Image.merge("RGBA", (r, g, bl, a))
    x = int(cw * cx - bw / 2)
    y = int(ch * base - bh)
    by = y + bh
    canvas = canvas.convert("RGBA")
    # long cast shadow (flattened + sheared silhouette), then contact shadow
    shh = int(bh * .34)
    s = 1.15 * dirx
    al = a.resize((bw, shh), Image.BILINEAR)
    pad = int(abs(s) * shh) + 40
    sh = al.transform((bw + pad, shh), Image.AFFINE, (1, s, -s * shh - (pad if s < 0 else 0), 0, 1, 0), resample=Image.BILINEAR)
    sh = sh.filter(ImageFilter.GaussianBlur(14)).point(lambda v: int(v * shadow * .75))
    big = Image.new("L", canvas.size, 0)
    big.paste(sh, (x if s > 0 else x - pad, by - shh + 8))
    canvas.paste(Image.new("RGBA", canvas.size, (30, 20, 12, 255)), (0, 0), big)
    con = Image.new("L", canvas.size, 0)
    ImageDraw.Draw(con).ellipse((x + 18, by - 14, x + bw - 18, by + 16), fill=255)
    con = con.filter(ImageFilter.GaussianBlur(9)).point(lambda v: int(v * min(1, shadow * 1.3)))
    canvas.paste(Image.new("RGBA", canvas.size, (20, 12, 8, 255)), (0, 0), con)
    if refl:
        rr = b.transpose(Image.FLIP_TOP_BOTTOM)
        fade = Image.linear_gradient("L").resize((bw, bh)).transpose(Image.FLIP_TOP_BOTTOM).point(lambda v: int(v * refl))
        rr.putalpha(ImageChops.multiply(rr.getchannel("A"), fade))
        canvas.alpha_composite(rr.filter(ImageFilter.GaussianBlur(2)).crop((0, 0, bw, int(bh * .28))), (x, by + 2))
    canvas.alpha_composite(b, (x, y))
    return canvas.convert("RGB")


def finish(im, vig=.28, gr=4):
    return grain(vignette(im, vig), gr)


def tabletop(canvas, surface, horizon):
    canvas.paste(surface.crop((0, 0, W, H - horizon)), (0, horizon))
    return canvas


def horizon_soft(canvas, y, c=(0, 0, 0), a=60, blur=16):
    ov = Image.new("L", canvas.size, 0)
    ImageDraw.Draw(ov).rectangle((0, y - 5, W, y + 10), fill=a)
    ov = ov.filter(ImageFilter.GaussianBlur(blur))
    canvas.paste(Image.new("RGB", canvas.size, c), (0, 0), ov)
    return canvas


# ------------------------------------------------------------ scenes
def s_window_wood(b, slug):
    hz = int(H * .60)
    wall = plaster(W, H, 2, (222, 202, 176))
    wall = apply_light(wall, window_light((W, H), (700, 90)), (255, 232, 190))
    wall = vignette(wall, .25)
    canvas = wall.filter(ImageFilter.GaussianBlur(2.5))
    top = wood(W, H - hz, 5)
    top = img(arr(top) * np.linspace(.78, 1.05, H - hz)[:, None, None])
    canvas.paste(top, (0, hz))
    horizon_soft(canvas, hz, (30, 18, 10), 80)
    out = place(canvas, b, base=.86, h=.60, warm=(1.0, .95, .88), dirx=-1, shadow=.7, refl=.10)
    return finish(out, .3)


def s_travertine(b, slug):
    hz = int(H * .66)
    sky = vgrad([(0, (232, 222, 206)), (1, (246, 238, 224))])
    canvas = sky
    canvas = apply_light(canvas, window_light((W, H), (200, 70), strength=.5, angle_dx=300), (255, 240, 205)).filter(ImageFilter.GaussianBlur(4))
    stone = travertine(W, H - hz, 9)
    stone = img(arr(stone) * np.linspace(.86, 1.04, H - hz)[:, None, None])
    canvas.paste(stone, (0, hz))
    horizon_soft(canvas, hz, (120, 100, 76), 70)
    out = place(canvas, b, base=.88, h=.60, warm=(1.0, .97, .92), dirx=1, shadow=.5, refl=.06)
    return finish(out, .22, 3)


def s_linen_garden(b, slug):
    bg = foliage(W, H, 3).filter(ImageFilter.GaussianBlur(10))
    hz = int(H * .66)
    cloth = linen(W, H - hz, 4, (226, 210, 184))
    cloth = img(arr(cloth) * np.linspace(.84, 1.06, H - hz)[:, None, None])
    bg.paste(cloth, (0, hz))
    horizon_soft(bg, hz, (60, 70, 40), 90, 18)
    out = place(bg, b, base=.88, h=.60, warm=(1.0, .98, .88), dirx=1, shadow=.5)
    return finish(out, .3)


def s_marble_vanity(b, slug):
    hz = int(H * .64)
    wall = vgrad([(0, (228, 226, 222)), (1, (214, 210, 204))])
    wall = apply_light(wall, window_light((W, H), (760, 60), strength=.4, tint=(255, 250, 240)), (255, 250, 240)).filter(ImageFilter.GaussianBlur(5))
    m = marble_white(W, H - hz, 12)
    m = img(arr(m) * np.linspace(.9, 1.04, H - hz)[:, None, None])
    wall.paste(m, (0, hz))
    horizon_soft(wall, hz, (110, 106, 100), 60)
    out = place(wall, b, base=.88, h=.60, warm=(.99, .98, .96), dirx=-1, shadow=.38, refl=.20)
    return finish(out, .2, 3)


def s_oud_evening(b, slug):
    main, light, dark = TINT[slug]
    wall = plaster(W, H, 6, (86, 60, 40))
    wall = img(arr(wall) * .55)
    rnd = random.Random(14)
    lay = Image.new("RGB", (W, H), (0, 0, 0))
    d = ImageDraw.Draw(lay)
    for cx, cy in [(180, 540), (1010, 480), (940, 640), (260, 700)]:      # candle flames, defocused
        for _ in range(7):
            r = rnd.randint(14, 70)
            x, y = cx + rnd.randint(-100, 100), cy + rnd.randint(-120, 120)
            d.ellipse((x - r, y - r, x + r, y + r), fill=(255, 168, 70) if rnd.random() > .4 else (255, 210, 130))
    wall = screen(wall, lay.filter(ImageFilter.GaussianBlur(22)).point(lambda v: int(v * .55)))
    hz = int(H * .66)
    top = wood(W, H - hz, 8, (38, 24, 14), (86, 56, 32))
    canvas = wall
    canvas.paste(img(arr(top) * np.linspace(.8, 1.0, H - hz)[:, None, None]), (0, hz))
    # warm glow on the table, incense smoke wisps
    canvas = screen(canvas, Image.new("RGB", (W, H), (0, 0, 0)).copy())
    glow = Image.new("RGB", (W, H), (0, 0, 0))
    ImageDraw.Draw(glow).ellipse((60, hz - 20, 1140, hz + 190), fill=(70, 38, 14))
    canvas = screen(canvas, glow.filter(ImageFilter.GaussianBlur(60)))
    f = fbm(W, H, 40, 5, 2)
    sm = np.clip((np.asarray(Image.fromarray((f * 255).astype("uint8")).resize((W // 4, H)).resize((W, H), Image.BICUBIC)).astype(float) / 255 - .5) * 3, 0, 1)
    sm *= np.exp(-((np.arange(W)[None, :] - 300) / 120.0) ** 2) * np.clip(1 - np.arange(H)[:, None] / (H * .7), 0, 1)
    canvas = img(arr(canvas) + sm[..., None] * np.array((150, 120, 90)) * .55)
    out = place(canvas, b, base=.87, h=.60, warm=(1.0, .88, .74), dirx=-1, shadow=.8, refl=.14)
    return finish(out, .42, 5)


def s_sunlit_ledge(b, slug):
    sky = vgrad([(0, (150, 196, 232)), (.5, (214, 232, 238)), (1, (238, 240, 226))])
    gard = foliage(W, int(H * .5), 21).filter(ImageFilter.GaussianBlur(7))
    sky.paste(gard, (0, int(H * .22)))
    hz = int(H * .70)
    stone = travertine(W, H - hz, 31)
    stone = img(arr(stone) * np.linspace(.92, 1.08, H - hz)[:, None, None])
    sky.paste(stone, (0, hz))
    ed = ImageDraw.Draw(sky)
    ed.rectangle((0, hz - 6, W, hz + 4), fill=(246, 238, 224))
    horizon_soft(sky, hz, (90, 80, 60), 70)
    out = place(sky, b, base=.9, h=.58, warm=(1.0, .98, .9), dirx=1, shadow=.55)
    lf = Image.new("RGB", (W, H), (0, 0, 0))
    ImageDraw.Draw(lf).ellipse((860, 40, 1240, 380), fill=(255, 240, 200))
    out = screen(out, lf.filter(ImageFilter.GaussianBlur(90)).point(lambda v: int(v * .6)))
    return finish(out, .2, 3)


SCENES = {"window-wood": s_window_wood, "travertine-morning": s_travertine, "linen-garden": s_linen_garden,
          "marble-vanity": s_marble_vanity, "oud-evening": s_oud_evening, "sunlit-ledge": s_sunlit_ledge}


def main():
    os.makedirs(OUT, exist_ok=True)
    rows = []
    for slug in SLUGS:
        b = Image.open(os.path.join(SRC, slug, f"{slug}-cutout.png")).convert("RGBA")
        folder = os.path.join(OUT, slug)
        os.makedirs(folder, exist_ok=True)
        row = []
        for name, fn in SCENES.items():
            im = fn(b, slug)
            im.save(os.path.join(folder, f"{slug}-{name}.jpg"), quality=93, optimize=True, progressive=True)
            t = im.copy()
            t.thumbnail((260, 325))
            row.append(t)
        rows.append(row)
        print("done", slug, flush=True)
    sheet = Image.new("RGB", (len(SCENES) * 260, len(SLUGS) * 325), (24, 24, 24))
    for r, row in enumerate(rows):
        for c, t in enumerate(row):
            sheet.paste(t, (c * 260, r * 325))
    sheet.save(os.path.join(OUT, "contact-sheet.jpg"), quality=88)


if __name__ == "__main__":
    main()
