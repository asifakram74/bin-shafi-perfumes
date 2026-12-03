"""Client recommendations book -> branding/brand-kit/Bin_Shafi_Recommendations.html (print to PDF with Chrome headless)."""
import os
ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
OUT = os.path.join(ROOT, "branding", "brand-kit")

SECTIONS = [
    ("01", "Brand & trust", "Make the brand feel consistent and safe to buy from.", [
        ("Unboxing moment", "Photograph and film the unboxing of the black Discovery Set. It is the most shareable moment you have."),
        ("Authenticity card", "Put a printed card in every parcel with the crest, a batch number and the WhatsApp number. It backs up the “100% authentic” promise."),
        ("One name, everywhere", "Use “Bin Shafi Perfumes” and the same crest avatar on Instagram, Facebook, WhatsApp Business and the website."),
        ("One tagline", "Choose a single line for the box lid, banners and bios, for example “Five signature fragrances. One crown.”"),
        ("Trademark check", "Check the name and crest for trademark clearance before printing in volume."),
    ]),
    ("02", "Product & pricing", "Help first-time buyers say yes.", [
        ("Price ladder", "Set clear prices for the 30 ml bottle, the 5-tester Discovery Set and a gift bundle so each looks like good value next to the others. Today every product shows a placeholder price."),
        ("Sample-first offer", "Give a discount on a full bottle after buying the Discovery Set. It lowers the risk for new customers."),
        ("Scent guide", "Add a one-line mood per fragrance (office day, night out, wedding season) and longevity once the client confirms it."),
        ("Honest stock messages", "Show “only a few left” only when it is true."),
    ]),
    ("03", "Selling in Pakistan", "Remove the usual reasons people abandon an order.", [
        ("Payments", "Cash on Delivery and Bank Transfer are ready. Add JazzCash or Easypaisa only after the client has real merchant accounts."),
        ("Delivery clarity", "Show the delivery charge, cities covered and delivery time on every product page and at checkout."),
        ("WhatsApp order updates", "Start with simple manual confirmations. Automatic messages need the WhatsApp Business API, which costs extra."),
        ("Urdu touches", "Add Urdu to the WhatsApp greeting, festive banners and the Eid page."),
    ]),
    ("04", "Website", "Make it fast, findable and easy on a phone.", [
        ("Filters", "Keep the scent-family pills; add a price filter and a “gift under Rs X” shortcut."),
        ("Product pages", "Show a notes pyramid (top, heart, base), a size photo and a “how to wear it” line."),
        ("Real-phone testing", "Test on a mid-range Android phone, not only a desktop window."),
        ("Search visibility", "Set page titles and descriptions, create a Google Business profile and submit the sitemap before launch."),
        ("Backups & security", "Turn on automatic backups, use a strong admin login and remove placeholder items before going live."),
        ("Speed", "Compress large images and enable caching on the live host."),
    ]),
    ("05", "Marketing", "Build attention without a large budget.", [
        ("Instagram", "One reel per fragrance (bottle on the dark background with a slow light sweep), a story template and a highlight for each scent."),
        ("Content calendar", "Plan Eid, wedding season, Valentine's Day and Father's Day. Use the Royal Emerald and Rose Blush looks as seasonal themes."),
        ("Real reviews", "Ask each customer for a photo review on WhatsApp after delivery, with permission to share it."),
        ("Small creators", "Send Discovery Sets to a few local fragrance reviewers instead of paying for large campaigns."),
        ("Measure from day one", "Set up Meta Pixel and Google Analytics before running any ads."),
    ]),
]
ROADMAP = [("Week 1", "Choose logo and design direction. Confirm prices, notes, delivery and returns policy, email address."),
           ("Week 2", "Apply the chosen look to the site. Enter real bank details. Place test orders and check emails."),
           ("Week 3", "Phone testing, image speed, SEO basics, backups. Prepare launch posts, reels and the authenticity card."),
           ("Launch", "Go live, announce on Instagram and WhatsApp, collect the first reviews."),
           ("After", "Seasonal themes, bundles, reviews page, WhatsApp automation and payment wallets.")]
NEEDS = ["Final logo choice", "Real prices (currently placeholder)", "Confirmed fragrance notes, families and gender", "Business email address",
         "Delivery charges, cities and returns policy", "Real bank account details for transfers", "Instagram, Facebook and TikTok links",
         "Photos or permission for customer reviews"]

