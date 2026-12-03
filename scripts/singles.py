"""
Single-bottle product photos for each fragrance.

  python -I scripts/singles.py      (run after scene_edit.py)

  branding/web/scenes/<slug>-single.jpg   bottle on the marble pedestal (from the edited pic-1 scene)
  branding/web/scenes/<slug>-lineup.jpg   4:5 portrait cut from the client's five-bottle lineup (pic 3)
"""
import os

from PIL import Image, ImageEnhance, ImageFilter

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SC = os.path.join(ROOT, "branding", "web", "scenes")
LINEUP = os.path.join(ROOT, "branding", "photos", "3.webp")

# bottle x-ranges in pic 3 (1536x1024), measured; y range shared
BOTTLES = {
    "zevaro": (88, 362),
    "velora": (382, 638),
    "silver-edge": (648, 892),
    "black-monarch": (904, 1156),
    "noble-empire": (1188, 1452),
}
Y1, Y2 = 318, 842


def pedestal_single(slug):
    im = Image.open(os.path.join(SC, f"{slug}-scene.jpg")).convert("RGB")
    out = im.crop((790, 140, 1320, 965))           # bottle + pedestal, box excluded
    out = out.resize((out.width * 2, out.height * 2), Image.LANCZOS).filter(ImageFilter.UnsharpMask(2, 60, 2))
    out.save(os.path.join(SC, f"{slug}-single.jpg"), quality=90, optimize=True, progressive=True)


def lineup_single(slug, lineup):
    x1, x2 = BOTTLES[slug]
    sharp = lineup.crop((x1, Y1, x2, Y2))
    H = Y2 - Y1
    W = int(H * 4 / 5)
    bg = lineup.crop((max(0, x1 - 120), Y1, min(lineup.width, x2 + 120), Y2)).resize((W, H), Image.LANCZOS)
    bg = ImageEnhance.Brightness(bg.filter(ImageFilter.GaussianBlur(28))).enhance(0.55)
    # feather the sharp crop's side edges into the blurred surround
    mask = Image.new("L", sharp.size, 255)
    px = mask.load()
    f = 18
    for x in range(f):
        a = int(255 * x / f)
        for y in range(sharp.height):
            px[x, y] = min(px[x, y], a)
            px[sharp.width - 1 - x, y] = min(px[sharp.width - 1 - x, y], a)
    bg.paste(sharp, ((W - sharp.width) // 2, 0), mask)
    out = bg.resize((W * 2, H * 2), Image.LANCZOS).filter(ImageFilter.UnsharpMask(2, 70, 2))
    out.save(os.path.join(SC, f"{slug}-lineup.jpg"), quality=90, optimize=True, progressive=True)


if __name__ == "__main__":
    lineup = Image.open(LINEUP).convert("RGB")
    for slug in BOTTLES:
        pedestal_single(slug)
        lineup_single(slug, lineup)
        print("singles", slug)
