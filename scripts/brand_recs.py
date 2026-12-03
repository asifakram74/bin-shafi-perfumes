"""Branding recommendations book -> branding/brand-kit/Bin_Shafi_Branding_Recommendations.html (print to PDF with Chrome).
Needs scripts/brand_kit.py to have run first (reads logos/*.svg) and design_directions.py (img/*.png bottle cutouts)."""
import os, re
ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
OUT = os.path.join(ROOT, "branding", "brand-kit")


def logo(name, kind, css=""):
    s = open(os.path.join(OUT, "logos", f"{name}-{kind}.svg"), encoding="utf-8").read()
    s = re.sub(r"<style>.*?</style>", "", s, flags=re.S)
    return s.replace("<svg ", f'<svg style="{css}" ', 1)


G, B, K = "gold", "bronze", "black"
FR = [("Zevaro", "zevaro", "Woody Amber", "#b9772e", "Amber"), ("Velora", "velora", "Floral", "#c98a96", "Rose"),
      ("Silver Edge", "silver-edge", "Fresh Aromatic", "#8e9aab", "Steel"), ("Black Monarch", "black-monarch", "Oud & Leather", "#6b2a24", "Oxblood"),
      ("Noble Empire", "noble-empire", "Oud & Rose", "#8c3b5a", "Royal plum")]
TAGS = [("Five signature fragrances. One crown.", "Short, ownable, ties the crown to the range. Our top pick."),
        ("Wear the crown.", "Bold and confident; strong for social and packaging."),
        ("Fragrance fit for royalty.", "Clear and classic; the safest for older audiences."),
        ("Scent of nobility.", "Already used on the site; elegant and easy to translate to Urdu."),
        ("Crafted in gold. Worn with pride.", "Warm, gifting-oriented; good for Eid and weddings."),
        ("Your signature, bottled.", "Personal and modern; suits the Discovery Set.")]

CSS = '''
@font-face{font-family:"Cinzel";src:url("../fonts/Cinzel.ttf");font-weight:400 900}
@import url("https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Manrope:wght@400;500;600;700&display=swap");
@page{size:A4;margin:0}*{box-sizing:border-box;margin:0;padding:0}
html{-webkit-print-color-adjust:exact;print-color-adjust:exact}
body{font-family:Manrope,sans-serif;color:#1b1915;font-size:11px;line-height:1.55}
.pg{width:210mm;height:297mm;padding:15mm;position:relative;overflow:hidden;page-break-after:always;background:#f7f4ee}
.dk{background:#0b0a09;color:#ebe5d8}
h1,h2,h3{font-family:"Cormorant Garamond",serif;font-weight:500;color:#12100d;line-height:1.04}.dk h1,.dk h2,.dk h3{color:#f7f1e4}
h2{font-size:34px}h3{font-size:20px;margin-bottom:3px}
.ey{font-size:9.5px;letter-spacing:.22em;font-weight:700;color:#8a6420;text-transform:uppercase;margin-bottom:6px}.dk .ey{color:#c9a14a}
.mut{color:#5d564a}.dk .mut{color:#b2a998}
.rule{height:1px;background:linear-gradient(90deg,#c9a14a,transparent);margin:8px 0 12px}
.tile{border-radius:12px;display:flex;align-items:center;justify-content:center;overflow:hidden;position:relative}
.ink{background:#0b0a09}.cream{background:#fff;border:1px solid #e4dccd}.gld{background:#c9a14a}
.grid{display:grid;gap:10px}
.ft{position:absolute;left:15mm;right:15mm;bottom:7mm;font-size:8.5px;letter-spacing:.12em;text-transform:uppercase;color:#8d8372;display:flex;justify-content:space-between}
.chip{display:inline-block;background:#0b0a09;color:#ecd08c;border-radius:99px;font-size:8.5px;letter-spacing:.12em;font-weight:700;padding:2px 9px}
table{border-collapse:collapse;width:100%}td{padding:6px 8px;border-bottom:1px solid #e4dccd;vertical-align:top;font-size:10.5px}.dk td{border-color:#2a241b}
'''
pages = []
foot = lambda n: f'<div class="ft"><span>Bin Shafi · Branding recommendations</span><span>{n:02d}</span></div>'

pages.append(f'''<section class="pg dk" style="display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center">
{logo("01-royal-crest", G, "width:64mm")}<div class="ey" style="margin-top:16mm">Brand strategy</div>
<h1 style="font-size:58px">Branding<br>Recommendations</h1><p class="mut" style="max-width:125mm;font-size:13px;margin-top:8px">Positioning, taglines, logo system, colour coding, packaging, social identity and rules — a practical plan to make Bin Shafi look and sound like one premium brand.</p>
<div class="ft" style="color:#7d7364"><span>Prepared for client review</span><span>December 2026</span></div></section>''')

