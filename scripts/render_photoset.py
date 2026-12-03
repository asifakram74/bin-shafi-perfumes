"""
Photo-style close-ups from the client's renders (no redrawing, nothing uploaded).

  python -I scripts/render_photoset.py

Per fragrance (branding/web/renders/<slug>/photoset/):
  macro-cap, macro-crest, macro-base (render 2), macro-cap-b, macro-box (render 1)  -> 1600x1200, shallow depth of field
  lineup-focus (render 3: that bottle sharp and lit, the other four softly defocused) -> 1200x1490
"""
import os
import sys

import numpy as np
from PIL import Image, ImageDraw, ImageFilter

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from render_variants import scene1, scene2, accent, finish, ACCENT, OUT  # noqa: E402
from scene_edit import FRAGRANCES, PH  # noqa: E402

MACROS = [  # scene, name, box in 1536x1024 (4:3)
    (2, "macro-cap", (700, 150, 1020, 390)),
    (2, "macro-crest", (690, 410, 1040, 672)),
    (2, "macro-base", (640, 640, 1100, 985)),
    (1, "macro-cap-b", (880, 140, 1200, 380)),
    (1, "macro-box", (330, 330, 780, 667)),
]
LINEUP_X = {"zevaro": 232, "velora": 510, "silver-edge": 772, "black-monarch": 1030, "noble-empire": 1318}


def dof(im, rx=.62, ry=.62, blur=7, dark=.82):
    w, h = im.size
    m = Image.new("L", (w, h), 0)
    ImageDraw.Draw(m).ellipse((w * (.5 - rx / 2), h * (.5 - ry / 2), w * (.5 + rx / 2), h * (.5 + ry / 2)), fill=255)
    m = m.filter(ImageFilter.GaussianBlur(w * .12))
    bg = im.filter(ImageFilter.GaussianBlur(blur))
    bg = Image.fromarray((np.asarray(bg).astype(float) * dark).astype("uint8"))
    return Image.composite(im, bg, m)


def main():
    base3 = Image.open(os.path.join(PH, "3.webp")).convert("RGB")
    for name, slug in FRAGRANCES:
        folder = os.path.join(OUT, slug, "photoset")
        os.makedirs(folder, exist_ok=True)
        cache = {}
        for sc, fn in ((1, scene1), (2, scene2)):
            im = fn(name)
            cache[sc] = finish(accent(im, sc, slug) if ACCENT[slug] else im)
        for sc, label, box in MACROS:
            im = cache[sc]
            k = im.width / 1536
            c = im.crop(tuple(int(v * k) for v in box)).resize((1600, 1200), Image.LANCZOS)
            c = c.filter(ImageFilter.UnsharpMask(2, 80, 2))
            dof(c).save(os.path.join(folder, f"{slug}-{label}.jpg"), quality=92, optimize=True, progressive=True)
        # lineup focus (render 3, gold)
        L = finish(base3)
        k = L.width / 1536
        cx = LINEUP_X[slug]
        x0 = max(0, min(1536 - 820, cx - 410))
        c = L.crop((int(x0 * k), 0, int((x0 + 820) * k), int(1024 * k))).resize((1200, 1498), Image.LANCZOS)
        w, h = c.size
        fx = (cx - x0) / 820 * w
        m = Image.new("L", (w, h), 0)
        ImageDraw.Draw(m).ellipse((fx - w * .27, h * .26, fx + w * .27, h * .86), fill=255)
        m = m.filter(ImageFilter.GaussianBlur(70))
        bg = c.filter(ImageFilter.GaussianBlur(9))
        bg = Image.fromarray((np.asarray(bg).astype(float) * .6).astype("uint8"))
        Image.composite(c, bg, m).save(os.path.join(folder, f"{slug}-lineup-focus.jpg"), quality=92, optimize=True, progressive=True)
        print("done", slug, flush=True)
    # contact sheet
    labels = [m[1] for m in MACROS] + ["lineup-focus"]
    sheet = Image.new("RGB", (len(labels) * 300, len(FRAGRANCES) * 260), (20, 20, 20))
    for r, (name, slug) in enumerate(FRAGRANCES):
        for c, lab in enumerate(labels):
            t = Image.open(os.path.join(OUT, slug, "photoset", f"{slug}-{lab}.jpg"))
            t.thumbnail((300, 260))
            sheet.paste(t, (c * 300, r * 260))
    sheet.save(os.path.join(OUT, "photoset-contact-sheet.jpg"), quality=88)


if __name__ == "__main__":
    main()