CSS = '''
@font-face{font-family:"Cinzel";src:url("../fonts/Cinzel.ttf");font-weight:400 900}
@import url("https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Manrope:wght@400;500;600;700&display=swap");
@page{size:A4;margin:0}*{box-sizing:border-box;margin:0;padding:0}
html{-webkit-print-color-adjust:exact;print-color-adjust:exact}
body{font-family:Manrope,sans-serif;color:#1b1915;font-size:11.5px;line-height:1.6}
.pg{width:210mm;height:297mm;padding:16mm;position:relative;overflow:hidden;page-break-after:always;background:#f7f4ee}
.dk{background:#0b0a09;color:#ebe5d8}
h1,h2,h3{font-family:"Cormorant Garamond",serif;font-weight:500;color:#12100d}.dk h1,.dk h2{color:#f7f1e4}
.ey{font-size:9.5px;letter-spacing:.22em;font-weight:700;color:#8a6420;text-transform:uppercase}.dk .ey{color:#c9a14a}
.item{display:flex;gap:12px;padding:11px 0;border-bottom:1px solid #e4dccd}
.box{flex:none;width:15px;height:15px;border:1.5px solid #8a6420;border-radius:4px;margin-top:3px}
.item b{display:block;font-size:12.5px}.item span{color:#4a443a}
.ft{position:absolute;left:16mm;right:16mm;bottom:8mm;font-size:8.5px;letter-spacing:.12em;text-transform:uppercase;color:#8d8372;display:flex;justify-content:space-between}
.num{font-family:"Cormorant Garamond",serif;font-size:64px;color:#c9a14a;line-height:.9}
'''
pg = []
pg.append('''<section class="pg dk" style="display:flex;flex-direction:column;justify-content:center;text-align:center;align-items:center">
<b style="font-family:Cinzel;font-size:44px;letter-spacing:.12em;color:#d8b462">BIN SHAFI</b><div style="font-family:Cinzel;letter-spacing:.5em;font-size:13px;color:#c9a14a;margin-top:4px">PERFUMES</div>
<div class="ey" style="margin-top:30mm">Growth plan</div><h1 style="font-size:60px;line-height:1.02;margin:8px 0">Recommendations<br>for launch &amp; growth</h1>
<p style="max-width:130mm;color:#b9b0a0;font-size:13.5px">Practical next steps across brand, pricing, selling in Pakistan, the website and marketing, with a simple four-week plan.</p>
<div class="ft" style="color:#7d7364"><span>Prepared for client review</span><span>December 2026</span></div></section>''')
for i in range(0, len(SECTIONS), 2):
    inner = ""
    for n, t, sub, items in SECTIONS[i:i + 2]:
        rows = "".join(f'<div class="item"><div class="box"></div><div><b>{a}</b><span>{b}</span></div></div>' for a, b in items)
        inner += f'<div style="display:flex;gap:10px;align-items:flex-end;margin-top:{0 if n in ("01","03","05") else 8}mm"><div class="num">{n}</div><div><h2 style="font-size:32px;line-height:1">{t}</h2><div style="color:#6e665a">{sub}</div></div></div>{rows}'
    pg.append(f'<section class="pg">{inner}<div class="ft"><span>Bin Shafi · Recommendations</span><span>{len(pg)+1:02d}</span></div></section>')
road = "".join(f'<div style="display:flex;gap:14px;padding:11px 0;border-bottom:1px solid #2a241b"><b style="width:22mm;color:#d8b462;font-family:Cinzel;font-size:12px;letter-spacing:.1em">{a}</b><span style="color:#cfc7b6">{b}</span></div>' for a, b in ROADMAP)
needs = "".join(f'<div class="item" style="border-color:#2a241b"><div class="box" style="border-color:#c9a14a"></div><span style="color:#cfc7b6">{x}</span></div>' for x in NEEDS)
pg.append(f'''<section class="pg dk"><div class="ey">Plan</div><h2 style="font-size:40px;margin:4px 0 6px">Four-week road to launch</h2>{road}
<h2 style="font-size:32px;margin:12mm 0 4px">Needed from the client</h2>{needs}
<p style="margin-top:8mm;font-size:10px;color:#8d8372">The website is built locally; launch also needs a live host, a domain and SMTP for order emails. No payments or messages are sent until the client approves each step.</p>
<div class="ft" style="color:#7d7364"><span>Bin Shafi · Recommendations</span><span>{len(pg)+1:02d}</span></div></section>''')
open(os.path.join(OUT, "Bin_Shafi_Recommendations.html"), "w", encoding="utf-8").write(
    f'<!doctype html><html><head><meta charset="utf-8"><title>Bin Shafi — Recommendations</title><style>{CSS}</style></head><body>{"".join(pg)}</body></html>')
print("ok")