tag_rows = "".join(f'<tr><td style="width:62mm"><b style="font-family:Cormorant Garamond;font-size:16px">{a}</b></td><td class="mut">{b}</td></tr>' for a, b in TAGS)
pages.append(f'''<section class="pg"><div class="ey">01 · Positioning</div><h2>Who Bin Shafi is for</h2><div class="rule"></div>
<div class="grid" style="grid-template-columns:1.2fr 1fr;gap:14px">
<div><h3>Draft positioning statement</h3><p class="mut" style="font-size:12px">For Pakistani fragrance lovers who want a gift-worthy luxury scent without the imported price tag, Bin Shafi Perfumes offers five signature 30 ml eau de parfums in a crowned black-and-gold presentation — easy to try with the Discovery Set and easy to order on WhatsApp.</p>
<h3 style="margin-top:12px">Three brand pillars</h3><p class="mut"><b>Regal</b> — crown, gold and black in everything.<br><b>Giftable</b> — beautiful to receive, box and testers included.<br><b>Approachable</b> — warm service and WhatsApp-first ordering.</p></div>
<div class="tile ink" style="height:56mm">{logo("03-minimal-wordmark", G, "width:92%")}</div></div>
<h3 style="margin-top:12px">Tagline options</h3><table>{tag_rows}</table>
<h3 style="margin-top:12px">Short brand story (draft for client to edit)</h3>
<p class="mut" style="font-family:Cormorant Garamond;font-size:15.5px;font-style:italic;max-width:165mm">“Bin Shafi began with a simple idea: a fragrance should feel like a gift to the person wearing it. Five signature scents, each in black and gold, each crowned. Try them all in the Discovery Set, then choose the one that is unmistakably you.”</p>
<p class="mut" style="margin-top:6px;font-size:9.5px">Facts such as founding year, founder or origin of the oils are not included because we do not have them. Add them if the client wants a heritage story.</p>{foot(2)}</section>''')

pages.append(f'''<section class="pg dk"><div class="ey">02 · Logo system</div><h2>One family, four uses</h2><div class="rule"></div>
<div class="grid" style="grid-template-columns:1.1fr 1fr;grid-auto-rows:62mm">
<div class="tile" style="background:#14110d;border:1px solid #2a241b;grid-row:span 2;height:128mm">{logo("01-royal-crest", G, "height:104mm")}</div>
<div class="tile" style="background:#14110d;border:1px solid #2a241b">{logo("03-minimal-wordmark", G, "width:90%")}</div>
<div class="tile" style="background:#14110d;border:1px solid #2a241b">{logo("02-heritage-seal", G, "height:52mm")}</div></div>
<table style="margin-top:8mm;color:#ebe5d8"><tr><td style="width:36mm"><b>Primary crest</b></td><td class="mut">Box lid, hero banners, shopping bag, shop sign.</td></tr>
<tr><td><b>Wordmark lockup</b></td><td class="mut">Website header, emails, invoices, WhatsApp catalogue, courier slips.</td></tr>
<tr><td><b>Heritage seal</b></td><td class="mut">Stickers, bottle caps, authenticity card, social profile photo.</td></tr>
<tr><td><b>BS monogram only</b></td><td class="mut">Favicon, app icon and anything under 80 px or 20 mm.</td></tr>
<tr><td><b>Colours</b></td><td class="mut">Gold on black first; deep gold #8A6420 on light; pure black or white for single-colour print and foil.</td></tr>
<tr><td><b>Protect</b></td><td class="mut">Keep clear space equal to the monogram height, never stretch or recolour, and replace the 3D-gold image logo with the vector version on all new work.</td></tr></table>{foot(3)}</section>''')

fr_cards = "".join(f'''<div style="text-align:center"><div class="tile" style="height:52mm;background:radial-gradient(90% 80% at 50% 40%,{c}ee,{c}66 55%,#14110d)"><img src="img/{s}.png" style="height:48mm"></div>
<b style="font-size:12px">{n}</b><div class="mut" style="font-size:9.5px">{f}<br>Accent: {cn} <span style="color:{c}">■</span> {c.upper()}</div></div>''' for n, s, f, c, cn in FR)
pages.append(f'''<section class="pg"><div class="ey">03 · Colour</div><h2>Gold stays the crown; each scent gets an accent</h2><div class="rule"></div>
<p class="mut" style="max-width:170mm;font-size:12px">The five bottles look identical apart from the name, so shoppers cannot tell them apart at a glance. A soft accent colour per fragrance — used on its product page, social posts, tester sticker and gift card — fixes this without changing the black-and-gold bottle.</p>
<div class="grid" style="grid-template-columns:repeat(5,1fr);margin-top:8mm">{fr_cards}</div>
<div class="grid" style="grid-template-columns:1fr 1fr;gap:12mm;margin-top:9mm"><div><h3>Core palette (keep)</h3><div style="display:flex;gap:6px;margin-top:6px">{"".join(f'<div style="flex:1"><div style="height:16mm;border-radius:10px;background:{h};border:1px solid #d8cfbd"></div><div style="font-size:8.5px;margin-top:2px"><b>{h.upper()}</b><br>{n}</div></div>' for h,n in [("#c9a14a","Crest gold"),("#8a6420","Deep gold"),("#0b0a09","Onyx"),("#f7f4ee","Ivory"),("#ebe5d8","Champagne")])}</div></div>
<div><h3>Rules</h3><p class="mut">Gold is the accent, never a full background. Fragrance colours are used at low saturation as backgrounds, ribbons and sticker rims, with the gold crest on top. Never mix two fragrance colours in one layout except the Discovery Set.</p></div></div>
<p class="mut" style="font-size:9.5px;margin-top:8px">Accent colours are suggestions to discuss with the client, not yet on the website.</p>{foot(4)}</section>''')

