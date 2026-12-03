"""
Studio-grade enhancement for every product / campaign image.

  python -I scripts/enhance.py

Reads branding/web/scenes/*, writes branding/web/enhanced/* (same names) plus:
  discovery-set-studio.jpg   real tester box cut out of the video and placed on a studio backdrop (4:5)
  discovery-set-square.jpg   1:1 tray close-up from that studio shot
Pure PIL: upscale, light denoise (video frames), clarity, sharpening, tone curve, warm grade, vignette.
"""
import os

from PIL import Image, ImageChops, ImageDraw, ImageEnhance, ImageFilter, ImageOps

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SC = os.path.join(ROOT, "branding", "web", "scenes")
OUT = os.path.join(ROOT, "branding", "web", "enhanced")
FR = os.path.join(ROOT, "branding", "frames2")
os.makedirs(OUT, exist_ok=True)

SLUGS = ["zevaro", "velora", "silver-edge", "black-monarch", "noble-empire"]


def s_curve(v):
    # gentle S-curve: deeper shadows, brighter highlights, protected midtones
    x = v / 255.0
    y = x + 0.12 * (x - 0.5) * (1 - abs(2 * x - 1)) * 2
    return max(0, min(255, int(y * 255)))


LUT = [s_curve(i) for i in range(256)]


def vignette(img, strength=0.28):
    w, h = img.size
    m = Image.new("L", (w, h), 0)
    ImageDraw.Draw(m).ellipse((-w * 0.18, -h * 0.18, w * 1.18, h * 1.18), fill=255)
    m = m.filter(ImageFilter.GaussianBlur(min(w, h) * 0.18))
    dark = ImageEnhance.Brightness(img).enhance(1 - strength)
    return Image.composite(img, dark, m)


def warm(img, amt=0.06):
    r, g, b = img.split()
    r = r.point(lambda v: min(255, int(v * (1 + amt))))
    b = b.point(lambda v: int(v * (1 - amt * 0.8)))
    return Image.merge("RGB", (r, g, b))


def grade(img, scale=1.0, denoise=False, clarity=45, sharpen=80, vig=0.22):
    img = img.convert("RGB")
    if denoise:
        img = img.filter(ImageFilter.MedianFilter(3))
    if scale != 1.0:
        img = img.resize((int(img.width * scale), int(img.height * scale)), Image.LANCZOS)
    img = ImageOps.autocontrast(img, cutoff=0.4)
    img = img.point(LUT * 3)
    img = img.filter(ImageFilter.UnsharpMask(radius=max(6, int(img.width / 180)), percent=clarity, threshold=0))  # clarity
    img = img.filter(ImageFilter.UnsharpMask(radius=1.4, percent=sharpen, threshold=2))                         # detail
    img = ImageEnhance.Color(img).enhance(1.06)
    img = warm(img)
    if vig:
        img = vignette(img, vig)
    return img


def save(img, name, q=90):
    img.save(os.path.join(OUT, name), quality=q, optimize=True, progressive=True)


def studio_box():
    """Cut the real open tester box out of the video frame and stage it on a studio backdrop."""
    fr = Image.open(os.path.join(FR, "v1-13.png")).convert("RGB")
    poly = [(32, 2), (394, 2), (395, 120), (396, 334), (399, 350), (414, 756), (408, 766), (26, 766), (18, 756), (28, 350), (19, 338), (26, 326)]
    K = 3
    big = grade(fr, scale=K, denoise=True, clarity=55, sharpen=110, vig=0)
    mask = Image.new("L", big.size, 0)
    ImageDraw.Draw(mask).polygon([(x * K, y * K) for x, y in poly], fill=255)
    mask = mask.filter(ImageFilter.GaussianBlur(2.2))
    bb = mask.getbbox()
    box = big.crop(bb)
    bm = mask.crop(bb)

    W, H = 1600, 2000
    bg = Image.new("RGB", (W, H))
    d = ImageDraw.Draw(bg)
    for y in range(H):
        t = y / H
        d.line((0, y, W, y), fill=(int(26 - 18 * t), int(23 - 16 * t), int(20 - 14 * t)))
    glow = Image.new("L", (W, H), 0)
    ImageDraw.Draw(glow).ellipse((W * .08, H * .05, W * .92, H * .78), fill=120)
    glow = glow.filter(ImageFilter.GaussianBlur(220))
    bg = Image.composite(Image.new("RGB", (W, H), (120, 88, 40)), bg, glow)

    s = min(W * 0.78 / box.width, H * 0.80 / box.height)
    box = box.resize((int(box.width * s), int(box.height * s)), Image.LANCZOS)
    bm = bm.resize(box.size, Image.LANCZOS)
    x, y = (W - box.width) // 2, int(H * 0.06)
    # floor reflection
    ref = box.transpose(Image.FLIP_TOP_BOTTOM).crop((0, 0, box.width, int(box.height * 0.16)))
    rm = Image.linear_gradient("L").resize(ref.size).point(lambda v: int((255 - v) * 0.18))
    bg.paste(ref, (x, y + box.height), rm)
    # contact shadow
    sh = Image.new("L", (W, H), 0)
    ImageDraw.Draw(sh).rectangle((x + 10, y + box.height - 16, x + box.width - 10, y + box.height + 10), fill=200)
    sh = sh.filter(ImageFilter.GaussianBlur(24))
    bg = Image.composite(Image.new("RGB", (W, H), (0, 0, 0)), bg, sh)
    bg.paste(box, (x, y), bm)
    bg = vignette(bg, 0.25)
    save(bg, "discovery-set-studio.jpg")
    # square tray close-up from the staged shot
    ty = y + int(box.height * 0.43)
    side = int(box.width * 1.04)
    cx = W // 2
    save(bg.crop((cx - side // 2, ty - int(side * 0.05), cx + side // 2, ty + int(side * 0.95))), "discovery-set-square.jpg")


if __name__ == "__main__":
    for slug in SLUGS:
        save(grade(Image.open(os.path.join(SC, f"{slug}-square.jpg")), scale=1.4), f"{slug}-square.jpg")
        save(grade(Image.open(os.path.join(SC, f"{slug}-single.jpg")), scale=1.0, clarity=40), f"{slug}-single.jpg")
        save(grade(Image.open(os.path.join(SC, f"{slug}-lineup.jpg")), scale=1.2, clarity=40), f"{slug}-lineup.jpg")
        save(grade(Image.open(os.path.join(SC, f"{slug}-scene.jpg")), scale=1.35, vig=0.18), f"{slug}-scene.jpg")
        print("enhanced", slug)
    for name in ("banner-collection.jpg", "banner-zevaro.jpg", "zevaro-feature.jpg"):
        save(grade(Image.open(os.path.join(SC, name)), scale=1.3, vig=0.15), name)
    for name in ("discovery-set-open.jpg", "discovery-set-lid.jpg"):
        save(grade(Image.open(os.path.join(SC, name)), scale=1.4, denoise=True, clarity=55, sharpen=110), name)
    studio_box()
    print("done")
