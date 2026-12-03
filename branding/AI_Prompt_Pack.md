# Bin Shafi – AI photo prompt pack

Goal: real-looking campaign photographs of the exact Bin Shafi bottle in new settings.

## 1. What to upload as the reference (every time)

| Use | File |
|---|---|
| Best reference (bottle, clean) | `branding/web/renders/<slug>/<slug>-s2-<gold or accent>-bottle.jpg` |
| Transparent bottle | `branding/web/backgrounds/<slug>/<slug>-cutout.png` |
| Box + bottle together | `branding/web/renders/<slug>/<slug>-s1-<gold or accent>-wide.jpg` |

`<slug>` = zevaro, velora, silver-edge, black-monarch, noble-empire.

Works best in: Midjourney (`--cref` / image prompt), Gemini / ChatGPT image editing (upload + prompt), Flux Kontext, Ideogram.

## 2. Master prompt (paste first, then add ONE scene line from section 3)

> Using the uploaded image as the exact product reference: keep the perfume bottle completely unchanged – same octagonal black-marble label with gold trim, same "BIN SHAFI PERFUMES" gold crest, same clear faceted crystal cap and gold collar, same name "{NAME}" on the white label strip. Do not redraw, restyle or re-letter the label. Photograph it as a real luxury product shot: 85 mm lens, f/2.8, shallow depth of field, natural soft light, true-to-life reflections and a physically correct contact shadow, subtle film grain, 4:5 vertical, high resolution, no text overlays, no extra logos.

Negative / avoid: *misspelled label text, warped bottle shape, extra bottles, floating bottle, plastic look, oversaturated colours, watermarks.*

## 3. Scene lines (add one to the master prompt)

**Lifestyle / natural**
1. *Beach:* standing on wet golden sand at sunrise, soft turquoise sea and gentle foam behind, warm rim light on the gold.
2. *Desert dune:* on rippled sand, golden-hour dunes behind, warm haze, fine sand blowing.
3. *Window table:* on a dark walnut table beside a sunlit window, soft shadows of the window frame on a plaster wall.
4. *Garden ledge:* on a cream travertine ledge, blurred green garden and dappled sunlight behind.
5. *Hand-held:* held between a man's fingers (or a woman's hand with gold bangles), bottle facing camera, soft bokeh background, label sharp.
6. *Dressing table:* on a marble vanity with a gold-framed mirror, soft morning light, a few fresh roses beside it.

**Fresh / trending**
7. *Water splash:* bottle standing in shallow clear water with a crown splash and floating citrus slices and ice, aqua background, crisp droplets.
8. *Petals:* on a pale surface with scattered rose petals, a few petals falling in front, blurred petals in the foreground.
9. *Oud evening:* on dark wood beside oud chips, glowing incense smoke, warm candle bokeh behind.
10. *Gift moment:* open black gift box with gold ribbon, bottle beside it, tissue paper, soft studio light.
11. *Pakistani wedding / Eid:* on a brass tray with marigolds and jasmine garlands, warm festive lights blurred behind.
12. *Dark luxury (brand look):* black marble podium, gold smoke, dramatic spot light, mirror-like reflection.

## 4. Per-fragrance mood (swap into the scene line)

| Fragrance | Accent / mood words |
|---|---|
| ZEVARO | warm amber and gold, woody, sunset light |
| VELORA | soft rose and blush pink, floral, romantic daylight |
| SILVER EDGE | cool steel blue and silver, fresh, crisp morning light |
| BLACK MONARCH | deep oxblood red, leather and oud, low-key dramatic light |
| NOBLE EMPIRE | royal plum and deep emerald, regal, candle-lit |

## 5. Fix-ups after generation (always check)

1. Zoom on the label – generators often garble small text. If wrong, re-run with "keep label text exactly as the reference", or cut the generated background and place the real cutout bottle on it.
2. Check the cap shape (8 facets, clear crystal) and gold collar.
3. Send the best images back here and I will fix labels, match the colour grade to the site, and make 4:5 / square / story crops.

## 6. Ready example (copy-paste)

> Using the uploaded image as the exact product reference: keep the perfume bottle completely unchanged – same octagonal black-marble label with gold trim, same "BIN SHAFI PERFUMES" gold crest, same clear faceted crystal cap and gold collar, same name "VELORA" on the white label strip. Do not redraw or re-letter the label. A luxury product photograph of it standing on a pale marble vanity in soft morning light, scattered pale-pink rose petals around the base, a few blurred petals in the foreground, gentle blush-pink background. 85 mm lens, f/2.8, shallow depth of field, true reflections, physically correct contact shadow, subtle film grain, 4:5 vertical, high resolution, no text overlays.

---

## 7. Shop-grid style (square 1:1 cards, one distinct look per product)

Reference style: every product card has its own coloured or textured backdrop, the bottle and box together, a few natural props, soft directional light. Use the master prompt, change "4:5 vertical" to "1:1 square", and attach the box + bottle reference (`...-s1-...-wide.jpg`). Add ONE line:

| Fragrance | Card scene line |
|---|---|
| ZEVARO | box and bottle on dark brown satin, warm amber spotlight from the left, oud wood chips and a brass dish in front |
| VELORA | box and bottle on flowing blush-pink silk, a pink peony and loose petals, soft window light, airy |
| SILVER EDGE | box and bottle on a steel-blue backdrop with ice cubes and water droplets, crisp cool top light, reflective glass surface |
| BLACK MONARCH | box and bottle on black velvet with a single beam of warm light, dark red rose and gold dust, moody low-key |
| NOBLE EMPIRE | box and bottle on deep plum fabric with gold-trimmed tray, dried emerald-green leaves and candlelight bokeh |

Tips: keep the bottle at about 60% of the frame height, leave clear space around it, give each fragrance a different dominant colour so the grid looks varied, and always generate the pair (box + bottle) in the same prompt so the lighting matches.