bag = f'<div class="tile ink" style="height:62mm;border:1px solid #2a241b">{logo("01-royal-crest", G, "height:46mm")}</div>'
card_f = f'<div class="tile ink" style="height:34mm;width:58mm">{logo("03-minimal-wordmark", G, "width:88%")}</div>'
card_b = '<div class="tile cream" style="height:34mm;width:58mm;flex-direction:column;font-size:8px;line-height:1.5;text-align:left;align-items:flex-start;padding:0 12px;justify-content:center"><b style="font-family:Cinzel;letter-spacing:.1em">BIN SHAFI PERFUMES</b>WhatsApp +92 328 0328481<br>Pakistan · 30 ml eau de parfum</div>'
tester = "".join(f'<div class="tile" style="height:23mm;width:23mm;border-radius:50%;background:#0b0a09;border:3px solid {c}">{logo("02-heritage-seal", G, "height:20mm")}</div>' for _, _, _, c, _ in FR)
pages.append(f'''<section class="pg"><div class="ey">04 · Packaging &amp; print</div><h2>Make the unboxing feel like the brand</h2><div class="rule"></div>
<div class="grid" style="grid-template-columns:1fr 1fr;gap:12px">
<div><h3>Shopping bag / mailer</h3>{bag}<p class="mut" style="margin-top:4px">Black matte with a single gold foil crest on the front; the wordmark on the side. Add a ribbon in the fragrance colour inside the Discovery Set.</p></div>
<div><h3>Business card &amp; thank-you card</h3><div style="display:flex;gap:8px;margin-top:6px">{card_f}{card_b}</div><p class="mut" style="margin-top:6px">Heavy black stock, gold foil, soft-touch finish. The back carries WhatsApp and a QR code to the site. The thank-you card asks for a photo review on WhatsApp.</p></div></div>
<h3 style="margin-top:10px">Tester and seal stickers (one rim colour per fragrance)</h3><div style="display:flex;gap:10px;margin:6px 0">{tester}</div>
<table style="margin-top:6px"><tr><td style="width:40mm"><b>Authenticity card</b></td><td class="mut">Crest, batch number, WhatsApp number, “Authentic Bin Shafi” line. Slide into every parcel.</td></tr>
<tr><td><b>Box lid</b></td><td class="mut">Keep the existing crest and add the fragrance-colour ribbon edge or tab so each product is instantly identifiable.</td></tr>
<tr><td><b>Acrylic stands</b></td><td class="mut">Use the crest on the front and the wordmark lockup on the base; add a small QR to the shop for counters and events.</td></tr>
<tr><td><b>Label text</b></td><td class="mut">Standardise “EAU DE PARFUM · 30 ML · Product of Pakistan (if true)” with regulatory marks and batch and date codes in one small, consistent corner.</td></tr>
<tr><td><b>Finishes</b></td><td class="mut">Hot-foil gold on black, spot UV on the crown, embossed monogram on the lid. Test cost per piece before ordering a large run.</td></tr></table>{foot(5)}</section>''')

