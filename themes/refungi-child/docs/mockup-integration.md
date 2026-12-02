# Refungi child: mockup integration notes

What this PR prepares, and what it deliberately does not do.
Source reference: Dimitri mockup zip (FR/NL/EN HTML) and
`GUIDE-WORDPRESS.md`, phased in `plan-notes.md` (1 Dec 2026).

## Landed as code

- Design system: `assets/css/style.css` is the mockup stylesheet
  (guide `css/style.css`, 1012 lines) loaded after self-hosted Sora.
  No Google Fonts request anywhere in enqueued code.
- Font: `assets/css/fonts.css` + `assets/fonts/sora/*.woff2` (variable
  Sora, OFL licence in the same folder). Weights 400, 600, 700.
- JS: `assets/js/i18n.js` (WPML-aware string lookup, no redirect),
  `assets/js/main.js` (mockup interactions: reveal, parallax,
  accordion, gallery, burger; cart data-* hooks unbound),
  `assets/js/mini-cart.js` (drawer wired to WooCommerce fragments).
- Chrome: `header.php`, `footer.php` (WPML switcher in the footer,
  NL farm address Havenlaan 86C/99, 1000 Brussel; Tour & Taxis never
  translated). Favicon falls back to theme files only when no Site
  Icon is set.
- Pages: `front-page.php` (home), `page-notre-projet.php`,
  `page-visites.php` (the #reserver card is the 7-field request
  form; it emails hello@refungi.be via wp_mail and does not create
  a Bookly appointment), `page.php`, `index.php`.
- Product: `woocommerce/single-product.php` is the La box layout
  around WooCommerce title, price HTML, gallery and the standard
  add-to-cart form. Price is dynamic. Shipping copy points to real
  checkout rates.
- WooCommerce: `woocommerce.php` wrapper for shop/archives,
  `inc/woocommerce.php` adds cart fragments for the header count and
  the drawer (`woocommerce_mini_cart`) plus wrapper divs on cart,
  checkout and order-received. `assets/css/woocommerce.css` restyles
  native WC markup visually. No WC template that owns fields, payment
  or shipping hooks is overridden.
- Assets: mockup `assets/img/`, `assets/icons/`,
  `assets/partenaires/` copied into the theme. `hero-pleurotes.png`
  keeps transparency (never converted to JPEG).

## Reference only, never enqueued

- `reference/mockup-cart-reference.js.txt`: simulated cart
  (localStorage, DEMO order, 24,95 EUR, 3,99 EUR).
- `reference/mockup-lang-reference.js.txt`: first-visit redirect.
  WPML owns language URLs; a redirect can hit bots and payment
  return URLs.
- `reference/mockup-consent-reference.js.txt`: mockup cookie banner.
  Live site keeps its single existing banner in v1.
- `reference/mockup-i18n-reference.js.txt`: mockup JS dictionary.
- `docs/traductions-fr-nl-en.csv`: 372 FR/NL/EN strings for WPML
  String Translation and page translation work.
- `docs/redirections-301-UNUSED.csv`: 80 proposed redirects, with
  risky lines annotated at the top. Not imported anywhere.

## Blocked by design (needs Gaspard/Chris, not code)

- Price: live kit is 17,95 EUR. Mockup 24,95 EUR is not coded.
- Shipping: live bpost Shipping Manager rates stay. Mockup 3,99 EUR
  flat rate and farm pickup are not coded as methods or rates.
- Payment: live Stripe (Bancontact and iDEAL as already enabled)
  plus bank transfer stay. Mockup Bancontact-only / Mollie is not
  coded. No gateway is added, removed or reordered.
- Legal: live mentions legales and CGV pages keep their content.
  Mockup legal text (14 working days, 30-day refund wording) is not
  imported.
- Visites prices: offers show no EUR price (as in the mockup).
  The public card is the request form. Bookly stays installed and
  its plugin files are not edited; its shortcode output is suppressed
  on the Visites pages.
- Instagram footer link points to https://www.instagram.com/refungi_bxl/. LinkedIn stays a `data-todo` placeholder.

## Still to do before any activation

0. Correction (independent review, 1 Dec 2026): the live active theme is Bridge Child, not Refungi Child. A v0.1 Refungi Child folder already sits unused on the server. Merging would deploy into that unused folder and would not change the public site, but this PR must not be merged or deployed from here. Visual rollback after any future bad activation is re-activating **Bridge Child**, not an older Refungi Child.

1. Phase 0 inventory on staging: confirm the active theme today (expected: Bridge Child),
   Bookly formulas and prices, Stripe enabled methods, PayPal
   Payments state, whether checkout is page-cached, and the
   `/visites/` attachment slug conflict (attachment 20286).
2. Create or map pages for La box, Notre projet and Visites in
   FR/NL/EN and set the two menus (Refungi primary, footer) or rely
   on the built-in fallbacks.
3. Enter WPML translations (CSV above) and have NL/EN proofread by
   native speakers. Product name, price and gallery stay in
   WooCommerce per language.
4. Run the full checklist in `docs/checkout-regression-checklist.md`
   on staging with test orders (bpost home delivery, bpost pickup
   point if used live, Stripe Bancontact, Stripe iDEAL if enabled,
   bank transfer), including success, failure, cancel and return
   URLs, plus order e-mails and the thank-you page.
5. Only then: backup (JetBackup), activate Refungi Child on staging,
   purge page cache only, repeat the checklist, and plan the
   production activation window. Rollback is re-activating the
   previous theme; no data migration is involved.

## Redirects

Do not import the CSV in bulk. Review each line against live URLs.
Never 301 `/mon-compte/`, `/nl/mon-compte/` or `/en/my-account/` to
a home page. Cart, checkout and account slugs stay as they are in v1.
