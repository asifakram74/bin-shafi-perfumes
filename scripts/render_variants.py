"""
Photographic variants made FROM the client's own campaign renders (branding/photos/1.webp, 2.webp).

  python -I scripts/render_variants.py

Nothing is redrawn: the render stays as the photograph. Per fragrance we
  1. swap the name (box, bottle label, big title in render 2) and the size line (30 ml / 1.0 FL.OZ.)
  2. optionally shift the background gold to the fragrance accent colour (bottle + box stay true gold/black)
  3. cut portrait / story / square / close-up crops for product pages, Instagram, WhatsApp status

Output: branding/web/renders/<slug>/<slug>-<scene>-<tone>-<crop>.jpg and contact-sheet.jpg
"""
import os
import sys

import numpy as np
from PIL import Image, ImageFilter, ImageDraw

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from scene_edit import erase, gold_text, label_text, small_text, PH, FRAGRANCES  # noqa: E402

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
OUT = os.path.join(ROOT, "branding", "web", "renders")

# accent hue (degrees) for the background gold, plus saturation multiplier
ACCENT = {
    "zevaro": None,
    "velora": (348, .62),
    "silver-edge": (208, .5),
    "black-monarch": (2, .68),
    "noble-empire": (156, .55),
}
# product (box + bottle) areas that must keep their true colours: scene -> list of rects
KEEP = {
    1: [(232, 90, 812, 895), (822, 150, 1268, 895)],
    2: [(140, 90, 705, 870), (655, 170, 1065, 885), (1110, 20, 1530, 290)],
}


def scene1(name):
    im = Image.open(os.path.join(PH, "1.webp")).convert("RGB")
    up = name.upper()
    erase(im, (446, 568, 758, 642), (442, 568, 500, 642))
    im = gold_text(im, up, 606, 605, 58, 292)
    erase(im, (900, 750, 1192, 812), (896, 750, 968, 812))
    im = label_text(im, up, 1047, 781, 54, 272)
    erase(im, (410, 800, 490, 844), (500, 800, 580, 844), feather=3)
    erase(im, (684, 800, 776, 844), (560, 800, 652, 844), feather=3)
    small_text(im, "30ml ℮", 418, 815, 19)
    small_text(im, "1.0 FL.OZ.", 769, 815, 19, anchor="ra")
    return im


def scene2(name):
    im = Image.open(os.path.join(PH, "2.webp")).convert("RGB")
    up = name.upper()
    erase(im, (330, 600, 676, 672), (330, 674, 676, 724))        # box name
    im = gold_text(im, up, 500, 636, 64, 270)
    erase(im, (770, 758, 990, 815), (735, 760, 770, 812))        # bottle label
    im = label_text(im, up, 878, 786, 46, 190)
    erase(im, (1125, 350, 1515, 450), (1125, 292, 1515, 342))    # big title
    im = gold_text(im, up, 1320, 402, 84, 370)
    erase(im, (342, 781, 426, 811), (440, 781, 524, 811), feather=3)
    erase(im, (570, 781, 652, 811), (446, 781, 528, 811), feather=3)
    small_text(im, "30 ml ℮", 348, 785, 18)
    small_text(im, "1.0 FL.OZ.", 647, 785, 18, anchor="ra")
    return im


def accent(im, scene, slug):
    spec = ACCENT[slug]
    if not spec:
        return im
    hue, sat = spec
    hsv = np.asarray(im.convert("HSV")).astype(float)
    h = hsv[..., 0] * 360 / 255
    gold = (h > 18) & (h < 62) & (hsv[..., 1] > 70)           # warm gold / amber pixels only
    h2 = np.where(gold, hue + (h - 40) * .35, h)
    s2 = np.where(gold, np.clip(hsv[..., 1] * sat, 0, 255), hsv[..., 1])
    out = np.stack([(h2 % 360) * 255 / 360, s2, hsv[..., 2]], -1).astype("uint8")
    tinted = Image.fromarray(out, "HSV").convert("RGB")
    mask = Image.new("L", im.size, 0)
    d = ImageDraw.Draw(mask)
    for r in KEEP[scene]:
        d.rectangle(r, fill=255)
    mask = mask.filter(ImageFilter.GaussianBlur(22))
    return Image.composite(im, tinted, mask)