hl = "".join(f'<div style="text-align:center"><div class="tile" style="height:21mm;width:21mm;border-radius:50%;margin:auto;background:radial-gradient(#fff3,{c}),#0b0a09;border:2px solid #c9a14a"><img src="img/{s}.png" style="height:19mm"></div><div style="font-size:8.5px;margin-top:2px">{n}</div></div>' for n, s, f, c, cn in FR)
posts = "".join(f'<div class="tile" style="height:38mm;background:radial-gradient(90% 80% at 50% 40%,{c}cc,#0b0a09)"><img src="img/{s}.png" style="height:34mm"></div>' for n, s, f, c, cn in FR[:3])
pages.append(f'''<section class="pg dk"><div class="ey">05 · Social &amp; digital identity</div><h2>Instagram, WhatsApp and the web</h2><div class="rule"></div>
<div class="grid" style="grid-template-columns:48mm 1fr;gap:14px;align-items:start">
<div><div class="tile" style="width:44mm;height:44mm;border-radius:50%;background:#0b0a09;border:2px solid #2a241b;margin:auto">{logo("02-heritage-seal", G, "height:40mm")}</div><p class="mut" style="text-align:center;font-size:9.5px;margin-top:5px">Profile photo: Heritage Seal<br>Same on Instagram, Facebook, WhatsApp Business and TikTok.</p></div>
<div><h3>Story highlights (one per fragrance, plus Discovery Set, Reviews, Delivery)</h3><div class="grid" style="grid-template-columns:repeat(5,1fr);margin-top:6px">{hl}</div></div></div>
<h3 style="margin-top:9mm">Post template — dark background, fragrance-colour glow</h3><div class="grid" style="grid-template-columns:repeat(3,1fr);margin-top:6px">{posts}</div>
<table style="margin-top:8mm;color:#ebe5d8"><tr><td style="width:40mm"><b>Grid rhythm</b></td><td class="mut">Alternate: bottle hero, lifestyle or unboxing, text card with note or quote, customer review. Keep the crest small in a corner.</td></tr>
<tr><td><b>Captions</b></td><td class="mut">Short, warm, one call to action: “Message us on WhatsApp to order.” Use 3–5 hashtags (#BinShafi #BinShafiPerfumes plus the scent name).</td></tr>
<tr><td><b>Reels</b></td><td class="mut">3–7 seconds: slow light sweep across the bottle, crest reveal, name card in the fragrance colour.</td></tr>
<tr><td><b>WhatsApp Business</b></td><td class="mut">Crest as photo, short greeting, quick replies for price, delivery and order status, a product catalogue with the five bottles.</td></tr>
<tr><td><b>Website</b></td><td class="mut">Wordmark lockup in the header, crest in the footer and loading screen, monogram favicon.</td></tr></table>{foot(6)}</section>''')

top10 = ["Choose the final logo and replace the image logo on the site, labels and stickers with the vector version.",
         "Pick one tagline and use it on the box, banner and bios.",
         "Approve the five fragrance accent colours.",
         "Confirm all product names, notes and prices before any printing.",
         "Design the authenticity card and thank-you card.",
         "Create the Instagram profile photo, highlights and a post and story template.",
         "Decide the light and dark site theme (Dark Luxury main, Champagne light) and a seasonal Eid look.",
         "Order sample runs of stickers and cards before a large print order.",
         "Run a trademark check for the name and crest.",
         "Write the short brand story with real facts from the owner."]
tl = "".join(f'<tr><td style="width:9mm"><b style="color:#c9a14a;font-family:Cormorant Garamond;font-size:20px">{i+1}</b></td><td>{t}</td></tr>' for i, t in enumerate(top10))
dos = ["Use gold sparingly, like a jewel.", "Keep clear space around the crest.", "Show the bottle and box in every campaign.", "Write warm, short, confident copy.", "Use the same name and avatar everywhere."]
donts = ["Do not use a different font for the logo.", "Do not use gold text on busy photos.", "Do not mix more than one fragrance colour per layout.", "Do not claim “original/imported” or make claims you cannot prove.", "Do not copy another brand's bottle, pattern or name style."]
pages.append(f'''<section class="pg"><div class="ey">06 · Voice, rules &amp; priorities</div><h2>How to keep the brand consistent</h2><div class="rule"></div>
<div class="grid" style="grid-template-columns:1fr 1fr;gap:12mm"><div><h3>Do</h3><p class="mut">{"<br>".join("✓ "+d for d in dos)}</p></div><div><h3>Don't</h3><p class="mut">{"<br>".join("✕ "+d for d in donts)}</p></div></div>
<h3 style="margin-top:9mm">Voice in three lines</h3><p class="mut">Speak like a trusted fragrance advisor: warm, assured, simple. Use sensory words (amber, rose, oud, musk), short sentences and one clear next step. Roman Urdu or Urdu works well for WhatsApp and festive banners.</p>
<h3 style="margin-top:9mm">Top 10 branding actions, in order</h3><table>{tl}</table>
<p class="mut" style="margin-top:8mm;font-size:9.5px">All of this is advice for discussion. Nothing here has been applied to the live website, printed or published.</p>{foot(7)}</section>''')

open(os.path.join(OUT, "Bin_Shafi_Branding_Recommendations.html"), "w", encoding="utf-8").write(
    f'<!doctype html><html><head><meta charset="utf-8"><title>Bin Shafi — Branding Recommendations</title><style>{CSS}</style></head><body>{"".join(pages)}</body></html>')
print("ok")
