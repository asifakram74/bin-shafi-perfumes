# Bin Shafi Perfumes: image prompts for the whole site

Made for the green design: deep teal `#0f2b2c`, copper `#b57a52`, pearl `#f3f1ec`, soft champagne gold. The look is quiet luxury. French elegance meets Arabian depth, and the light is calm and editorial.

## How to use these (important)

AI tools can't copy our real bottle label exactly. Every bottle they draw will come out slightly wrong. Use one of these two approaches:

1. **Background-only (recommended):** generate the empty scene (the prompts marked **[EMPTY SCENE]**), then place the real bottle cut-out on it. The cut-outs are in `branding/web/cutouts/`.
2. **Reference image:** upload the real bottle photo as an image reference (Midjourney `--cref`/`--sref`, Flux Kontext, ChatGPT image edit, Firefly "reference"). Then use the prompt and ask it to *keep the bottle and label exactly as in the reference*.

**Style anchor.** Paste this at the end of every prompt:

> luxury perfume editorial photography, soft diffused natural light, deep teal and warm copper colour palette with pearl-ivory highlights, champagne gold accents, calm, minimal, high-end, shallow depth of field, fine film grain, shot on medium format, 85mm lens, photorealistic

**Negative prompt.** Use this where the tool allows it:

> text, watermark, logo, extra bottles, distorted label, plastic look, neon, oversaturated, cluttered, cartoon, people's faces, hands with extra fingers, low resolution

**Bottle description.** Use this when the bottle must appear:

> a square black glass perfume bottle with an ornate gold-framed label, gold crown crest and "BS" monogram, faceted clear crystal cap on a gold collar

---

## 1. Home page

### 1.1 Hero background (behind the floating bottle): 2400×1400, 16:9
**[EMPTY SCENE]** A soft pearl-ivory studio backdrop with a very faint copper-gold glow on the right side where a bottle will stand. There is a subtle round shadow on a smooth surface. Thin warm light rays come from the top right, and a hint of teal falls into the shadows. The left half stays clean and bright for headline text.

### 1.2 Hero (alternative full-photo version): 2400×1400
A single bottle (as described) on a low travertine plinth. Morning sun comes through a tall arched window and casts a long arch-shaped shadow. The walls are pearl plaster. One sprig of dried lavender and a small piece of agarwood lie at the base. Leave negative space on the left.

### 1.3 Collection tiles (arch cards): 1200×1500, 4:5, three images
- **Men:** **[EMPTY SCENE]** dark teal velvet and smoked oak wood, a leather-bound book and a brass watch out of focus, a moody low side light, a copper rim light, and space in the centre for the bottle.
- **Women:** **[EMPTY SCENE]** pearl silk drapery, blush peony petals, a pale pink and ivory palette touched with soft copper, a gentle high-key light, and space in the centre.
- **Unisex:** **[EMPTY SCENE]** a sand-coloured stone plinth, a dried palm leaf shadow, a warm neutral palette that moves from teal to sand, a balanced light, and space in the centre.

### 1.4 "Our story / French grace, Arabian depth": 1600×1200
A split atmosphere. On the left, a Parisian limestone balcony with a wrought-iron railing in soft morning light. On the right, warm desert dusk with brass incense and oud chips. The two halves blend seamlessly in the middle and the whole image is unified by a teal-and-copper colour grade. No bottle (or add the cut-out on top later).

### 1.5 Exclusive offer banner: 2400×900, wide
**[EMPTY SCENE]** A deep teal background with a soft copper radial glow in the top right. Out-of-focus golden bokeh is scattered lightly, and there is a smooth dark reflective surface along the bottom. Leave room on the left for text.

### 1.6 Discovery Set feature: 1600×1200
An open black gift box with a gold foil inner lid. It holds five small black-and-gold perfume vials in a row, lying on pearl satin. Shoot from slightly above. A teal backdrop and warm copper side light.

### 1.7 Testimonials / reviews background (optional): 2400×1000
**[EMPTY SCENE]** A very soft out-of-focus pearl-ivory texture of linen and plaster. It barely shows, so the text stays readable.

---

## 2. Product pages (detail page)

Make each prompt once per fragrance. Each fragrance has its own mood, based on its real notes. Use **4:5 (1200×1500)** for the gallery and **1:1 (1500×1500)** for zoom.

Use these 4 shots for every product:
- **A. Hero scene:** the bottle in its mood scene (see the table below).
- **B. Ingredients flat-lay:** **[EMPTY SCENE]** the raw notes arranged around an empty centre spot, shot from above.
- **C. Detail macro:** the crystal cap and gold label up close, with light catching the facets. Use the reference image.
- **D. In hand / lifestyle:** a hand with an elegant cuff or sleeve holding the bottle. Crop the face out. Soft window light.

