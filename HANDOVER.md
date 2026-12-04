# BIN SHAFI – Website Handover

Updated 2026-12-03. Brand: BIN SHAFI Perfumes. Intended domain: binshafiperfume.com. Current build: local development site at http://localhost/binshafi (not yet live).

Requirements source: `BIN_SHAFI_Complete_Website_Requirements.pdf` (Salman Malik). Reference stores the client likes: usmanbaig.com and scentsnstories.pk.

## 1. What the store is today
- WordPress 7.1.5, WooCommerce 11.3, Yoast SEO, Limit Login Attempts; Divi 5 theme with the custom child theme `Bin Shafi Perfumes (Divi Child)`.
- Currency PKR, store country Pakistan; delivery to Pakistan only. Light/dark theme toggle (black marble + gold; ivory + gold).
- **Real catalogue (30 ml only):** Zevaro, Velora, Silver Edge, Black Monarch, Noble Empire, plus a Discovery Set (5 testers in the black gift box).
  - The earlier sample products are in Products → Trash.
  - **The PDF says 50 ML, but the client's real bottles and boxes are 30 ml, so the site uses 30 ml.** Confirm with the client and change the "Default bottle size label" in WooCommerce → Bin Shafi Settings if this changes.
- Payment methods enabled: Cash on Delivery and Bank Transfer. Delivery: one Pakistan zone, flat rate 250 PKR (placeholder).
- Business WhatsApp number (printed on the client's box/testers) is saved in Bin Shafi Settings and used by the floating button and the Order on WhatsApp links.

## 2. Work done, by phase
**Phase 1 – Foundation (2026-11-14):** local WordPress/WooCommerce install, MCP connection for AI-assisted management, Divi 5 + child theme, pages built as Divi blocks by `scripts/build-site.php` (Home, About, Contact, Privacy, Terms, Shipping & Returns), menus, shop filters, footer, branding from the client's logo/label/sticker files, SEO setup (Yoast), light/dark theme.

**Phase 2 – Requirements from the PDF (2026-12-02):** `mu-plugins/binshafi-store-features.php` and `scripts/requirements-setup.php`.
- Pakistan-only selling, PKR, COD + Bank Transfer, free delivery when Bank Transfer is selected, bank-transfer reference field at checkout, "send screenshot on WhatsApp" prompt.
- Order on WhatsApp (prefilled product, size, price, link), floating WhatsApp button, "Ask a question" link.
- Fragrance fields (family, top/middle/base notes, longevity/projection shown only when entered).
- Wishlist (saved in the visitor's browser), gift packaging option (off by default), order-status lookup page with courier tracking number/link per order, Google Analytics + Meta Pixel loading only after cookie consent.
- New pages: FAQs, Order Tracking, Collections, Wishlist. Categories Men / Women / Unisex.

**Phase 3 – Real catalogue and PK-store conventions (2026-12-02 → 12-03):** done after the client supplied real photos/videos and named the reference stores.
- Real 5-fragrance catalogue, Discovery Set, box/bottle photography pipeline (`scripts/scene_edit.py`, `singles.py`, `enhance.py`, `apply-enhanced.php`, `catalogue-30ml.php`).
- Features in `theme/binshafi-divi-child/functions.php` and `style.css` in the style of usmanbaig.com and scentsnstories.pk: announcement bar, floating WhatsApp pill, Add to cart on product cards, hover swap to the single-bottle photo, card meta line (family · notes · 30 ml), scent-family filter pills on shop/category pages, product spec list, trust rows under the buttons, newsletter signup (subscribers under Tools).
- Homepage rebuilt (`scripts/build-site.php`) with Discovery Set feature and a WhatsApp order call-to-action.

## 3. What the reference sites showed, and what we did with it
| Reference idea | Status |
|---|---|
| usmanbaig.com: trust strip (easy exchange, fast delivery, 24/7 support), collection rows, customer-review wall, visit-store block | Trust rows and collections done; **review wall uses placeholders – replace with real reviews only** |
| scentsnstories.pk: announcement bar, add to cart on cards, ranges, tester box, bundles/sale prices, sample set, quiz | Announcement bar, card add-to-cart, Discovery Set (tester box) done; bundles/sale prices, quiz not built |
| Policy numbers on those sites (15-day exchange, 4–5 working day delivery) | **Not copied.** Set BIN SHAFI's own policy wording in Shipping & Returns before launch |

## 4. Still needs the client (placeholders today)
| Item | Where |
|---|---|
| Real prices (all products are Rs 199 placeholder) and free-delivery threshold | Products; WooCommerce → Settings |
| Real delivery charge (250 PKR placeholder) | WooCommerce → Settings → Shipping → Pakistan |
| Bank account details | WooCommerce → Settings → Payments → Bank Transfer |
| Fragrance family/notes/gender per product (set as working guesses) and Men/Women/Unisex assignment (new products are not yet assigned) | Products → edit |
| Business email, phone, social links, courier tracking URL (`{tracking}`) | WooCommerce → Bin Shafi Settings |
| Google Analytics ID, Meta Pixel ID | WooCommerce → Bin Shafi Settings |
| Real customer testimonials | Home page |
| Return/delivery policy wording, size to show (30 vs 50 ml) | Pages; Bin Shafi Settings |
| Gift packaging: offered or not, and fee | WooCommerce → Bin Shafi Settings |
| Divi licence key (updates), payment gateway keys if a gateway is added later | Entered by the owner only |

## 5. Requirement checklist (Included / Extra Cost / Not Available)
| Requirement | Status |
|---|---|
| Home, Shop, Collections, Product Details, About, Contact, Cart & Checkout, FAQs & Policies, Order Tracking | Included |
| Black/white/gold luxury, responsive design | Included |
| Floating WhatsApp, Order on WhatsApp with prefilled message | Included |
| COD; Bank Transfer with reference/proof; free delivery on advance payment; Pakistan only | Included (needs bank details, real charges) |
| Subtotal, delivery, discount and total before confirming | Included (WooCommerce checkout) |
| Reviews and ratings, coupons, sale prices | Included |
| Wishlist | Included |
| Gift packaging with configurable charge | Included (off until enabled) |
| Order-status lookup + courier tracking link | Included |
| Fragrance family, notes; verified longevity/projection | Included |
| SEO basics, Analytics + Pixel with consent | Included (add alt text and IDs) |
| Admin usable on mobile; owner administrator access | Included |
| Order confirmation email | Included, needs reliable mail (SMTP) on the live host |
| Automatic WhatsApp order notifications | **Extra cost** (WhatsApp Business API or paid plugin) |
| Abandoned-cart reminders | **Extra cost** (plugin or service) |
| Live courier API tracking | **Extra cost** (depends on courier) |
| SSL, backups, domain, hosting | Depends on hosting; not verified here |

## 6. Daily management (phone or computer)
Log in at `/wp-admin/`. Login details are in `LOCAL-CREDENTIALS.txt` (local build only): do not reuse them on the live site and never share them in chat/email.
- **Add product:** Products → Add New: name, price, photos, category, stock, family and notes (Product data → General). Longevity/projection only when verified.
- **Add a size:** make it a Variable product with a "Size" attribute.
- **Orders:** WooCommerce → Orders; add the courier tracking number inside the order. Bank-transfer orders show the customer's reference: confirm the money, then move to Processing.
- **Coupons:** Marketing → Coupons. **Reviews:** Products → Reviews.
- Rebuild/refresh pages with the scripts in `scripts/` only after backing up (they overwrite page content).

## 7. Go-live steps (not done)
1. Confirm in writing: price, timeline, hosting, domain, SSL, and what is included. The client appears to have ordered hosting/domain (receipts are in Downloads); I did not open them. Confirm the details and that the owner holds all accounts.
2. Move the local site to the host (migration plugin or export/import), install SSL, force HTTPS.
3. Enter all items in section 4; replace placeholders and testimonials; upload real photography.
4. Set up backups, a mail/SMTP service, and security updates.
5. Create the owner's own administrator account; remove development accounts; change all passwords.

## 8. Pre-launch test checklist (not yet run)
- [ ] Product → Add to Cart → checkout (COD) → confirmation email.
- [ ] Same with Bank Transfer: delivery free, reference saved on the order.
- [ ] Order on WhatsApp opens the right chat with product, size, price.
- [ ] Coupon works; gift fee appears if enabled.
- [ ] Track an order with a courier number.
- [ ] Android phone and iPhone check; light and dark theme.
- [ ] Cookie notice: Decline blocks Analytics/Pixel, Accept loads them.

## 9. Technical notes
- Local environment: XAMPP 8.2 (start MySQL and Apache first; the MCP connection fails if MySQL is down). The first request after boot is slow (~30 s).
- Key files: `mu-plugins/binshafi-store-features.php` (deploy to `wp-content/mu-plugins`), `theme/binshafi-divi-child/` (deploy to `wp-content/themes`), `scripts/` (re-runnable setup and asset pipeline), `branding/` (client assets).
- Licensing: Divi is the client's licensed theme (renewal billed by Elegant Themes). WooCommerce, Yoast and Limit Login Attempts free versions only; no paid plugins installed.
- 2026-12-03 fixes: product page columns were squeezed (gallery/summary only ~146px wide) and the desktop header logo/menu were misaligned; both fixed in the "FIXES" block at the end of `theme/binshafi-divi-child/style.css` (checked at 1440, 1024 and 375px). WhatsApp message line breaks were being stripped by `esc_url`; fixed.
- **Checkout (2026-12-03):** the Checkout page was switched to the classic `[woocommerce_checkout]` shortcode (original block version saved in `backups/checkout-page-blocks.html`) so the custom bank-transfer reference, gift wrap and free-delivery rule work. Delivery now goes to the billing address only and the postcode is optional.
- **Order journey tested (local, test orders since deleted, stock restored):** Bank Transfer → delivery Rs 0, total Rs 199, order On hold, reference saved, WhatsApp proof prompt shown. Cash on Delivery → delivery Rs 250, total Rs 449, order Processing. Not tested: order emails (no mail server locally), gift wrap (off), coupons, real bank details (empty until entered).
- Motion: a "MOTION" block at the end of `style.css` adds subtle animations (page fade, card lift, button sheen, menu underline, WhatsApp pulse, product-page rise-in). A second "Motion layer" (script at the end of `functions.php` + CSS at the end of `style.css`) adds a gold scroll-progress bar, headline words rising in, staggered scroll-reveal of cards/sections, and a gentle 3D tilt on product cards (mouse only). Content stays fully visible without JavaScript. Both layers switch off for visitors who prefer reduced motion. To remove them, delete those blocks.
- **Alternative background images (2026-12-03):** `scripts/backgrounds.py` cuts each of the 5 bottles out of its single-bottle photo and places it on 8 backgrounds (ivory studio, pure white, black marble with gold veins, charcoal spotlight, gold glow, blush rose, midnight emerald, sand dune) at 1200x1500, plus a transparent PNG cut-out. Output in `branding/web/backgrounds/<slug>/`, overview in `branding/web/backgrounds/contact-sheet.jpg`. All 8 backgrounds plus a generated "notes card" are uploaded to each product's gallery (`scripts/upload-backgrounds.php`, re-runnable, no duplicates); the notes card is the 3rd gallery image. `scripts/shot_variants.py` also makes notes cards, 1080x1080 social posts and 1080x1920 stories per bottle (in the same folders, not on the site). **The notes shown on these cards are the working placeholder notes; edit `branding/web/notes.json` and re-run the script once the client confirms the real notes.** Discovery Set box is not included. Source is the client's AI campaign render, so replace with real product photography before launch if available.
- **Luxury storefront layer (2026-12-03):** `mu-plugins/binshafi-luxe.php` (deploy to `wp-content/mu-plugins`) adds header icons (wishlist with count, account, shopping bag with count), a slide-in cart drawer (opens from the bag icon and after adding to cart; Esc / overlay closes), a wishlist heart and Quick view button on every product card, discount % on sale badges, a footer strip with the real payment methods (Cash on Delivery, Bank Transfer) and social/WhatsApp links taken from Bin Shafi Settings (only shown when a URL is set), smooth scrolling, and mobile fixes (stacked rows, header controls). `scripts/build-site.php` was re-run: the home page now has Men / Women / Unisex collection tiles and an Exclusive offer banner (free delivery with bank transfer); hero slides use the premium scene images. Previous page content is in `backups/` (home before pro images, other pages in `backups/pages-before-luxe/`).
- **Premium scene images:** `scripts/scenes_pro.py` builds studio scenes (podium, sunlit arch, spotlight with glossy floor, satin drape, gold bokeh) from the client's own bottle; `scripts/upload-pro.php` uploads them, puts them first in each product gallery (after the main photo) and removes the earlier flat-background images. Gallery order: scene, notes card, 2 more scenes, original photos.
- Collections: each product is assigned to Men / Women / Unisex from its "Ideal for" attribute (Zevaro, Silver Edge, Black Monarch = Men; Velora = Women; Noble Empire and the Discovery Set = Unisex). Confirm with the client.
- Not built / limits: Best Sellers and New Arrivals rows were not added as separate sections (only 5 products, they would repeat the same items); customer testimonials are still placeholders; star ratings and "related products" appear only when real reviews/related items exist; no card-payment logos because no card gateway is set up.
- Known gaps: order emails and live payment details untested; the 5 real products are not yet in Men/Women/Unisex; performance/caching not set up for production.

## Client scene shots (2026-12-03)
- 9 client-supplied images are in `branding/web/client/`; `scripts/upload-client.php` uploads them (media titles `bin-shafi-client-*`) and puts them first in the Zevaro, Velora, Silver Edge and Black Monarch galleries (first = featured image).
- Home page has an "In their element" section (`$world_html` in `scripts/build-site.php`) showing six of them uncropped. Product cards now use a 4:5 uncropped frame.
- Two Zevaro box shots carry "100 ml" and "50 ml" on the box, which does not match the 30 ML size. Confirm with the client before launch or replace them.
- Noble Empire has no client scene shot yet. Matching box-style images for the other fragrances still need to be produced.

## Product page and button polish (2026-12-03)
- Container: header, content and footer all use 90% / max 1280px (same as home). Product gallery: vertical thumbnail slider on the left, large uncropped main image (`mu-plugins/binshafi-gallery.php` serves full-size images).
- Tabs section: no outer frame, white panel kept, 28px gap under the tab pills.
- Purchase buttons redesigned (child `style.css`, "Product page purchase buttons v2"): quantity pill with round +/- buttons, black Add to cart, gold Buy Now, green-outline Order on WhatsApp with "Ask a question" link, outlined Save to wishlist.
- Site-wide hover arrow on text buttons (shop/cart/checkout/product buttons, hero buttons, newsletter, mini-cart). The arrow slides in after the label on hover.

## Top offer bar (2026-12-03)
- Divi's secondary header (My Account / Shipping & Returns / cart count) is gone. One slim bar sits above the main header and slides through messages every ~4 s: free delivery on prepaid (bank transfer) orders, delivery within 4-5 working days across Pakistan, Cash on Delivery, gift box.
- Messages are editable in WooCommerce > Bin Shafi Settings > "Top offer bar messages" (separate with |). Rendered in child `functions.php` (wp_footer), styled at the end of `style.css`. Account and cart stay in the main header icons.
- The "4-5 working days" figure is the client's wording; confirm it with them. Add any real promotion (for example a free gift set) in the same setting only when it is actually offered.

## Home page product feed (2026-12-03)
- "Our fragrances / Find your signature" on the home page is now `[bs_product_feed per_page="4"]` (in `mu-plugins/binshafi-luxe.php`). It shows every published product in menu order: 4 first, then 4 more each time the visitor scrolls near the bottom (AJAX action `bs_feed`). It scales to any catalogue size. The centred "Shop all" button sits below it.
- The home page lost the filter pills and the "own world" gallery to avoid repeating the Collections tiles and the hero photos. Tile and section labels are now "Shop by" and "Our fragrances".

## Collections page (2026-12-03)
- `/collections/` is now a destination page: "Browse / Our collections" heading, the five-bottle lineup banner (links to Shop), the Men / Women / Unisex tiles, and a "Find your family" scent row (`[bs_cat_pills]`). Built by `scripts/build-site.php` (re-runnable; it overwrites this page).
- The wide lineup banner was removed from the home page. Home keeps the three tiles plus a "View all collections" link.
- Main menu: Home, Shop (scent dropdown), Collections, Discovery Set, About, Contact.
- Open with client: Zevaro box photos show "100 ml / 50 ml" (we sell 30 ml); Noble Empire has no scene photo.

## Layout and polish (2026-12-03)
- Footer now follows the same container as the header (`#main-footer .container` 90% / 1280px); the four columns keep their original 225px width and spacing.
- Featured sections (Zevaro, Discovery Set) are sized to fit one screen (max 620px tall), whole photo shown (contain), Top/Heart/Base labels in gold. The Exclusive offer banner has readable cream text and a cream button.
- Vertical rhythm between sections reduced to 64px (48px on phones). The reviews section uses the alternate cream so it does not merge with the offer banner.
- "Shop by collection" label above "Made for every signature" (home and Collections). Collections page also lists products under "Find your family".
- Copy rule: never say "five fragrances / all five" (more are coming). Footer has no tagline and no "Pakistan".

## SEO and HTML5 (2026-12-03)
- `mu-plugins/binshafi-seo.php`: robots.txt rules (cart, checkout, account, wishlist, filters), noindex for utility/sorted pages, FAQPage + Brand + Organization (contact point, sameAs) schema, en-PK locale, 301 /shipping-returns/ -> /shipping-delivery/. `seo/robots.txt` is a static copy for the live domain (replace YOURDOMAIN.com). Sitemap: /sitemap_index.xml (Yoast) - submit it in Search Console after launch.
- Child `functions.php`: viewport allows zoom, `role="main"` on the content wrapper, every `<img>` gets alt + title (`bs_img_attrs`), product card titles and footer/notes headings are H3 (order H1 > H2 > H3).

## Legal pages and footer (2026-12-03)
- Six pages built by `scripts/build-site.php`: Privacy Policy, Terms and Conditions, Shipping & Delivery Policy, Returns & Refunds Policy, Payment Policy, Cookie Policy. DRAFT WORDING - confirm the 14-day return window, 48-hour damage report, "4-5 working days" delivery, 5-10 day refunds, 3-day bank-transfer payment deadline, and add a business email and address.
- Footer: logo + phone/WhatsApp + social icons | Shop | Customer Care (FAQs, Shipping & Delivery, Returns & Refunds, Payment, Contact) | Legal (Privacy, Terms, Cookie). Menus "Footer Shop", "Footer Care", "Footer Legal"; the bottom bar shows only payment badges, WhatsApp and copyright. No link repeats in the footer.
- Social icons: shortcode `[bs_social]`; settings fields Facebook, Instagram, TikTok, YouTube (WooCommerce > Bin Shafi Settings). Icons without a URL show but are not clickable. URLs still needed from the client.
- (2026-12-03) About Us moved from the footer Shop column to Customer Care (first item). Footer Shop: All fragrances, 5 scent families, Collections, Discovery Set.
- (2026-12-03) Removed the "WhatsApp" pill from the footer bottom bar (it duplicated the contact/social area). The bar now shows only "We accept: Cash on Delivery, Bank Transfer" and the copyright. The floating WhatsApp button stays.
- (2026-12-03) Footer Shop column trimmed to All fragrances, Collections, Discovery Set (scent families live on the Collections page).
- (2026-12-03) Header menu no longer has About Us and Contact Us (both are in the footer Customer Care column). Header: Home, Shop, Collections, Discovery Set.
- (2026-12-03) Hover states added site-wide (end of child style.css): animated underline on content links, footer links slide + gold, pills lift, header icons lift, submit/back-to-top/heart hovers, keyboard focus ring, reduced-motion respected.

## Shop-only navigation (2026-12-03)
- The Collections page was retired. `/collections/` 301-redirects to `/shop/` (binshafi-seo.php); the page itself is trashed by build-site.php. Header: Home, Shop (dropdown Men / Women / Unisex), Discovery Set. Footer Shop column: All fragrances, Men, Women, Unisex, Discovery Set. Home tiles still link to the Men / Women / Unisex category pages; "View all collections" link removed.
- The lineup banner now sits at the top of the Shop page (first page, no filters; child `functions.php` hook `woocommerce_before_main_content`, style `.bs-shop-banner`).
- NOTE: the lineup banner photo has the words "FIVE FRAGRANCES. ONE ROYAL IDENTITY." baked into the image. Ask the client for a version without the text, or crop it, since more fragrances are planned.
- (2026-12-03) Home background order (strict alternation, verified by computed colour): hero dark | benefits | tiles light (#f7f4ee) | Our fragrances alt (#efe9df) | Zevaro feature light | Discovery Set alt | Exclusive offer light | Loved by our clients alt | WhatsApp + newsletter light. The "Our fragrances" section carries `bs-sec-ivory`.

## Hero and header v2 (2026-12-03)
- Hero: badge reads "Luxury Eau de Parfum"; each slide has a caption card (name, "Eau de Parfum - 30 ml", "Shop <name>" pill, whole slide links to the product); clickable progress dots, prev/next arrows (show on hover), rotation pauses on hover/focus; gold glow on "royalty"; reassurance row has gold icons and bigger text; photo glow + slow zoom. Rotation is JS (child `functions.php` wp_footer script) with the old CSS cycle as no-JS fallback. Phones: photo above the text, two buttons side by side.
- Header: 44px icon targets, gold underline on the active page, "Popular" search suggestions (the five names + All fragrances) under the search field, the offer bar slides away when scrolling down and returns when scrolling up (body class `bs-offer-hide`).
- Not done from the recommendation list: scroll cue, full-screen mobile menu, larger logo.
- (2026-12-03) Header menu uses the soft pill only for hover/active; the underline was removed so there is one indicator.
- (2026-12-03) Spacing: heading-to-content gap cut from ~100px to 30px (section row-gap 0, `.bs-head` margin 30px; 22px on phones); the product feed's loader strip under the grid is 16px high (was 64px) so "Shop all" sits closer to the cards.
- (2026-12-03) Search: the header search is now a full-width dark bar (underlined input, gold X) with a "Popular" suggestions panel under it that only shows while search is open; the search icon was nudged to line up with the other header icons. Shop sorting dropdown restyled to match the theme (pill, theme colours, custom gold arrow, gold focus ring).
- (2026-12-03) Open: the Shop page banner (lineup photo, max 980px wide) is tall; proposed a full-width strip (~380px) cropped to the bottle row, which would also hide the "five fragrances / one royal identity" text printed on the photo. Waiting for the user's go-ahead.

## 2026-12-03 — Shop banner: full picture
- Shop banner is now a full-width dark strip (height clamp 300–640px, max 80vh) showing the WHOLE lineup photo (`object-fit: contain`, uncropped); sides blend into the photo's dark background. A tighter cropped strip was tried and replaced at the user's request ("show full picture").
- Note: the photo has baked-in text "FIVE FRAGRANCES. ONE ROYAL IDENTITY." — visible again; needs a re-export from the client if that wording must go.

## 2026-12-03 — Themed sort dropdown
- Native Woo sort `<select>` (its list can't be styled) is replaced on shop/category pages by a custom dropdown (`.bs-dd`, JS in child `functions.php` priority 31, CSS at end of `style.css`): pill button + rounded list, gold hover/selected, light + dark. Original select stays hidden and fires `change`, so Woo sorting still works.

## 2026-12-03 — Footer: Contact column
- Footer now has 5 columns: logo | Shop | Customer Care | Legal | **Contact** (WhatsApp & calls number + 4 social icons). Contact moved out from under the logo.
- Implemented as widget area `sidebar-6` + Divi `footer_columns` = 5 (build-site.php updated; backup `backups/build-site-before-contact-col.php`; one-off applied live with `tools/apply-contact-col.php`). Columns are flexible (gap 50px) so all five fit the 1280px container; stack on ≤980px.

## 2026-12-03 — Shop family pills load in place
- Clicking a family pill (All / Men / Women …) on shop/category pages now fetches the target page and swaps only the heading, pills, result count, sort and product grid — no reload, scroll position kept, URL + title updated (history/back works). Falls back to a normal navigation on any error. Code: child `functions.php` (wp_footer priority 31). Sort dropdown is re-initialised after each swap (`window.bsSort`).
- Verified on pill-swapped cards (Women filter): wishlist heart toggles + header count updates, quick view modal opens, add-to-bag adds to the drawer. (Test item removed from cart afterwards.)

## 2026-12-03 — Footer bottom bar
- "We accept: Cash on Delivery / Bank Transfer" pills now sit on the right of the same line as "© 2026 Bin Shafi Perfumes. All rights reserved." (flex space-between inside the 1280px container; stacks on phones with pills first). CSS at end of child `style.css`.

## 2026-12-03 — Hero height
- Hero was 856px tall at 1480×800 (slider photo 680px, 4:5). Now the slider is height `clamp(400px, 100vh − 270px, 540px)` at the same 4:5 ratio (photos still uncropped), hero padding trimmed, H1 slightly smaller. Hero is ~645px, so the benefits strip shows above the fold. Phones unchanged (full-width 4:5).
- Hero text block compacted too (H1 ≤76px, smaller sub copy / trust points / spacing). Hero now ~614px at 1480×800; headline, buttons, trust points, slider and benefits strip all fit one screen. Known nit: the comma after "royalty" renders with a gap (word-split markup) — not fixed yet.
- Fixed the gap before the comma in the hero headline: punctuation-only tokens are no longer wrapped as separate animated words; they get a word-joiner so they stay glued to the previous word (child `functions.php`, headline split script). The comma-gap nit is resolved.
- Overlap fix: the benefits strip (Long-lasting / Gift-boxed / Cash on Delivery / WhatsApp support) was covering the hero's own trust points after the hero was shortened, and duplicated them (Cash on Delivery, WhatsApp). Removed the hero trust-points list from the home page (live content via `tools/strip-hero-points.php`, and from `scripts/build-site.php` so a rebuild won't bring it back). The strip is now the single place for those points.
- Reversed the previous change at the user's request: hero trust points (Cash on Delivery / Free delivery with bank transfer / Order on WhatsApp) are BACK in the hero (live content via `tools/restore-hero-points.php`; `scripts/build-site.php` restored). The real cause of the overlap was the 64px overlap of the benefits strip with too little hero bottom padding — hero bottom padding is now 104px (96px ≤980px), so the strip clears the slider, buttons and points (checked at 1920×1000: stage bottom 680, strip top 720). Note: COD and WhatsApp now appear in both the hero points and the benefits strip (duplicate wording) — user's call.
- Decision (user): keep both the hero trust points and the benefits strip, even though COD/WhatsApp wording repeats. Do not dedupe unless asked.

## 2026-12-03 — "Chat on WhatsApp" button text alignment
- Home "Order on WhatsApp" card: the button's text sat low (computed padding was 14px 28px 1px, height 40px). Forced `padding:14px 28px; line-height:1.4; min-height:50px` on `a.bs-btn.bs-wa-cta` (end of child `style.css`). Now 50px tall, text centred.
- Same off-centre text fixed for ALL `.bs-btn` / `.bs-btn-row a` buttons (e.g. "Shop the Discovery Set"): equal 14px top/bottom padding, 50px min height. Measured on the home page: all 6 buttons 50px tall, text offset 0 (centred).

## 2026-12-03 — Sitewide button audit
- Measured text-centring (text box vs button box) for every button/pill/CTA on: home, shop, category, 2 products, cart + checkout (with an item), my-account, contact, about, FAQs, wishlist, order tracking, privacy, search, 404, cart drawer — at 1400px, and home/shop/product/cart/checkout/contact at 390px. All within ±1–3px of centre (the only "miss" is the cart-bag icon, which is an icon with a count badge — false positive).
- One real inconsistency fixed: cart-drawer "View cart"/"Checkout" buttons were 65px tall; now 51px like the rest (end of child `style.css`).
- Test cart item added for the check was removed afterwards. Not covered: quick-view modal buttons, logged-in account pages, order-received page.

## 2026-12-03 — Benefits strip centred on the hero edge
- Benefits strip now straddles the hero's bottom edge exactly half/half (margin-top −49px ≈ half of its ~98px height; measured centre = hero bottom ±0.2px at 1480×800). Hero bottom padding 76px keeps it 27px below the slider and 79px below the trust points. Small 8px padding below the strip; next section keeps its own top padding. CSS at end of child `style.css`. Phones not re-checked (strip stacks differently there).

## 2026-12-03 — Slider caption no longer congested
- The caption card on the hero slider was ~140px tall (text wrapped to 3 lines) and covered the bottle's lower half/label. Now a slim one-row bar (65px ≈ 12% of the slider; name + "Eau de Parfum · 30 ml" on one line + Shop button; hover no longer lifts it). CSS at end of child `style.css`. Checked at 1900×870.
- Removed the progress-bar dots at the top of the hero slider (hidden with CSS `display:none`; markup/JS kept, so they can be re-enabled by deleting the last rule). Slider still auto-rotates and the prev/next arrows (shown on hover) still work.
- Removed the hero slider prev/next arrows too (CSS `display:none`, markup/JS kept). Slider now auto-rotates only, with the slim caption bar; no dots, no arrows.

## 2026-12-03 — .gitignore added
- Project files now live in `E:\Work\Apps\Bin_Shafi_Perfumes\bin-shafi-perfumes` (git repo, remote `asifakram74/bin-shafi-perfumes`).
- Added `.gitignore`: excludes LOCAL-CREDENTIALS.txt, .mcp.json, env / wp-config files and backups, SQL dumps, `backups/`, `tools/wp-cli.phar`, `theme/Divi/` and `*.zip` (paid theme). 605 files remain committable; a pattern scan of them found no password/token assignments (not a full security review). Nothing committed or pushed.

## 2026-12-03 — Dashboard roles
- Roles in use: Administrator, Shop Manager, Order Staff (new), Customer; optional Editor / SEO Manager (all built in except Order Staff).
- Order Staff = `mu-plugins/binshafi-roles.php` (deployed): view orders, change status, add notes; cannot edit order items/prices, refund, delete orders, or reach products/settings.
- Verified by checking role capabilities in WP-CLI (`tools/check-roles.php`), no account created. NOT tested: a real Order Staff login in wp-admin, and the refund block.
- Note: the built-in Shop Manager can also edit menus/widgets (`edit_theme_options`) and see/manage users such as customers, but cannot manage plugins or switch themes.
- No user accounts were created; owner adds them under Users → Add New.

## 2026-12-03 — "Bin Shafi" admin screens
- New `mu-plugins/binshafi-admin.php` (deployed): dashboard menu **Bin Shafi** with Overview (order counts, latest orders, quick actions, store-management links, "still to fill in" checklist), Home Page, Header & Offers, Contact & Social, Shop Settings, Analytics. Admin + Shop Manager (`manage_woocommerce`).
- Empty field = website unchanged. Home text is applied at render time (pages are not overwritten; a rebuild keeps admin edits). Changing WhatsApp/phone replaces the old number across front-end pages; saved email appears in footer Contact column; Shop banner can be hidden or replaced.
- Old WooCommerce > Bin Shafi Settings page removed from `binshafi-store-features.php` (backups: `backups/binshafi-store-features-before-admin.php`, `backups/functions-before-admin.php`).
- Tested in the logged-in browser pane: saved Home test values, confirmed on the home page, cleared again (site back to original). Other screens load; their saving, the image picker and the WhatsApp-number replacement were not tested.

## 2026-12-03 — Home: Best Sellers and New Arrivals
- Two new home rows after "Find your signature", 4 products each, added at render time by `mu-plugins/binshafi-admin.php` (backup `backups/binshafi-admin-before-rows.php`). Controlled in Bin Shafi > Home Page (heading text, hide toggles).
- Best Sellers = top selling once any sale exists; until then the products starred "Featured" in Products. New Arrivals = latest added.
- Backgrounds keep alternating with both rows shown, and with New Arrivals hidden (checked in page markup).
- Note: with only 6 products these rows repeat items already shown in "Find your signature" — owner may want to hide one or limit that grid.
- Gotcha: the Bash tool collapses `\` in heredocs; write regex backslashes carefully.
- Decision (user): keep all three product rows (Find your signature, Best Sellers, New Arrivals) despite repeats. Do not remove unless asked.
- (The role check script `tools/check-roles.php` mentioned above was a temporary file and has been deleted.)

## 2026-12-03 — Administration experience
- New `mu-plugins/binshafi-admin-ui.php` (deployed): after login Administrator/Shop Manager land on Bin Shafi Overview, Order Staff on Orders (a specific requested page is respected); Shop Manager menu hides Posts, Comments, Tools, Divi, Projects; Order Staff also loses Dashboard and Media; Administrator keeps everything; login page branded (logo, black/gold).
- Verified: redirect targets per role (WP-CLI filter check) and the login page on screen. NOT verified: the hidden menus with real Shop Manager / Order Staff logins (no such accounts yet).

## 2026-12-03 — Test logins for every role, verified
- Local TEST accounts: `test_shopmanager`, `test_orderstaff`, `test_customer`, `test_editor`, `test_seo` (emails `<user>@binshafi.test`). Passwords are in `LOCAL-CREDENTIALS.txt` (gitignored). **Delete all five before go-live.** Administrator = existing `binshafi_admin` (not re-tested by script).
- Verified by signing in over HTTP as each account:
  - Shop Manager: lands on Bin Shafi Overview; Overview, Home form, orders (items editable), products, shop settings, themes/menus, users, pages OK; plugins and Yoast settings refused. Posts hidden from menu but reachable by URL.
  - Order Staff: lands on Orders; every other admin page checked is refused; order items not editable; status change via the real order form works (Pending to Cancelled, logged under their name); refund refused.
  - Customer: sent to My Account; no admin pages.
  - Editor and SEO Manager: pages and posts (SEO Manager also Yoast settings); shop settings, orders, product list refused. Their menu still shows Products (product reviews), Projects and Yoast, which open.
- A refused Orders page returns an empty "WordPress › Error" (HTTP 500): WooCommerce core's blank `wp_die()`, not a site fault.
- The "Payment method / Order date missing" fatals in the logs around 03:59–04:01 UTC came from the test script posting an incomplete order form.
- Order emails do NOT send locally ("Could not instantiate mail function"); SMTP needs setting up and testing on the live host.
- Temporary test order (#884) and temporary scripts deleted.

## 2026-12-03 — PHP version warning
- "Limit Login Attempts Reloaded" warns that local PHP 8.2.12 is below a security fix release (specific vulnerability not independently checked). Local Apache listens on all network interfaces and Windows Firewall has rules allowing it.
- Decision (user): leave the local server as it is. Nothing changed.
- Before launch: live hosting must run a supported, security-patched PHP version.

## 2026-12-03 — "Website not shown in admin" check
- Admin is fine: 16 published pages (+1 draft) in Pages, Home set as front page, Bin Shafi screens load. In a narrow window the left admin menu collapses behind the ☰ button.
- Bin Shafi > Home Page boxes are empty with the current text in grey (empty = unchanged), which can look like content is missing.
- Separate issue: `.mcp.json` still points to `E:/Work/Apps/Bin_Shafi_Perfumes/tools/wp-cli.phar`, which no longer exists since the project moved into `bin-shafi-perfumes/`. That breaks the binshafi-wordpress MCP only; it does not affect the website or admin. Not changed yet.

## 2026-12-03 — MCP path fixed
- `.mcp.json` now points to `bin-shafi-perfumes/tools/wp-cli.phar`. Tested by starting the server directly: initialize answered in 2.4 s and 3 tools were listed.
- A new Claude session opened in this folder is needed for the connection to be picked up; not yet confirmed inside a session. Apache/MySQL: MySQL must be running first.
- (2026-12-03) Confirmed inside a Claude session: `binshafi-wordpress` connected and read-only calls returned Bin Shafi Perfumes, http://localhost/binshafi, WordPress 7.1.5, user `binshafi_admin` (administrator). Write abilities were not exercised. This replaces the "not yet confirmed" note above.

## 2026-12-03 — Noble Empire scene photo
- Added the supplied candlelight scene (`branding/web/client/noble-empire-candlelight.jpg`, media #889) as the featured image of Noble Empire (product #192). Previous featured image #331 is now first in the gallery after it. `scripts/upload-client.php` includes it. This replaces the earlier "Noble Empire has no scene photo" notes.
- Hero slider now has 6 slides: Noble Empire is 5th, the second Velora shot 6th. Live page edited with `tools/add-noble-slide.php` (re-runnable; previous content in `backups/home-before-noble-slide.html`); `scripts/build-site.php` updated to match; child `style.css` no-JS fallback cycle changed to 30s and deployed.
- Later the same day (supersedes the 6-slide note): one slide per perfume, 5 slides, second Velora removed (`tools/one-slide-per-perfume.php`, backup `backups/home-before-one-slide-each.html`); fallback cycle back to 25s.
- "Find your signature" cards now rest on a second picture (Zevaro oud table, Velora marble, Silver Edge / Black Monarch / Noble Empire box render) and show the slider picture on hover. Map is by SKU in `mu-plugins/binshafi-luxe.php` (deployed); a new perfume needs an entry there. Discovery Set unchanged; no hover on touch devices.
- Then applied to every product listing (home rows, shop, category, related) via the `woocommerce_before_shop_loop_item_title` hook; supersedes the "Find your signature only" scope above. Counts of hover images checked on home, shop, Men category, Zevaro page and the feed AJAX.
- The user re-sent five slider pictures (Noble Empire, Black Monarch, Silver Edge, Velora, Zevaro): byte-identical to the files already in the slider, so nothing changed.
- Card pictures updated with client shots (supersedes the box renders): Silver Edge silver tray (#892), Black Monarch leather and petals (#893), Noble Empire garden lantern (#894); Zevaro oud table and Velora marble as before. Uploaded with `scripts/upload-card-shots.php`; not added to product galleries.
- Silver Edge, Black Monarch and Noble Empire card pictures replaced by the versions with the BS crest in the corner (`*-crest.jpg`, media #895-897). #892-894 (no crest) are now unused but still in the media library.
- Noticed: the older hover swap in child `functions.php` only handles `woocommerce_thumbnail`, but `binshafi-gallery.php` makes cards use `large`, so it does not run. Not changed.

## 2026-12-03 — Client confirmed: 50 ml, new families and notes
- Supersedes every earlier "30 ml" statement and the placeholder notes. Applied with `tools/apply-client-notes.php` (previous values in `backups/before-50ml.json`; old notes.json and cards in `backups/notes-before-50ml/`).
- Updated: size attribute, family/top/heart/base, product descriptions, SEO descriptions, Home (slider captions, hero text, Zevaro feature), About, FAQs, footer widget, image alt text, code defaults, `branding/web/notes.json`, notes cards (replaced in the media library) and social images.
- Black Monarch moved from the Oud category to Woody (no oud in its notes). SKUs still end in -30 (code looks products up by them). `scripts/catalogue-30ml.php` is disabled.
- Still open: box-and-bottle renders in the product galleries have "30ml / 1.0 FL.OZ" printed on the box; one Zevaro box photo shows 100 ml. Need new images or removal. Discovery Set tester size not stated by the client.
- `binshafi-wordpress` MCP showed "failed" in this session; changes were made with WP-CLI.
- Later: removed the four 30 ml box pictures per perfume (render-1, render-2, 30ml, 30ml-scene; 20 in total) from the product galleries with `tools/remove-30ml-box-shots.php`. Media files kept; previous galleries in `backups/galleries-before-30ml-removal.json`. Still wrong-size: Home "Zevaro" feature photo (box prints 30 ml) and Zevaro gallery `zevaro-box-gold-smoke` (100 ml). `zevaro-box-marble.webp` correctly shows 50 ml.

## 2026-12-04 — Green design applied to the website
- The client chose the green design (`client-package/animated/BinShafi-Animated-Theme.html`, preview video next to it). It is now the live look of the local site: deep teal #0f2b2c, copper #b57a52, pearl #f3f1ec, Italiana headings + Jost text.
- Added as a separate layer, nothing in the child theme or other plugins was edited: `mu-plugins/binshafi-green.php` + `mu-plugins/binshafi-green/green.css` and `green.js` (deployed to `wp-content/mu-plugins`). To go back to black & gold: delete those (or set option `bs_green_off` = 1). Backup taken first: `backups/before-green-2026-12-04/` (theme, mu-plugins, home page content).
- Home: the old dark hero is replaced at render time by the animated hero (rotating bottle on copper rings, glow tinted per perfume, rising headline, family + name, progress dashes, pauses on hover, hero trust points kept) and a scrolling name marquee. A teal "What each one wears" notes panel (tabs per perfume, follows the hero) and the "French grace, Arabian depth" story with the five-bottle lineup sit after the product rows, before the Zevaro feature. Hero texts still come from Bin Shafi > Home Page when filled in; defaults are the design's wording ("Signature fragrances…" — not "five").
- Product cards everywhere (home rows, shop, categories): arch frame with a per-perfume tint, transparent bottle cut-out at rest, the scene photo on hover, outline "Add to cart". Cut-outs: `branding/web/cutouts/`, uploaded by `scripts/upload-cutouts.php` (media #898–902, option `bs_cutouts`). A new perfume needs a cut-out uploaded there (and a tint in `bs_green_tints()`), otherwise its card shows the normal photo.
- Site-wide: teal header and footer, teal offer bar text in copper, pill buttons with sheen, copper Buy Now, teal feature/CTA panels; dark theme = deep teal version.
- Checked with screenshots at 1440 px (home, shop, Zevaro product page, light and dark) and 390 px (home). No console errors. Not checked: cart, checkout, account, legal pages, quick-view, cart drawer in the new colours.
- (2026-12-04, later) Fragrance notes are no longer shown on product cards or in quick view (user: notes only on the product page). Hidden with CSS in `green.css`; the card markup in child `functions.php` is unchanged. The home "What each one wears" panel was kept.
- Checked in the green colours (1440 px): cart, checkout (with an item), My Account, Contact, Privacy, FAQs, quick view, cart drawer. Fixed in `green.css`: store notices ("Returning customer?", coupon) were Divi gold, now pale teal with a copper edge; payment box matches; FAQ accordion styled as cards; `<button class="bs-btn">` styled. Test cart item removed afterwards.
- FAQs page was rendering EMPTY (also before the green design): its 3 text blocks had lost the `\"` escaping in the stored block data. Repaired with `tools/fix-faqs-json.php`; previous content in `backups/faqs-before-json-fix.html`. All other pages scanned: no broken blocks.
- Open: the FAQs page has an "Interactive Scent Concierge" section (not in `scripts/build-site.php`) whose "Discover your scent" button (`data-bs-scent-finder`) has no script behind it, so clicking it does nothing. Build the quiz or remove the section. A rebuild with build-site.php would also drop it.
- (2026-12-04) Header now matches the design: a floating teal pill (rounded, inset 3vw from the edges, blur, soft shadow, drops in on load) with the logo left, the menu centred (spaced caps, copper underline on hover/current page) and the icons right; the light/dark toggle sits just left of the search icon. Phones: same pill (4vw inset) with a rounded dropdown menu. The open search bar and its "Popular" suggestions stay inside / under the pill. Offer bar background is deep teal (#0b2223). Desktop content starts 132px from the top so it clears the pill. All in the HEADER block at the end of `green.css`. Checked at 1440, 1100 and 390 px, scrolled, with the search open and the phone menu open.
- (2026-12-04) Header logo: user chose to keep the current logo file (crest + BIN SHAFI / PERFUMES) but it was hard to read. It is now larger (56px tall on desktop in a 74px pill, 40px on phones at its full width, it was squeezed to 77px wide) and slightly brightened with a soft glow. Content offset is now 144px on desktop. Checked at 1440, 390 and 360 px.
- (2026-12-04) Discovery Set tester photo (client-supplied: open box with 5 testers + closed crest box on satin) saved as `branding/web/client/discovery-set-satin.jpg`, media #904 `bin-shafi-discovery-set-satin`. It is now the Discovery Set product's main image (old main #193 first in the gallery), and replaces the studio photo in the Home "Discovery Set" feature and on About (`tools/add-discovery-satin.php`, re-runnable; backups `backups/page-52-…` and `page-53-before-discovery-satin.html`). `scripts/build-site.php` uses it too (falls back to the studio photo). Shop card crops to the open box (`green.css`). Note: tester labels in the photo are not legible, and the testers' size is still not stated by the client.
- (2026-12-04) Quick view button removed from all product cards at the user's request (hidden in `green.css`; the code in `binshafi-luxe.php` is unchanged, delete that CSS rule to bring it back). Wishlist heart, hover photo and Add to cart stay.
- (2026-12-04) Product page buttons rearranged (script + CSS in the green layer; the original markup is unchanged): row 1 = quantity, Add to cart and a round heart-only wishlist button (fills copper when saved; label "Save to wishlist" / "Saved to wishlist" for screen readers); row 2 = Buy Now and Order on WhatsApp side by side; "Ask a question" below. Checked at 1440 and 390 px: heart toggles, Buy Now still submits with the form, WhatsApp link intact, no script errors.
- (2026-12-04) Client re-sent the collection data (50 ml; family + top/heart/base for Noble Empire, Black Monarch, Silver Edge, Velora, Zevaro). Compared field by field with what is saved: every value already matches, size is 50 ml, and every detail page shows the family and all three note levels. Nothing needed changing.
- (2026-12-04) Product page row 1 order changed at the user's request: quantity, heart (wishlist), Add to cart.
- (2026-12-04) Product page row 1 resized: quantity pill 96x46 (was ~150x56), heart 46px circle (was 56), Add to cart takes the remaining width (370px at 1440, 189px at 390; was ~315 / ~150). All three vertically centred; heart icon measured within 0.2px of centre.
- (2026-12-04) Home hero background (light theme only): the user's studio photo (light wall, warm light beam, floor shadow) is now the hero background, `mu-plugins/binshafi-green/hero-bg.webp` (original kept as `branding/web/hero-bg-light.jpg`). The bottle floats over the photo's own floor shadow on desktop; on phones the photo is anchored top-right and the hero's own shadow is shown. On phones the hero now starts right under the offer bar, so the photo sits behind the floating header (no plain strip). Dark theme keeps the teal gradient. Remove the background rule at the end of `green.css` to undo. Checked at 1920, 1440, 390 and 360 px and in dark mode.
- (2026-12-04) Hero photo fine-tune (desktop, light theme): bottle lowered 26px so at rest it stands on the photo's floor shadow (measured within ~10px at 1024–1920 px); a soft pearl overlay lightens the dark right edge. Phones unchanged. The user also has two other backgrounds: a light one with a copper ring and a dark teal bokeh one. Recommendation: dark bokeh for dark mode. The files are not in the repo yet.
- (2026-12-04) Real prices set (PKR, regular price, no sale): Noble Empire 2,999 · Silver Edge 2,699 · Zevaro 2,499 · Black Monarch 2,399 · Velora 2,199 · Discovery Set (5 ml tester kit) 1,199. They replaced the 199 placeholders. Script: `tools/set-prices.php`; old values in `backups/prices-before-2026-12-04.json`. Checked on the shop, home rows, every product page and the WhatsApp order message. Prices are not written into any page text. Note: the retired `scripts/catalogue-30ml.php` still holds the 199 placeholder but is disabled (`return;` at the top).
- (2026-12-04, later) Prices changed to a 15% sale, using the client's "before / after discount" figures. The before price is the WooCommerce regular price, shown crossed out; the after price is the sale price. Noble Empire 3,529 → 2,999 · Black Monarch 2,823 → 2,399 · Velora 2,587 → 2,199 · Zevaro 2,940 → 2,499 · Silver Edge 3,175 → 2,699 · Discovery Set (5 ml tester kit) 1,411 → 1,199. Each discount is 14.99–15.02%, and the cards show a "-15%" badge. No end date is set. `tools/set-prices.php` holds these values and saves the previous ones to `backups/prices-<time>.json` on each run. Checked on the shop cards, product pages and the WhatsApp order message, which uses the sale price.
- (2026-12-04, final) Before/after prices replaced with the client's second set; Noble Empire kept at 3,529 as sent. Before (crossed out) → after: Noble Empire 3,529 → 2,999 (-15%) · Black Monarch 2,899 → 2,399 (-17%) · Velora 2,599 → 2,199 (-15%) · Zevaro 2,999 → 2,499 (-17%) · Silver Edge 3,199 → 2,699 (-16%) · Discovery Set (5 ml tester kit) 1,499 → 1,199 (-20%). The before prices are 17.7–25% above the after prices. The badges differ per product, so the offer wording should be "up to 20% off", not "15% off". Checked on the shop, home rows, all product pages and the WhatsApp message.
- (2026-12-04, final) The client changed the discount levels: -17% → -20% and -16% → -15%. Live prices, before (crossed out) → after: Noble Empire 3,529 → 2,999 (-15%) · Velora 2,599 → 2,199 (-15%) · Silver Edge 3,175 → 2,699 (-15%) · Black Monarch 2,999 → 2,399 (-20%) · Zevaro 3,124 → 2,499 (-20%) · Discovery Set 1,499 → 1,199 (-20%). The prices customers pay are unchanged. Checked on the shop, all product pages and the WhatsApp message.
- (2026-12-04) Home page reorganised as agreed with the client. Done in `binshafi-green.php` on the rendered page only (`bs_green_home()`); the stored page content was not changed (backup: `backups/page-52-before-home-plan.html`). New order: hero, name marquee, trust strip, "Find your signature" (now ALL products, 3 per row on desktop), notes panel, Discovery Set, shop by collection, story, offer band, FAQ, WhatsApp + newsletter. Removed from the page: the Best sellers and New arrivals rows (same products again), the Zevaro feature, and the placeholder reviews. They still exist in the page and admin settings but are not shown. Page height went from about 8,900px to 7,085px at 1440.
  - Hero: "Launch offer · Up to N% off" pill. The offer band reads "Up to N% off, free delivery when you pay in advance". N is worked out from the live sale prices (`bs_green_max_off()`, currently 20), and both disappear when nothing is on sale.
  - Home FAQ: 5 short questions (delivery time, cash on delivery, size, WhatsApp ordering, bank transfer confirmation) using native `<details>` (works without JS), plus an "All questions" link to the FAQs page. The FAQ schema stays on the FAQs page only, so there is no duplicate. The text lives in `bs_green_faq()`; keep it in step with the FAQs page.
  - Shop by collection: square tiles on desktop (max 400px); short banners on phones with the bottle on the right.
  - If the home page layout is rebuilt (different Divi section numbers), `bs_green_home()` detects it and shows the page as it is, without reordering.
  - Checked at 1440 and 390 px, light and dark: order, prices and badges, offer text, FAQ open and close, no script errors.
  - To add real reviews later: put them back between the story and the offer band in `bs_green_home()`. The old placeholder section is `et_pb_section_7`.
- (2026-12-04) Home FAQ: the heading is now "Frequently asked questions" (was "Questions, answered"). The questions use Jost 500 at 18px, because Italiana was unreadable at that size, and the answers are 16px muted text. The heading font change for the whole site is waiting for the client's choice; options are in `client-package/heading-font-options.png`.
- (2026-12-04) Home: the Discovery Set panel moved to directly below "Find your signature" (before the notes panel). Its photo now fills the right half instead of being letterboxed with teal bars (crop centred at 64% so both boxes and the crest show); on phones it is a 4:3 photo above the text. Checked at 1440 and 390.
- (2026-12-04) FAQs rebuilt from ONE list: new `mu-plugins/binshafi-faqs.php` (`bs_faq_data()`). 24 questions in 5 topics (Ordering & delivery, Payment, Our fragrances, Wearing & care, Returns & exchanges); topics drawn from other perfume shops' FAQs, answers written only from facts already on the site (shipping / returns / payment policies, product data).
  - FAQs page (#171): header kept, list rendered by `[bs_faq_page]` with topic chips + WhatsApp box. The broken "Scent Concierge" section (button with no script) was removed. `tools/faqs-page.php` makes that change; backup `backups/page-171-faqs-before-rebuild.html`. FAQ schema (24 Qs) now comes from the same list (the old seo-plugin schema no longer triggers on this page).
  - Home: the top 5 (`'top' => 1..5` in the list): Cash on Delivery, delivery time, delivery cost, return policy, which fragrance to choose. No FAQ schema on home.
  - Waiting for the client's answers (not shown anywhere, see `bs_faq_pending()`): how long the fragrance lasts, oil concentration, alcohol / namaz, original vs inspired, shop/outlet, allergies. These are among the most-asked questions on other sites; add them to `bs_faq_data()` when answered.
- (2026-12-04) Product cards (home, shop, categories, related): only image, name, price and the button. The scent family and 50 ml / Eau de Parfum tags are hidden (CSS); the button reads "Add to bag" (`woocommerce_product_add_to_cart_text` in binshafi-green.php; product page keeps "Add to cart"). Prices stay on one line on phones (checked at 390 and 360).
- (2026-12-04) FAQ answers now slide open and closed (about 0.4 s, eased) instead of snapping: small script at the end of `green.js` animates the `<details class="bs-g-qa">` height and fades the answer; the +/× icon turns with it. Works on the home FAQ and the FAQs page; without JS or with "reduce motion" they open normally. Checked: smooth height on open and close, quick double-clicks end in the right state, no script errors.

- **Film cards (2026-12-04, like maken.store):** `bs_green_films()` in `mu-plugins/binshafi-green.php` adds a dark "Five signatures, in motion" row after the trust strip on the home page: one tall card per perfume with a looping video and a white name + price bar, linking to the product. Videos live in `mu-plugins/binshafi-green/video/{slug}.mp4 / .webm / .jpg` (poster); a perfume with no video shows its product photo with a slow drift. Videos load only when scrolled into view and pause off screen. The loops were made from the client photos with `client-package/animated/perfume-loops-source.html` (animated stills: push-in, light sweep, cap sparkles, smoke/mist, dust), not AI video.
- (2026-12-04) Hero studio photo turned OFF at the client's request ("for now"): its CSS rules in `green.css` are wrapped in two "HERO PHOTO OFF" comments (remove the wrappers to bring it back). The photo file `binshafi-green/hero-bg.webp` stays. Hero is back to the plain pearl background with its own bottle shadow; bottle at its original height. Phone header overlap fix kept. Checked at 1440 and 390, light and dark.