def finish(im):
    """Cinematic finish for the dark-luxury theme: 1.5x upscale, S-curve, gold bloom, vignette, film grain."""
    im = im.resize((int(im.width * 1.5), int(im.height * 1.5)), Image.LANCZOS).filter(ImageFilter.UnsharpMask(1.6, 70, 2))
    a = np.asarray(im).astype(float) / 255
    sc = a * a * (3 - 2 * a)
    a = a * .62 + sc * .38                                   # gentle S-curve: deeper blacks, richer highlights
    hi = np.clip((a - .62) / .38, 0, 1)
    hi_img = Image.fromarray((hi * 255).astype("uint8")).filter(ImageFilter.GaussianBlur(22))
    bloom = np.asarray(hi_img).astype(float) / 255 * np.array([1.0, .86, .6])
    a = 1 - (1 - a) * (1 - bloom * .24)                      # warm bloom on the gold highlights
    h, w = a.shape[:2]
    ys, xs = np.mgrid[0:h, 0:w]
    d = np.sqrt(((xs / w - .5) * 1.15) ** 2 + (ys / h - .5) ** 2)
    a *= (1 - np.clip((d - .3) / .6, 0, 1) ** 1.7 * .30)[..., None]
    a += np.random.default_rng(3).normal(0, .009, (h, w, 1))
    return Image.fromarray((np.clip(a, 0, 1) * 255).astype("uint8"))


def crop(im, box, size):
    k = im.width / 1536
    box = tuple(int(v * k) for v in box)
    c = im.crop(box).resize(size, Image.LANCZOS)
    return c.filter(ImageFilter.UnsharpMask(1.2, 60, 2))


# crop boxes in the 1536x1024 render: (x0, y0, x1, y1) -> output size
CROPS = {
    1: {
        "wide": ((0, 0, 1536, 1024), (2304, 1536)),
        "portrait": ((380, 0, 1204, 1024), (1200, 1490)),   # box + bottle 4:5
        "square": ((246, 0, 1270, 1024), (1200, 1200)),
        "story": ((560, 0, 1136, 1024), (1080, 1920)),
        "bottle": ((790, 120, 1290, 920), (1000, 1280)),
    },
    2: {
        "wide": ((0, 0, 1536, 1024), (2304, 1536)),
        "portrait": ((200, 0, 1024, 1024), (1200, 1490)),
        "square": ((130, 0, 1154, 1024), (1200, 1200)),
        "story": ((480, 0, 1056, 1024), (1080, 1920)),
        "bottle": ((630, 150, 1090, 920), (1000, 1286)),
    },
}


def main():
    os.makedirs(OUT, exist_ok=True)
    thumbs = {}
    for name, slug in FRAGRANCES:
        folder = os.path.join(OUT, slug)
        os.makedirs(folder, exist_ok=True)
        for scene, fn in ((1, scene1), (2, scene2)):
            base = fn(name)
            tones = {"gold": base}
            if ACCENT[slug]:
                tones["accent"] = accent(base, scene, slug)
            for tone, im in tones.items():
                im = finish(im)
                for cname, (box, size) in CROPS[scene].items():
                    out = crop(im, box, size)
                    out.save(os.path.join(folder, f"{slug}-s{scene}-{tone}-{cname}.jpg"), quality=92, optimize=True, progressive=True)
                t = im.copy()
                t.thumbnail((380, 260))
                thumbs[(slug, scene, tone)] = t
        print("done", slug, flush=True)
    # contact sheet: per fragrance, scene1 + scene2, gold then accent
    cols = 4
    sheet = Image.new("RGB", (cols * 380, len(FRAGRANCES) * 260), (20, 20, 20))
    for r, (name, slug) in enumerate(FRAGRANCES):
        k = 0
        for scene in (1, 2):
            for tone in ("gold", "accent"):
                t = thumbs.get((slug, scene, tone))
                if t:
                    sheet.paste(t, (k * 380, r * 260))
                    k += 1
    sheet.save(os.path.join(OUT, "contact-sheet.jpg"), quality=88)


if __name__ == "__main__":
    main()