| Fragrance | A. Hero scene mood | B. Flat-lay ingredients |
|---|---|---|
| **Noble Empire** (amber, woody, spicy) | A dark carved-wood surface, amber resin glowing in a brass dish, smoke curling, a deep teal and burnished copper palette, regal and candle-warm | Bergamot slices, pink peppercorns, oud wood chips, white amber chunks, a rosemary sprig, a strip of tan leather, vetiver roots |
| **Black Monarch** (warm, sweet, woody) | A black marble surface, drips of dark toffee caramel, warm amber woods, a low golden spotlight, rich chocolate-brown and copper tones | Green cardamom pods, broken toffee pieces, amber wood shavings, cinnamon bark |
| **Silver Edge** (fresh, aromatic, woody) | Cool grey slate and brushed steel, fresh sage leaves, crisp morning light, silver-teal palette, clean and sharp | Fresh sage, geranium leaves and pink geranium flowers, pale wood shavings, tonka beans |
| **Velora** (fruity, floral, sweet) | Pearl silk, blush peonies, cut purple passion fruit, a soft dreamy high-key light, blush, lilac and pearl palette | Halved purple passion fruit, peony petals, vanilla pods, a white orchid |
| **Zevaro** (fresh, marine, woody) | Wet pale stone by the sea, gentle water ripples, a sea-glass teal palette, driftwood, bright coastal daylight | Lemon and bergamot slices, sea salt crystals, rosemary, driftwood pieces, white musk flowers |

**Example full prompt (Zevaro, A):**
> A square black glass perfume bottle with an ornate gold-framed label and faceted crystal cap standing on wet pale limestone at the edge of calm turquoise water, gentle ripples reflecting light onto the bottle, a piece of bleached driftwood and sea salt crystals beside it, bright coastal morning light, sea-glass teal and pearl palette with copper highlights, + style anchor

---

## 3. Shop, Collections and category pages

### 3.1 Shop page banner: 2400×800
**[EMPTY SCENE]** A long travertine shelf against a pearl plaster wall with five evenly spaced empty spots (for five bottle cut-outs). Soft arch-shaped shadows fall across the wall, with a copper warm light.

### 3.2 Collections page lineup: 2400×1000
Five black-and-gold bottles in a gentle V (the tallest in the centre) on a teal stone podium, with a copper glow behind and a reflective floor. *(Better: make the empty podium and add the five cut-outs.)*

### 3.3 Category banners: 2400×700 each
- **Men:** dark teal and smoked wood, leather, brass. Strong and quiet.
- **Women:** pearl silk, peonies, blush light.
- **Unisex:** sand stone, palm shadow, neutral warmth.

### 3.4 Scent-family pills / icons (optional, 800×800, 1:1)
Close-up texture squares for each family: amber resin, toffee drizzle, sage leaves, peony petals, sea water ripples. Fill the frame with each and give them a teal-copper grade.

---

## 4. About page

### 4.1 About hero: 2400×1200
The hands of a perfumer (no face) using a glass pipette to drop amber oil into a small beaker. Rows of glass vials and blotter strips sit on a dark teal workbench. Warm copper light and a calm, craft feel.

### 4.2 "Two traditions" pair: 1200×1500 each
- **French:** a Parisian perfume atelier with tall windows, an old wooden organ of essential oil bottles, and pearl morning light.
- **Arabian:** a brass mabkhara incense burner with oud smoke, a woven rug, lantern glow, and deep teal shadows.

### 4.3 Ingredients mosaic: 1600×1600
Shot from above on pearl stone: a grid of raw materials (oud chips, amber, cardamom, sage, peony, passion fruit, vanilla, sea salt) in small brass and ceramic dishes. Even soft light.

### 4.4 Packaging / bottle craft: 1600×1200
The bottle beside its black-and-gold box on pearl satin. A spotlight catches the crystal cap. Use the reference image.

---

## 5. Contact, FAQs, policies, order tracking

### 5.1 Contact banner: 2400×800
**[EMPTY SCENE]** A pearl marble desk corner with a cream card, a brass pen and a sprig of dried flowers. Soft window light and a teal wall. Leave space for the form or text.

### 5.2 FAQs / policies header (shared): 2400×600
**[EMPTY SCENE]** An abstract, very soft teal-to-pearl gradient with a gentle silk fold texture and a faint copper glow. No objects.

### 5.3 Order tracking / delivery: 1600×1000
A black gift box wrapped in a copper satin ribbon on a pearl surface, with a soft-focus delivery parcel behind it. Warm, trustworthy and calm.

### 5.4 Gift packaging option: 1200×1200
The bottle in its box, wrapped with copper ribbon and a small blank cream tag, on teal velvet.

---

## 6. Small extras

- **Cart drawer / empty cart image (800×800):** **[EMPTY SCENE]** a single copper satin ribbon curled on a pearl surface. Minimal.
- **404 page (1600×1000):** an empty pearl plinth in an arch-shaped niche, a soft spotlight, and a single falling peony petal.
- **Newsletter strip (2400×600):** **[EMPTY SCENE]** a teal backdrop, soft out-of-focus perfume mist with copper light glinting through it.
- **Open Graph / social share image (1200×630):** five bottles on a teal podium, copper glow, and space on the left for the logo.
- **Instagram post (1080×1350) / story (1080×1920):** use any product hero scene above, with extra empty space at the top for text.

---

## Quick checklist before uploading

- Export as **WebP**, quality 80-85, with the longest side ≤ 2400 px (≤ 1500 px for the gallery).
- Make sure the bottle label is exactly the real one. If the AI changed it, replace it with the cut-out.
- Keep all images in the same teal/copper/pearl grade so the site looks like one shoot.
- The bottle size is 50 ml. Don't let the AI show "100 ml" on anything.
