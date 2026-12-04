# Video prompts — home slider

## Noble Empire (slide video)

**How to make it:** use **image-to-video** (Runway Gen-4, Kling, Veo, Sora, Higgsfield) and upload
the Noble Empire photo with the box and ingredients (`3.webp`) as the **start frame**. That keeps the real bottle and label.
Text-to-video will garble "BIN SHAFI" and "NOBLE EMPIRE".
If the tool has an **end frame** option (Kling, Runway), upload the same photo there too. That makes the loop close cleanly.

**Settings:** 16:9, 1920×1080, 8–10 s, 24 fps, seamless loop, no audio.
Make a second 9:16 version for mobile. The website adds the headline over the left side, so keep that side empty.

### Main prompt

```
Luxury perfume commercial, slow cinematic loop. The Noble Empire bottle — a faceted
octagonal glass flacon with a black-and-gold marble label, gold crown "BS" monogram,
"BIN SHAFI PERFUMES" and a "NOBLE EMPIRE" name plate, polished gold collar and a clear
diamond-cut crystal cap — stands on a round dark marble pedestal, placed in the right
third of the frame. The left two thirds are calm, soft-focus negative space.

Setting: a deep teal-green room (#0f2b2c) with soft copper (#b57a52) and warm
pearl-cream (#f3f1ec) light. A faint Moroccan lattice is in the background, out of focus.
The black Bin Shafi gift box with its gold crown monogram stands slightly behind
the bottle.

Ingredients arranged at the base, in focus: a halved bergamot, pink peppercorns, sprigs
of rosemary and davana, dark oud wood chips, golden white-amber resin crystals, a roll
of tan leather and dry vetiver roots.

Motion: a very slow 15-degree dolly arc around the bottle, from left to right, that eases
to a stop and glides back to the exact starting position. A thin
ribbon of warm incense smoke curls up behind it. A copper light sweep travels across the
gold collar and the label edges. The crystal cap catches a single sparkle. Tiny
dust motes drift in the light. Gentle and elegant, never fast.

Look: shallow depth of field, 85mm macro lens, rich contrast, deep emerald shadows, warm
copper highlights, glossy reflections on the marble, high-end fragrance ad. 1080p, photoreal.
The final frame matches the first frame so the video loops.
```

### Negative prompt

```
changed label text, misspelled words, extra bottles, warped or melting glass, bent cap,
hands, people, purple, blue, neon, cartoon, oversaturated gold, fast camera moves,
zoom jumps, flicker, watermark, captions, logos other than Bin Shafi
```

### Other versions (use the same settings and negative prompt)

For the slider, each version must loop. Upload the same photo as both the start frame and the end frame,
or have the camera move return to where it started.

1. **Notes reveal (3 beats, 10 s):** start on a macro of bergamot and pink pepper (top notes).
   Then rack focus through oud chips and amber crystals (heart). End on leather and vetiver
   at the base of the bottle, then pull back to show the hero bottle. Use photo 3 as the end frame.
2. **Night garden (photo 1 as the start frame):** the dark-green garden at dusk with warm
   lantern bokeh. Ivy leaves stir in a light breeze and the lantern glow flickers on the gold
   label. Slow push in. Grade the greens towards teal #0f2b2c so they match the site.
3. **Candlelit (photo 2 as the start frame):** keep the candles, but recolour the purple velvet to
   deep teal-green velvet with copper candlesticks. The flames flicker, light moves across the
   crystal cap and a slow orbit runs left to right. (Purple is not part of the website palette.)

### Before uploading to the site

- Export as MP4 (H.264, ≤ 4 MB, no audio) plus WebM. Use a still of frame 1 as the poster image.
- On the website: `autoplay muted loop playsinline`.
